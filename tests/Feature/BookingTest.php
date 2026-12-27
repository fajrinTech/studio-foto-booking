<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Photographer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function seedBookingFixture(): array
    {
        $customer = User::factory()->create();
        $photoUser = User::factory()->photographer()->create(['name' => 'Raka']);
        $photographer = Photographer::create(['user_id' => $photoUser->id, 'is_active' => true]);
        $package = Package::create([
            'name' => 'Paket 2 Jam',
            'category' => 'Produk',
            'price' => 1000000,
            'duration_hours' => 2,
            'is_active' => true,
        ]);
        $photographer->packages()->attach($package->id);

        return [$customer, $photographer, $package];
    }

    public function test_customer_booking_computes_dp_and_end_time_on_server(): void
    {
        [$customer, $photographer, $package] = $this->seedBookingFixture();
        $date = now()->addDays(3)->toDateString();

        $response = $this->actingAs($customer)->post('/bookings', [
            'package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => $date,
            'start_time' => '09:00',
            'location' => 'Studio Utama',
            'notes' => 'Bawa backdrop putih',
            'total_price' => 1,
            'dp_amount' => 1,
        ]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('bookings.show', $booking));
        $this->assertSame(1000000, $booking->total_price);
        $this->assertSame(300000, $booking->dp_amount);
        $this->assertSame('09:00:00', $booking->start_time);
        $this->assertSame('11:00:00', $booking->end_time);
        $this->assertSame(Booking::STATUS_PENDING_PAYMENT, $booking->status);
    }

    public function test_overlap_is_rejected_while_back_to_back_and_cancelled_are_allowed(): void
    {
        [$customer, $photographer, $package] = $this->seedBookingFixture();
        $date = now()->addDays(4)->toDateString();

        $this->actingAs($customer)->post('/bookings', [
            'package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => $date,
            'start_time' => '09:00',
            'location' => 'Studio A',
        ])->assertRedirect();

        $first = Booking::firstOrFail();

        $this->actingAs($customer)->post('/bookings', [
            'package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => $date,
            'start_time' => '10:00',
            'location' => 'Studio B',
        ])->assertSessionHasErrors('start_time');

        $this->actingAs($customer)->post('/bookings', [
            'package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => $date,
            'start_time' => '11:00',
            'location' => 'Studio B',
        ])->assertRedirect();

        $this->actingAs($customer)->patch(route('bookings.cancel', $first))->assertRedirect();
        $this->assertSame(Booking::STATUS_CANCELLED, $first->fresh()->status);

        $this->actingAs($customer)->post('/bookings', [
            'package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => $date,
            'start_time' => '09:30',
            'location' => 'Studio C',
        ])->assertSessionHasErrors('start_time');

        $this->actingAs($customer)->post('/bookings', [
            'package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => $date,
            'start_time' => '09:00',
            'location' => 'Studio C',
        ])->assertRedirect();

        $this->assertDatabaseCount('bookings', 3);
    }

    public function test_past_date_late_end_time_and_unassigned_package_are_rejected(): void
    {
        [$customer, $photographer, $package] = $this->seedBookingFixture();
        $otherPackage = Package::create([
            'name' => 'Event 2 Jam',
            'category' => 'Event',
            'price' => 800000,
            'duration_hours' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($customer)->post('/bookings', [
            'package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => now()->subDay()->toDateString(),
            'start_time' => '09:00',
            'location' => 'Studio',
        ])->assertSessionHasErrors('shoot_date');

        $this->actingAs($customer)->post('/bookings', [
            'package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => now()->addDays(2)->toDateString(),
            'start_time' => '21:00',
            'location' => 'Studio',
        ])->assertSessionHasErrors('start_time');

        $this->actingAs($customer)->post('/bookings', [
            'package_id' => $otherPackage->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00',
            'location' => 'Studio',
        ])->assertSessionHasErrors('photographer_id');
    }

    public function test_customer_cannot_view_or_cancel_another_customers_booking(): void
    {
        [$owner, $photographer, $package] = $this->seedBookingFixture();
        $other = User::factory()->create();

        $booking = Booking::create([
            'booking_code' => 'BK-OWN-01',
            'user_id' => $owner->id,
            'package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'location' => 'Studio',
            'total_price' => 1000000,
            'dp_amount' => 300000,
            'status' => Booking::STATUS_PENDING_PAYMENT,
        ]);

        $this->actingAs($other)->get(route('bookings.show', $booking))->assertForbidden();
        $this->actingAs($other)->patch(route('bookings.cancel', $booking))->assertForbidden();
    }
}

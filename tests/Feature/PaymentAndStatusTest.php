<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Photographer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentAndStatusTest extends TestCase
{
    use RefreshDatabase;

    private function createBooking(): array
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $photoUser = User::factory()->photographer()->create();
        $photographer = Photographer::create(['user_id' => $photoUser->id]);
        $package = Package::create([
            'name' => 'Prewedding',
            'category' => 'Prewedding',
            'price' => 2000000,
            'duration_hours' => 3,
        ]);

        $booking = Booking::create([
            'booking_code' => 'BK-PAY-001',
            'user_id' => $customer->id,
            'package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => now()->addDays(5)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '12:00:00',
            'location' => 'Studio',
            'total_price' => 2000000,
            'dp_amount' => 600000,
            'status' => Booking::STATUS_PENDING_PAYMENT,
        ]);

        return [$admin, $customer, $booking];
    }

    public function test_dp_upload_duplicate_block_rejection_retry_and_approval_confirms_booking(): void
    {
        Storage::fake('public');
        [$admin, $customer, $booking] = $this->createBooking();
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->post(route('bookings.payments.store', $booking), [
            'type' => 'dp',
            'proof' => UploadedFile::fake()->image('dp.jpg'),
        ])->assertForbidden();

        $this->actingAs($customer)->post(route('bookings.payments.store', $booking), [
            'type' => 'dp',
            'proof' => UploadedFile::fake()->image('dp1.jpg'),
        ])->assertRedirect(route('bookings.show', $booking));

        $firstPayment = Payment::firstOrFail();
        $this->assertSame(600000, $firstPayment->amount);
        Storage::disk('public')->assertExists($firstPayment->proof_path);

        $this->actingAs($customer)->post(route('bookings.payments.store', $booking), [
            'type' => 'dp',
            'proof' => UploadedFile::fake()->image('dp-dup.jpg'),
        ])->assertSessionHasErrors('type');

        $this->actingAs($customer)->post(route('bookings.payments.store', $booking), [
            'type' => 'pelunasan',
            'proof' => UploadedFile::fake()->image('final-early.jpg'),
        ])->assertSessionHasErrors('type');

        $this->actingAs($admin)->patch(route('admin.payments.verify', $firstPayment), [
            'decision' => 'ditolak',
            'rejection_reason' => '',
        ])->assertSessionHasErrors('rejection_reason');

        $this->actingAs($admin)->patch(route('admin.payments.verify', $firstPayment), [
            'decision' => 'ditolak',
            'rejection_reason' => 'Bukti transfer buram',
        ])->assertRedirect(route('admin.bookings.show', $booking));

        $this->assertSame(Payment::STATUS_REJECTED, $firstPayment->fresh()->status);
        $this->assertSame(Booking::STATUS_PENDING_PAYMENT, $booking->fresh()->status);

        $this->actingAs($customer)->post(route('bookings.payments.store', $booking), [
            'type' => 'dp',
            'proof' => UploadedFile::fake()->image('dp2.jpg'),
        ])->assertRedirect();

        $secondPayment = Payment::latest('id')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.payments.verify', $secondPayment), [
            'decision' => 'diterima',
        ])->assertRedirect();

        $this->assertSame(Payment::STATUS_APPROVED, $secondPayment->fresh()->status);
        $this->assertSame($admin->id, $secondPayment->fresh()->verified_by);
        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);

        $this->actingAs($admin)->patch(route('admin.payments.verify', $secondPayment), [
            'decision' => 'ditolak',
            'rejection_reason' => 'Sudah telat',
        ])->assertSessionHasErrors('decision');

        $this->actingAs($customer)->post(route('bookings.payments.store', $booking), [
            'type' => 'pelunasan',
            'proof' => UploadedFile::fake()->create('pelunasan.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $finalPayment = Payment::latest('id')->firstOrFail();
        $this->assertSame(1400000, $finalPayment->amount);
    }

    public function test_admin_status_transitions_follow_allowed_workflow(): void
    {
        [$admin, , $booking] = $this->createBooking();

        $this->actingAs($admin)->patch(route('admin.bookings.status', $booking), [
            'status' => Booking::STATUS_COMPLETED,
        ])->assertSessionHasErrors('status');

        $sequence = [
            Booking::STATUS_CONFIRMED,
            Booking::STATUS_SHOT_DONE,
            Booking::STATUS_DELIVERED,
            Booking::STATUS_COMPLETED,
        ];

        foreach ($sequence as $next) {
            $this->actingAs($admin)->patch(route('admin.bookings.status', $booking), [
                'status' => $next,
            ])->assertRedirect();
            $this->assertSame($next, $booking->fresh()->status);
        }

        $this->actingAs($admin)->patch(route('admin.bookings.status', $booking), [
            'status' => Booking::STATUS_CANCELLED,
        ])->assertSessionHasErrors('status');
    }
}

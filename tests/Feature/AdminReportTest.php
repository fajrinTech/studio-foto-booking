<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Photographer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_and_report_exclude_cancelled_and_count_only_approved_revenue(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $photoUser = User::factory()->photographer()->create();
        $photographer = Photographer::create(['user_id' => $photoUser->id]);

        $pkgA = Package::create(['name' => 'Paket A', 'category' => 'Wisuda', 'price' => 500000, 'duration_hours' => 1]);
        $pkgB = Package::create(['name' => 'Paket B', 'category' => 'Produk', 'price' => 1000000, 'duration_hours' => 2]);

        $b1 = Booking::create([
            'booking_code' => 'BK-R1',
            'user_id' => $customer->id,
            'package_id' => $pkgA->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => '2026-12-10',
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'location' => 'Studio',
            'total_price' => 500000,
            'dp_amount' => 150000,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        Booking::create([
            'booking_code' => 'BK-R2',
            'user_id' => $customer->id,
            'package_id' => $pkgA->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => '2026-12-12',
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'location' => 'Studio',
            'total_price' => 500000,
            'dp_amount' => 150000,
            'status' => Booking::STATUS_CANCELLED,
        ]);

        $b3 = Booking::create([
            'booking_code' => 'BK-R3',
            'user_id' => $customer->id,
            'package_id' => $pkgB->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => '2026-11-15',
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'location' => 'Studio',
            'total_price' => 1000000,
            'dp_amount' => 300000,
            'status' => Booking::STATUS_COMPLETED,
        ]);

        Payment::create([
            'booking_id' => $b1->id,
            'type' => Payment::TYPE_DP,
            'amount' => 150000,
            'proof_path' => 'payment-proofs/a.jpg',
            'status' => Payment::STATUS_APPROVED,
            'verified_by' => $admin->id,
            'verified_at' => '2026-12-10 10:00:00',
        ]);

        Payment::create([
            'booking_id' => $b1->id,
            'type' => Payment::TYPE_FINAL,
            'amount' => 350000,
            'proof_path' => 'payment-proofs/b.jpg',
            'status' => Payment::STATUS_PENDING,
        ]);

        Payment::create([
            'booking_id' => $b3->id,
            'type' => Payment::TYPE_DP,
            'amount' => 300000,
            'proof_path' => 'payment-proofs/c.jpg',
            'status' => Payment::STATUS_APPROVED,
            'verified_by' => $admin->id,
            'verified_at' => '2026-11-15 10:00:00',
        ]);

        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Rp 450.000');

        $report = $this->actingAs($admin)->get(route('admin.reports.index', [
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
        ]));

        $report->assertOk()
            ->assertViewHas('summary', fn ($s) => $s['total_bookings'] === 2
                && $s['active_bookings'] === 1
                && $s['cancelled_bookings'] === 1
                && $s['active_booking_value'] === 500000
                && $s['verified_revenue'] === 150000)
            ->assertViewHas('topPackages', fn ($rows) => $rows->count() === 1
                && $rows->first()->name === 'Paket A'
                && (int) $rows->first()->total_bookings === 1);

        $this->actingAs($admin)->get(route('admin.reports.index', [
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-01',
        ]))->assertSessionHasErrors('end_date');
    }
}

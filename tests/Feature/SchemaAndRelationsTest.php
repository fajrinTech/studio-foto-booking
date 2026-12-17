<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Photographer;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchemaAndRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_runs_idempotently_with_expected_relations(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 4);
        $this->assertDatabaseCount('photographers', 2);
        $this->assertDatabaseCount('packages', 4);
        $this->assertDatabaseCount('bookings', 2);

        $raka = Photographer::whereHas('user', fn ($q) => $q->where('email', 'raka@studiofoto.test'))->firstOrFail();
        $this->assertCount(3, $raka->packages);

        $wisuda = Package::where('name', 'Wisuda Studio')->firstOrFail();
        $this->assertCount(2, $wisuda->photographers);

        $admin = User::where('email', 'admin@studiofoto.test')->firstOrFail();
        $this->assertTrue($admin->isAdmin());

        $booking = Booking::where('booking_code', 'BK-DEMO-0001')->with('payments')->firstOrFail();
        $this->assertSame(750000, $booking->dp_amount);
        $this->assertSame(750000, $booking->verifiedPaidAmount());
        $this->assertSame(1750000, $booking->remainingAmount());
        $this->assertFalse($booking->canBeCancelledByCustomer());
    }

    public function test_booking_transition_rules_and_payment_helpers(): void
    {
        $booking = new Booking(['status' => Booking::STATUS_PENDING_PAYMENT]);
        $this->assertTrue($booking->canTransitionTo(Booking::STATUS_CONFIRMED));
        $this->assertTrue($booking->canTransitionTo(Booking::STATUS_CANCELLED));
        $this->assertFalse($booking->canTransitionTo(Booking::STATUS_COMPLETED));

        $cancelled = new Booking(['status' => Booking::STATUS_CANCELLED]);
        $this->assertSame([], $cancelled->allowedNextStatuses());

        $this->assertSame(300000, Booking::calculateDp(1000000));
        $this->assertSame('DP (30%)', (new Payment(['type' => Payment::TYPE_DP]))->typeLabel());
    }
}

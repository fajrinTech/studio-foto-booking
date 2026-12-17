<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Photographer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_unused_package(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/paket-jasa', [
            'name' => 'Potret Personal',
            'category' => 'Lainnya',
            'price' => 350000,
            'duration_hours' => 1,
            'description' => 'Sesi studio singkat.',
            'photo' => UploadedFile::fake()->image('sample.jpg'),
            'is_active' => '1',
        ])->assertRedirect(route('admin.paket-jasa.index'));

        $package = Package::where('name', 'Potret Personal')->firstOrFail();
        $this->assertNotNull($package->photo);
        Storage::disk('public')->assertExists($package->photo);

        $this->actingAs($admin)->put("/admin/paket-jasa/{$package->id}", [
            'name' => 'Potret Personal Plus',
            'category' => 'Keluarga',
            'price' => 500000,
            'duration_hours' => 2,
            'is_active' => '0',
        ])->assertRedirect(route('admin.paket-jasa.index'));

        $package->refresh();
        $this->assertSame('Potret Personal Plus', $package->name);
        $this->assertFalse($package->is_active);

        $this->actingAs($admin)->delete("/admin/paket-jasa/{$package->id}")
            ->assertRedirect(route('admin.paket-jasa.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('packages', ['id' => $package->id]);
    }

    public function test_admin_cannot_delete_package_used_by_booking(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $photographerUser = User::factory()->photographer()->create();
        $photographer = Photographer::create(['user_id' => $photographerUser->id]);
        $package = Package::create([
            'name' => 'Wisuda',
            'category' => 'Wisuda',
            'price' => 450000,
            'duration_hours' => 1,
        ]);

        Booking::create([
            'booking_code' => 'BK-TEST-01',
            'user_id' => $customer->id,
            'package_id' => $package->id,
            'photographer_id' => $photographer->id,
            'shoot_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'location' => 'Studio',
            'total_price' => 450000,
            'dp_amount' => 135000,
            'status' => Booking::STATUS_PENDING_PAYMENT,
        ]);

        $this->actingAs($admin)->delete("/admin/paket-jasa/{$package->id}")
            ->assertRedirect(route('admin.paket-jasa.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('packages', ['id' => $package->id]);
    }
}

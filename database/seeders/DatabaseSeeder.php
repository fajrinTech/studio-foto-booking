<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Photographer;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@studiofoto.test'],
            [
                'name' => 'Admin Studio',
                'phone' => '081200000001',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        $photoUserA = User::updateOrCreate(
            ['email' => 'raka@studiofoto.test'],
            [
                'name' => 'Raka Pratama',
                'phone' => '081200000002',
                'password' => 'password',
                'role' => User::ROLE_PHOTOGRAPHER,
                'email_verified_at' => now(),
            ]
        );

        $photoUserB = User::updateOrCreate(
            ['email' => 'nadia@studiofoto.test'],
            [
                'name' => 'Nadia Kusuma',
                'phone' => '081200000003',
                'password' => 'password',
                'role' => User::ROLE_PHOTOGRAPHER,
                'email_verified_at' => now(),
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'pelanggan@studiofoto.test'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081200000004',
                'password' => 'password',
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
            ]
        );

        $photographerA = Photographer::updateOrCreate(
            ['user_id' => $photoUserA->id],
            [
                'specialty' => 'Prewedding & Wedding',
                'bio' => 'Fokus liputan outdoor dan pencahayaan natural.',
                'experience_years' => 4,
                'is_active' => true,
            ]
        );

        $photographerB = Photographer::updateOrCreate(
            ['user_id' => $photoUserB->id],
            [
                'specialty' => 'Wisuda, Keluarga & Produk',
                'bio' => 'Berpengalaman di sesi studio dan katalog produk UMKM.',
                'experience_years' => 3,
                'is_active' => true,
            ]
        );

        $prewedding = Package::updateOrCreate(
            ['name' => 'Prewedding Outdoor'],
            [
                'category' => 'Prewedding',
                'price' => 2500000,
                'duration_hours' => 4,
                'description' => 'Sesi foto outdoor 1 lokasi, 40 foto edit warna, dan seluruh file softcopy.',
                'photo' => 'images/samples/prewedding.jpg',
                'is_active' => true,
            ]
        );

        $wisuda = Package::updateOrCreate(
            ['name' => 'Wisuda Studio'],
            [
                'category' => 'Wisuda',
                'price' => 450000,
                'duration_hours' => 1,
                'description' => 'Sesi studio maksimal 5 orang, 15 foto edit, dan 2 cetak ukuran 10R.',
                'photo' => 'images/samples/wisuda.jpg',
                'is_active' => true,
            ]
        );

        $produk = Package::updateOrCreate(
            ['name' => 'Katalog Produk Dasar'],
            [
                'category' => 'Produk',
                'price' => 600000,
                'duration_hours' => 2,
                'description' => 'Pemotretan hingga 15 item produk dengan latar polos atau properti studio.',
                'photo' => 'images/samples/produk.jpg',
                'is_active' => true,
            ]
        );

        $event = Package::updateOrCreate(
            ['name' => 'Dokumentasi Event'],
            [
                'category' => 'Event',
                'price' => 1500000,
                'duration_hours' => 3,
                'description' => 'Liputan acara seminar, lamaran, atau gathering dengan hasil sortir dan edit.',
                'photo' => 'images/samples/event.jpg',
                'is_active' => true,
            ]
        );

        $photographerA->packages()->syncWithoutDetaching([$prewedding->id, $event->id, $wisuda->id]);
        $photographerB->packages()->syncWithoutDetaching([$wisuda->id, $produk->id, $event->id]);

        $confirmed = Booking::updateOrCreate(
            ['booking_code' => 'BK-DEMO-0001'],
            [
                'user_id' => $customer->id,
                'package_id' => $prewedding->id,
                'photographer_id' => $photographerA->id,
                'shoot_date' => now()->addDays(5)->toDateString(),
                'start_time' => '09:00:00',
                'end_time' => '13:00:00',
                'location' => 'Taman Kota Selatan',
                'notes' => 'Bawa reflektor tambahan.',
                'total_price' => $prewedding->price,
                'dp_amount' => Booking::calculateDp($prewedding->price),
                'status' => Booking::STATUS_CONFIRMED,
            ]
        );

        Payment::updateOrCreate(
            ['booking_id' => $confirmed->id, 'type' => Payment::TYPE_DP],
            [
                'amount' => $confirmed->dp_amount,
                'proof_path' => 'payment-proofs/demo-placeholder.txt',
                'status' => Payment::STATUS_APPROVED,
                'verified_by' => $admin->id,
                'verified_at' => now()->subDay(),
            ]
        );

        Booking::updateOrCreate(
            ['booking_code' => 'BK-DEMO-0002'],
            [
                'user_id' => $customer->id,
                'package_id' => $wisuda->id,
                'photographer_id' => $photographerB->id,
                'shoot_date' => now()->addDays(7)->toDateString(),
                'start_time' => '10:00:00',
                'end_time' => '11:00:00',
                'location' => 'Studio Utama Ruang A',
                'notes' => 'Datang bersama keluarga.',
                'total_price' => $wisuda->price,
                'dp_amount' => Booking::calculateDp($wisuda->price),
                'status' => Booking::STATUS_PENDING_PAYMENT,
            ]
        );
    }
}

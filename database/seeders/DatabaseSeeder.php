<?php

namespace Database\Seeders;

use App\Models\PhotoBooking;
use App\Models\PhotoPackage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'Admin Lensa Studio', 'email' => 'admin@lensastudio.test', 'role' => 'admin'],
            ['name' => 'Raka Pratama', 'email' => 'raka.fotografer@lensastudio.test', 'role' => 'fotografer'],
            ['name' => 'Nadia Putri', 'email' => 'nadia.fotografer@lensastudio.test', 'role' => 'fotografer'],
            ['name' => 'Alya Maharani', 'email' => 'alya@example.test', 'role' => 'pelanggan'],
            ['name' => 'Bima Saputra', 'email' => 'bima@example.test', 'role' => 'pelanggan'],
            ['name' => 'Citra Lestari', 'email' => 'citra@example.test', 'role' => 'pelanggan'],
            ['name' => 'Dimas Arya', 'email' => 'dimas@example.test', 'role' => 'pelanggan'],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [...$account, 'password' => Hash::make('password'), 'email_verified_at' => now()],
            );
        }

        $packages = [
            ['name' => 'Portrait Mini', 'category' => 'Potret', 'description' => 'Sesi potret singkat untuk satu orang, termasuk 5 foto edit digital.', 'price' => 350000, 'duration_minutes' => 30],
            ['name' => 'Family Moments', 'category' => 'Keluarga', 'description' => 'Sesi keluarga santai untuk maksimal 5 orang, termasuk 15 foto edit digital.', 'price' => 850000, 'duration_minutes' => 60],
            ['name' => 'Prewedding Signature', 'category' => 'Prewedding', 'description' => 'Sesi pasangan di studio atau outdoor dengan 25 foto edit digital.', 'price' => 1750000, 'duration_minutes' => 120],
            ['name' => 'Graduation Story', 'category' => 'Wisuda', 'description' => 'Sesi wisuda personal dengan 12 foto edit digital dan 2 pergantian gaya.', 'price' => 650000, 'duration_minutes' => 60],
            ['name' => 'Product Essentials', 'category' => 'Produk', 'description' => 'Foto produk katalog untuk hingga 10 produk dengan latar studio.', 'price' => 1200000, 'duration_minutes' => 90],
        ];

        foreach ($packages as $package) {
            PhotoPackage::updateOrCreate(['name' => $package['name']], [...$package, 'is_active' => true]);
        }

        $bookings = [
            ['customer_name' => 'Alya Maharani', 'customer_email' => 'alya@example.test', 'package_name' => 'Family Moments', 'photographer_name' => 'Raka Pratama', 'total_price' => 850000, 'payment_status' => 'Lunas', 'payment_note' => 'Pembayaran diterima melalui transfer bank.', 'shoot_at' => today()->copy()->addDays(2)->setTime(10, 0), 'location' => 'Studio A · Lensa Studio', 'status' => 'Dijadwalkan'],
            ['customer_name' => 'Alya Maharani', 'customer_email' => 'alya@example.test', 'package_name' => 'Portrait Mini', 'photographer_name' => 'Nadia Putri', 'total_price' => 350000, 'payment_status' => 'Menunggu Verifikasi', 'payment_note' => 'Bukti transfer telah diunggah, menunggu pemeriksaan admin.', 'shoot_at' => today()->copy()->subDays(1)->setTime(14, 30), 'location' => 'Studio B · Lensa Studio', 'status' => 'Editing', 'result_url' => 'https://example.com/hasil-foto-portrait-mini', 'result_sent_at' => today()->copy()->subDays(1)->setTime(18, 0)],
            ['customer_name' => 'Bima Saputra', 'customer_email' => 'bima@example.test', 'package_name' => 'Graduation Story', 'photographer_name' => 'Raka Pratama', 'total_price' => 650000, 'payment_status' => 'Lunas', 'payment_note' => 'Lunas via QRIS.', 'shoot_at' => today()->copy()->subDays(4)->setTime(9, 0), 'location' => 'Studio Utama · Lensa Studio', 'status' => 'Selesai', 'result_url' => 'https://example.com/hasil-foto-graduation-story', 'result_sent_at' => today()->copy()->subDays(3)->setTime(16, 0)],
            ['customer_name' => 'Citra Lestari', 'customer_email' => 'citra@example.test', 'package_name' => 'Prewedding Signature', 'photographer_name' => 'Nadia Putri', 'total_price' => 1750000, 'payment_status' => 'Belum Bayar', 'payment_note' => 'Pembayaran dilakukan paling lambat sehari sebelum sesi.', 'shoot_at' => today()->copy()->addDays(5)->setTime(15, 30), 'location' => 'Taman Kota & Studio A', 'status' => 'Sedang Pemotretan'],
            ['customer_name' => 'Dimas Arya', 'customer_email' => 'dimas@example.test', 'package_name' => 'Product Essentials', 'photographer_name' => 'Raka Pratama', 'total_price' => 1200000, 'payment_status' => 'Menunggu Verifikasi', 'payment_note' => 'Transfer bank sedang diverifikasi.', 'shoot_at' => today()->copy()->addDays(1)->setTime(11, 0), 'location' => 'Studio Produk · Lensa Studio', 'status' => 'Dijadwalkan'],
        ];

        foreach ($bookings as $booking) {
            PhotoBooking::updateOrCreate(
                ['customer_email' => $booking['customer_email'], 'package_name' => $booking['package_name'], 'shoot_at' => $booking['shoot_at']],
                $booking,
            );
        }

        $this->call(PortfolioSeeder::class);
    }
}

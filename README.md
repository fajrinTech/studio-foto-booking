# Studio Foto Booking (Kelompok 1)

Sistem Pendaftaran dan Pemesanan Jasa Fotografi berbasis **Laravel 12** + **MySQL/MariaDB** + **Blade**.

## Anggota Kelompok 1
1. **Fajrin Widianto**: Fondasi, Booking & Pembayaran, Laporan, Review PR
2. **M. Paton Jaelani**: Paket Jasa & Halaman Depan (Publik)
3. **Naufal Sirajuddin**: Data Fotografer & Galeri Portofolio
4. **Suhanda**: Halaman Fotografer, Riwayat Pelanggan, Data Contoh, ERD & Slide

## Cara Setup di Laptop (Lokal)

Pastikan sudah install **PHP 8.2+**, **Composer**, **Node.js**, dan **MySQL/MariaDB** (XAMPP/Laragon).

1. Clone repo dan pindah ke branch `dev`:
   ```bash
   git clone https://github.com/fajrinTech/studio-foto-booking.git
   cd studio-foto-booking
   git checkout dev
   ```
2. Install library PHP dan JS:
   ```bash
   composer install
   npm install
   ```
3. Salin file konfigurasi dan generate key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL/MariaDB bernama `studio_foto_booking` (cek `DB_USERNAME` & `DB_PASSWORD` di `.env`), lalu jalankan migrasi + data awal & link storage:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
5. Jalankan server lokal (buka 2 terminal), atau jalankan `npm run build` sekali lalu cukup `php artisan serve`:
   ```bash
   php artisan serve
   npm run dev
   ```
   Buka browser di `http://127.0.0.1:8000`.

### Akun Contoh (Seeder)

Semua akun contoh memakai kata sandi `password` (hanya untuk pengembangan lokal):
- Admin: `admin@studiofoto.test`
- Fotografer: `raka@studiofoto.test`, `nadia@studiofoto.test`
- Pelanggan: `pelanggan@studiofoto.test`

Foto paket bawaan di `public/images/samples/` adalah contoh ilustrasi untuk kebutuhan demo.

## Aturan Git & Branch

- `main` : Versi stabil untuk demo/presentasi (jangan push langsung ke sini).
- `dev` : Tempat gabung semua fitur teman-teman.
- **Branch kerja** : Buat branch baru dari `dev` untuk tiap tugas, contoh:
  ```bash
  git checkout dev
  git pull origin dev
  git checkout -b fitur/paket-jasa
  ```
- Commit rutin saat ngerjain, lalu push ke branch sendiri dan buat **Pull Request** ke branch `dev`.

## Pembagian Tugas

| Anggota | Fokus |
| --- | --- |
| **Fajrin** | Fondasi project, login/register & hak akses (KF-01), booking & cek jadwal bentrok (KF-05, KF-06), pembayaran & verifikasi (KF-07), alur status pesanan (KF-08), dashboard admin & laporan (KF-11) |
| **Paton** | Kelola paket jasa + upload foto (KF-02), halaman depan, daftar paket + filter/cari, detail paket, galeri portofolio publik (KF-04) |
| **Naufal** | Kelola data fotografer + buat akun login fotografer (KF-01, KF-03), kelola galeri portofolio fotografer + upload foto (KF-03) |
| **Suhanda** | Halaman jadwal fotografer, ubah status pemotretan & kirim hasil foto (KF-09), halaman riwayat pesanan & hasil foto pelanggan (KF-10), data contoh (seeder), ERD & slide presentasi |

<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $raka = User::where('email', 'raka.fotografer@lensastudio.test')->first();
        $nadia = User::where('email', 'nadia.fotografer@lensastudio.test')->first();

        $works = [
            ['title' => 'Janji di Ujung Senja', 'category' => 'Wedding', 'description' => 'Potret pernikahan dengan cahaya sore yang hangat dan suasana intim.', 'image_path' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=85', 'photographer_id' => $raka?->id, 'is_featured' => true],
            ['title' => 'Hari yang Dinanti', 'category' => 'Graduation', 'description' => 'Sesi wisuda personal dengan karakter cerah dan penuh percaya diri.', 'image_path' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1200&q=85', 'photographer_id' => $nadia?->id, 'is_featured' => true],
            ['title' => 'Sebelum Kita Berdua', 'category' => 'Prewedding', 'description' => 'Cerita dua insan dalam suasana editorial yang sederhana dan elegan.', 'image_path' => 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=1200&q=85', 'photographer_id' => $raka?->id, 'is_featured' => true],
            ['title' => 'Ruang Kecil, Cerita Besar', 'category' => 'Family', 'description' => 'Momen keluarga yang natural, dekat, dan penuh tawa.', 'image_path' => 'https://images.unsplash.com/photo-1511895426328-dc8714191300?auto=format&fit=crop&w=1200&q=85', 'photographer_id' => $nadia?->id, 'is_featured' => true],
            ['title' => 'Form & Light', 'category' => 'Product', 'description' => 'Fotografi produk dengan komposisi bersih dan permainan cahaya yang tegas.', 'image_path' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1200&q=85', 'photographer_id' => $raka?->id, 'is_featured' => false],
            ['title' => 'Karakter dalam Cahaya', 'category' => 'Portrait', 'description' => 'Potret studio personal bernuansa modern dengan detail yang ekspresif.', 'image_path' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=1200&q=85', 'photographer_id' => $nadia?->id, 'is_featured' => false],
            ['title' => 'Tumbuh Bersama', 'category' => 'Family', 'description' => 'Sesi keluarga outdoor dengan warna lembut dan interaksi spontan.', 'image_path' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1200&q=85', 'photographer_id' => $raka?->id, 'is_featured' => false],
            ['title' => 'Detail yang Berbicara', 'category' => 'Product', 'description' => 'Karya produk minimalis yang menonjolkan tekstur dan bentuk.', 'image_path' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1200&q=85', 'photographer_id' => $nadia?->id, 'is_featured' => false],
        ];

        foreach ($works as $work) {
            Portfolio::updateOrCreate(['title' => $work['title']], $work);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $packages = Package::query()
            ->where('is_active', true)
            ->orderByRaw("CASE WHEN name = 'Prewedding Outdoor' THEN 0 WHEN name = 'Wisuda Studio' THEN 1 WHEN name = 'Katalog Produk Dasar' THEN 2 WHEN name = 'Dokumentasi Event' THEN 3 ELSE 4 END")
            ->orderByDesc('price')
            ->limit(4)
            ->get();

        return view('home', compact('packages'));
    }
}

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
            ->orderBy('price')
            ->limit(4)
            ->get();

        return view('home', compact('packages'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Portfolio::query()->select('category')->distinct()->orderBy('category')->pluck('category');
        $selectedCategory = $request->query('category');

        $portfolios = Portfolio::query()
            ->with('photographer:id,name')
            ->when($selectedCategory && $categories->contains($selectedCategory), fn ($query) => $query->where('category', $selectedCategory))
            ->orderByDesc('is_featured')
            ->latest()
            ->get();

        return view('portfolio.index', compact('portfolios', 'categories', 'selectedCategory'));
    }
}

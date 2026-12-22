<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioManagementController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureStaff($request);
        $portfolios = $this->portfolioQuery($request)->latest()->paginate(12);

        return view('portfolio.manage.index', compact('portfolios'));
    }

    public function create(Request $request): View
    {
        $this->ensureStaff($request);

        return view('portfolio.manage.form', ['portfolio' => new Portfolio]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureStaff($request);
        $data = $this->validatedData($request);
        $data['photographer_id'] = $request->user()->role === 'admin'
            ? ($request->integer('photographer_id') ?: null)
            : $request->user()->id;
        $this->storeImage($request, $data);
        $data['is_featured'] = $request->boolean('is_featured');

        Portfolio::create($data);

        return redirect()->route('portfolio.manage.index')->with('success', 'Karya portofolio berhasil ditambahkan.');
    }

    public function edit(Request $request, Portfolio $portfolio): View
    {
        $this->ensureStaff($request);
        $this->ensureOwnership($request, $portfolio);

        return view('portfolio.manage.form', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $this->ensureStaff($request);
        $this->ensureOwnership($request, $portfolio);
        $data = $this->validatedData($request, $portfolio);
        $this->storeImage($request, $data, $portfolio);
        $data['is_featured'] = $request->boolean('is_featured');

        $portfolio->update($data);

        return redirect()->route('portfolio.manage.index')->with('success', 'Karya portofolio berhasil diperbarui.');
    }

    public function destroy(Request $request, Portfolio $portfolio): RedirectResponse
    {
        $this->ensureStaff($request);
        $this->ensureOwnership($request, $portfolio);
        $this->deleteLocalImage($portfolio->image_path);
        $portfolio->delete();

        return back()->with('success', 'Karya portofolio berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Portfolio $portfolio = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', Rule::in(Portfolio::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:2000'],
            'image_url' => array_filter(['nullable', $portfolio ? null : 'required_without:image_file', 'url', 'max:2048']),
            'image_file' => array_filter(['nullable', $portfolio ? null : 'required_without:image_url', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480']),
            'photographer_id' => ['nullable', 'integer', 'exists:users,id'],
        ], [
            'image_url.required_without' => 'Masukkan URL gambar atau pilih file foto.',
            'image_file.required_without' => 'Pilih file foto atau masukkan URL gambar.',
        ]);
    }

    private function storeImage(Request $request, array &$data, ?Portfolio $portfolio = null): void
    {
        if ($request->hasFile('image_file')) {
            $this->deleteLocalImage($portfolio?->image_path);
            $data['image_path'] = $request->file('image_file')->store('portfolios', 'public');
        } elseif ($request->filled('image_url')) {
            $this->deleteLocalImage($portfolio?->image_path);
            $data['image_path'] = $request->input('image_url');
        }
    }

    private function deleteLocalImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function portfolioQuery(Request $request)
    {
        $query = Portfolio::query()->with('photographer:id,name');

        return $request->user()->role === 'admin'
            ? $query
            : $query->where('photographer_id', $request->user()->id);
    }

    private function ensureStaff(Request $request): void
    {
        abort_unless(in_array($request->user()?->role, ['admin', 'fotografer'], true), 403);
    }

    private function ensureOwnership(Request $request, Portfolio $portfolio): void
    {
        abort_unless($request->user()->role === 'admin' || $portfolio->photographer_id === $request->user()->id, 403);
    }
}

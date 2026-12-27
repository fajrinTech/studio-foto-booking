<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PackageRequest;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PaketJasaController extends Controller
{
    public function index(Request $request): View
    {
        $packages = Package::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->input('search'));
                $query->where(function ($nested) use ($search) {
                    $nested->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->input('category')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.paket-jasa.index', [
            'packages' => $packages,
            'categories' => Package::CATEGORIES,
        ]);
    }

    public function create(): View
    {
        return view('admin.paket-jasa.create', [
            'categories' => Package::CATEGORIES,
        ]);
    }

    public function store(PackageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('packages', 'public');
        }

        Package::create($data);

        return redirect()
            ->route('admin.paket-jasa.index')
            ->with('success', 'Paket jasa berhasil ditambahkan.');
    }

    public function edit(Package $package): View
    {
        return view('admin.paket-jasa.edit', [
            'package' => $package,
            'categories' => Package::CATEGORIES,
        ]);
    }

    public function update(PackageRequest $request, Package $package): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            if ($package->photo && ! str_starts_with($package->photo, 'images/')) {
                Storage::disk('public')->delete($package->photo);
            }

            $data['photo'] = $request->file('photo')->store('packages', 'public');
        }

        $package->update($data);

        return redirect()
            ->route('admin.paket-jasa.index')
            ->with('success', 'Paket jasa berhasil diperbarui.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        if ($package->bookings()->exists()) {
            return redirect()
                ->route('admin.paket-jasa.index')
                ->with('error', 'Paket tidak dapat dihapus karena sudah dipakai pada pemesanan.');
        }

        if ($package->photo && ! str_starts_with($package->photo, 'images/')) {
            Storage::disk('public')->delete($package->photo);
        }

        $package->delete();

        return redirect()
            ->route('admin.paket-jasa.index')
            ->with('success', 'Paket jasa berhasil dihapus.');
    }
}

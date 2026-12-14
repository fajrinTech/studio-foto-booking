<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketJasa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaketJasaController extends Controller
{
    public function index(Request $request)
    {
        $pakets = PaketJasa::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.paket-jasa.index', compact('pakets'));
    }

    public function create()
    {
        return view('admin.paket-jasa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'durasi' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('paket-jasa', 'public');
        }

        PaketJasa::create($validated);

        return redirect()
            ->route('admin.paket-jasa.index')
            ->with('success', 'Paket jasa berhasil ditambahkan.');
    }

    public function edit(PaketJasa $paketJasa)
    {
        return view('admin.paket-jasa.edit', compact('paketJasa'));
    }

    public function update(Request $request, PaketJasa $paketJasa)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'durasi' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($paketJasa->foto) {
                Storage::disk('public')->delete($paketJasa->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('paket-jasa', 'public');
        }

        $paketJasa->update($validated);

        return redirect()
            ->route('admin.paket-jasa.index')
            ->with('success', 'Paket jasa berhasil diperbarui.');
    }

    public function destroy(PaketJasa $paketJasa)
    {
        if ($paketJasa->foto) {
            Storage::disk('public')->delete($paketJasa->foto);
        }

        $paketJasa->delete();

        return redirect()
            ->route('admin.paket-jasa.index')
            ->with('success', 'Paket jasa berhasil dihapus.');
    }
}

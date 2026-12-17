@extends('layouts.app')

@section('title', 'Paket Jasa | Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 border-b-2 border-ink mb-6">
        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink">Data Paket Jasa</h1>
            <p class="mt-1 text-sm text-muted">Kelola paket fotografi yang tampil di beranda dan formulir pemesanan.</p>
        </div>
        <a href="{{ route('admin.paket-jasa.create') }}" class="inline-flex items-center justify-center min-h-11 px-6 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow-sm poster-btn">
            Tambah Paket
        </a>
    </div>

    <form method="GET" action="{{ route('admin.paket-jasa.index') }}" class="bg-white border-2 border-ink rounded-xl p-4 mb-6 poster-shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kategori..." aria-label="Cari paket" class="zine-input flex-1">
        <select name="category" aria-label="Filter kategori" class="zine-input sm:w-52">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="min-h-11 px-5 rounded-md border-2 border-ink bg-ink text-cream text-sm font-bold cursor-pointer hover:bg-cobalt">Cari</button>
            <a href="{{ route('admin.paket-jasa.index') }}" class="inline-flex items-center min-h-11 px-4 rounded-md border-2 border-ink bg-cream text-ink text-sm font-bold hover:bg-amber-pop">Reset</a>
        </div>
    </form>

    <div class="bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-ink text-cream font-mono text-[11px] uppercase">
                    <tr>
                        <th class="px-4 py-3.5 font-bold">No</th>
                        <th class="px-4 py-3.5 font-bold">Foto</th>
                        <th class="px-4 py-3.5 font-bold">Nama Paket</th>
                        <th class="px-4 py-3.5 font-bold">Kategori</th>
                        <th class="px-4 py-3.5 font-bold">Harga</th>
                        <th class="px-4 py-3.5 font-bold">Durasi</th>
                        <th class="px-4 py-3.5 font-bold">Status</th>
                        <th class="px-4 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line-soft">
                    @forelse($packages as $package)
                        <tr class="hover:bg-cream/60">
                            <td class="px-4 py-3 font-mono text-xs tabular-nums">{{ $loop->iteration + ($packages->currentPage() - 1) * $packages->perPage() }}</td>
                            <td class="px-4 py-3">
                                @if($package->photoUrl())
                                    <img src="{{ $package->photoUrl() }}" alt="{{ $package->name }}" class="w-14 h-10 object-cover rounded border-2 border-ink">
                                @else
                                    <span class="inline-flex w-14 h-10 items-center justify-center rounded border border-dashed border-ink font-mono text-[9px] text-muted">KOSONG</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-bold text-ink">{{ $package->name }}</td>
                            <td class="px-4 py-3">{{ $package->category }}</td>
                            <td class="px-4 py-3 font-mono text-xs font-bold whitespace-nowrap tabular-nums">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap tabular-nums">{{ $package->duration_hours }} jam</td>
                            <td class="px-4 py-3">
                                <span class="zine-badge {{ $package->is_active ? 'bg-emerald-300 text-ink border-ink' : 'bg-stone-200 text-muted border-ink' }}">
                                    {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.paket-jasa.edit', $package) }}" class="text-cobalt font-bold underline mr-3">Edit</a>
                                <form method="POST" action="{{ route('admin.paket-jasa.destroy', $package) }}" class="inline" onsubmit="return confirm('Hapus paket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700 font-bold underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-muted">
                                Belum ada data paket jasa. Klik Tambah Paket untuk menambahkan paket pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $packages->links() }}</div>
@endsection

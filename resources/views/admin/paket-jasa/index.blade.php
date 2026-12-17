@extends('layouts.app')

@section('title', 'Paket Jasa | Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-ink">Data Paket Jasa</h1>
            <p class="mt-1 text-sm text-muted">Kelola paket fotografi yang tersedia untuk pemesanan.</p>
        </div>
        <a href="{{ route('admin.paket-jasa.create') }}" class="inline-flex items-center justify-center min-h-11 px-5 rounded-md bg-accent text-white text-sm font-medium hover:bg-accent-hover">
            Tambah Paket
        </a>
    </div>

    <form method="GET" action="{{ route('admin.paket-jasa.index') }}" class="bg-white border border-line rounded-lg p-4 mb-5 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kategori..." aria-label="Cari paket"
            class="flex-1 min-h-11 rounded-md border border-line px-3 text-sm bg-white">
        <select name="category" aria-label="Filter kategori" class="min-h-11 rounded-md border border-line px-3 text-sm bg-white">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="min-h-11 px-4 rounded-md bg-ink text-white text-sm font-medium cursor-pointer">Cari</button>
            <a href="{{ route('admin.paket-jasa.index') }}" class="inline-flex items-center min-h-11 px-4 rounded-md border border-line text-sm text-ink hover:bg-stone-100">Reset</a>
        </div>
    </form>

    <div class="bg-white border border-line rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 border-b border-line text-xs text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">No</th>
                        <th class="px-4 py-3 font-medium">Nama Paket</th>
                        <th class="px-4 py-3 font-medium">Kategori</th>
                        <th class="px-4 py-3 font-medium">Harga</th>
                        <th class="px-4 py-3 font-medium">Durasi</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($packages as $package)
                        <tr>
                            <td class="px-4 py-3 tabular-nums">{{ $loop->iteration + ($packages->currentPage() - 1) * $packages->perPage() }}</td>
                            <td class="px-4 py-3 font-medium text-ink">{{ $package->name }}</td>
                            <td class="px-4 py-3">{{ $package->category }}</td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">{{ $package->duration_hours }} jam</td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-sm border {{ $package->is_active ? 'bg-emerald-100 text-emerald-900 border-emerald-300' : 'bg-stone-100 text-stone-700 border-stone-300' }}">
                                    {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.paket-jasa.edit', $package) }}" class="text-accent font-medium underline mr-3">Edit</a>
                                <form method="POST" action="{{ route('admin.paket-jasa.destroy', $package) }}" class="inline" onsubmit="return confirm('Hapus paket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700 font-medium underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-muted">Belum ada data paket jasa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $packages->links() }}</div>
@endsection

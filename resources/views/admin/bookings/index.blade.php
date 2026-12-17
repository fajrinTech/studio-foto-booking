@extends('layouts.app')

@section('title', 'Kelola Pemesanan | Admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-ink">Daftar Pemesanan</h1>
        <p class="mt-1 text-sm text-muted">Pantau jadwal, verifikasi bukti bayar, dan perbarui status pesanan.</p>
    </div>

    <form method="GET" action="{{ route('admin.bookings.index') }}" class="bg-white border border-line rounded-lg p-4 mb-5 grid grid-cols-1 sm:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode atau nama pelanggan..." aria-label="Cari pemesanan"
            class="min-h-11 rounded-md border border-line px-3 text-sm bg-white">
        <select name="status" aria-label="Filter status" class="min-h-11 rounded-md border border-line px-3 text-sm bg-white">
            <option value="">Semua status</option>
            @foreach($statuses as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <input type="date" name="shoot_date" value="{{ request('shoot_date') }}" aria-label="Filter tanggal pemotretan"
            class="min-h-11 rounded-md border border-line px-3 text-sm bg-white tabular-nums">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 min-h-11 px-4 rounded-md bg-ink text-white text-sm font-medium cursor-pointer">Filter</button>
            <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center min-h-11 px-4 rounded-md border border-line text-sm text-ink hover:bg-stone-100">Reset</a>
        </div>
    </form>

    <div class="bg-white border border-line rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 border-b border-line text-xs text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">Kode</th>
                        <th class="px-4 py-3 font-medium">Pelanggan</th>
                        <th class="px-4 py-3 font-medium">Paket</th>
                        <th class="px-4 py-3 font-medium">Fotografer</th>
                        <th class="px-4 py-3 font-medium">Jadwal</th>
                        <th class="px-4 py-3 font-medium">Terbayar</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap">{{ $booking->booking_code }}</td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-ink">{{ $booking->user->name }}</p>
                                <p class="text-xs text-muted">{{ $booking->user->phone }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $booking->package->name }}</td>
                            <td class="px-4 py-3">{{ $booking->photographer->user->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">
                                {{ $booking->shoot_date->format('d/m/Y') }}, {{ $booking->formattedTimeRange() }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums text-xs">
                                Rp {{ number_format($booking->verifiedPaidAmount(), 0, ',', '.') }}
                                <span class="block text-muted">dari Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-sm border {{ $booking->statusBadgeClass() }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="text-accent font-medium underline">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-muted">Belum ada pemesanan yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection

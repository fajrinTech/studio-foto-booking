@extends('layouts.app')

@section('title', 'Kelola Pemesanan | Admin')

@section('content')
    <div class="pb-6 border-b-2 border-ink mb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-ink">Daftar Pemesanan</h1>
        <p class="mt-1 text-sm text-muted">Pantau jadwal, verifikasi bukti bayar, dan perbarui status pesanan.</p>
    </div>

    <form method="GET" action="{{ route('admin.bookings.index') }}" class="bg-white border-2 border-ink rounded-xl p-4 mb-6 poster-shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode atau nama pelanggan..." aria-label="Cari pemesanan" class="zine-input">
        <select name="status" aria-label="Filter status" class="zine-input">
            <option value="">Semua status</option>
            @foreach($statuses as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <input type="date" name="shoot_date" value="{{ request('shoot_date') }}" aria-label="Filter tanggal pemotretan" class="zine-input tabular-nums">
        <div class="flex gap-2">
            <button type="submit" class="flex-1 min-h-11 px-4 rounded-md border-2 border-ink bg-ink text-cream text-sm font-bold cursor-pointer hover:bg-cobalt">Filter</button>
            <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center min-h-11 px-4 rounded-md border-2 border-ink bg-cream text-ink text-sm font-bold hover:bg-amber-pop">Reset</a>
        </div>
    </form>

    <div class="bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-ink text-cream font-mono text-[11px] uppercase">
                    <tr>
                        <th class="px-4 py-3.5 font-bold">Kode</th>
                        <th class="px-4 py-3.5 font-bold">Pelanggan</th>
                        <th class="px-4 py-3.5 font-bold">Paket</th>
                        <th class="px-4 py-3.5 font-bold">Fotografer</th>
                        <th class="px-4 py-3.5 font-bold">Jadwal</th>
                        <th class="px-4 py-3.5 font-bold">Terbayar</th>
                        <th class="px-4 py-3.5 font-bold">Status</th>
                        <th class="px-4 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line-soft">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-cream/60">
                            <td class="px-4 py-3 font-mono text-xs font-bold whitespace-nowrap">{{ $booking->booking_code }}</td>
                            <td class="px-4 py-3">
                                <p class="font-bold text-ink">{{ $booking->user->name }}</p>
                                <p class="font-mono text-[11px] text-muted">{{ $booking->user->phone }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $booking->package->name }}</td>
                            <td class="px-4 py-3">{{ $booking->photographer->user->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap tabular-nums">
                                {{ $booking->shoot_date->format('d/m/Y') }}, {{ $booking->formattedTimeRange() }}
                            </td>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap tabular-nums">
                                <span class="font-bold">Rp {{ number_format($booking->verifiedPaidAmount(), 0, ',', '.') }}</span>
                                <span class="block text-[11px] text-muted">dari Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="zine-badge {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="text-cobalt font-bold underline">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-muted">Tidak ada pemesanan yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection

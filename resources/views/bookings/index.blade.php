@extends('layouts.app')

@section('title', 'Pemesanan | Studio Foto Booking')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink">Daftar Pemesanan</h1>
            <p class="mt-1 text-sm text-muted">Pantau status pesanan dan riwayat pembayaran DP atau pelunasan.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="inline-flex items-center justify-center min-h-11 px-6 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow-sm poster-btn">
            Buat Booking Baru
        </a>
    </div>

    <form method="GET" action="{{ route('bookings.index') }}" class="bg-white border-2 border-ink rounded-xl p-4 mb-6 poster-shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode booking..." aria-label="Cari kode booking" class="zine-input flex-1">
        <select name="status" aria-label="Filter status" class="zine-input sm:w-56">
            <option value="">Semua status</option>
            @foreach($statuses as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="min-h-11 px-5 rounded-md border-2 border-ink bg-ink text-cream text-sm font-bold cursor-pointer hover:bg-cobalt">Filter</button>
            <a href="{{ route('bookings.index') }}" class="inline-flex items-center min-h-11 px-4 rounded-md border-2 border-ink bg-cream text-ink text-sm font-bold hover:bg-amber-pop">Reset</a>
        </div>
    </form>

    <div class="bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-ink text-cream font-mono text-[11px] uppercase">
                    <tr>
                        <th class="px-4 py-3.5 font-bold">Kode</th>
                        <th class="px-4 py-3.5 font-bold">Paket</th>
                        <th class="px-4 py-3.5 font-bold">Fotografer</th>
                        <th class="px-4 py-3.5 font-bold">Jadwal</th>
                        <th class="px-4 py-3.5 font-bold">Total</th>
                        <th class="px-4 py-3.5 font-bold">Status</th>
                        <th class="px-4 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line-soft">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-cream/60">
                            <td class="px-4 py-3 font-mono text-xs font-bold whitespace-nowrap">{{ $booking->booking_code }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $booking->package->name }}</td>
                            <td class="px-4 py-3">{{ $booking->photographer->user->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap tabular-nums">
                                {{ $booking->shoot_date->format('d/m/Y') }}, {{ $booking->formattedTimeRange() }}
                            </td>
                            <td class="px-4 py-3 font-mono text-xs font-bold whitespace-nowrap tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span class="zine-badge {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('bookings.show', $booking) }}" class="text-cobalt font-bold underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-muted">
                                @if(request()->hasAny(['search', 'status']))
                                    Tidak ada pemesanan yang cocok dengan filter. Coba tekan Reset.
                                @else
                                    Belum ada pemesanan. Klik Buat Booking Baru untuk menjadwalkan sesi pertama.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard Pelanggan | Studio Foto Booking')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink">Halo, {{ auth()->user()->name }}</h1>
            <p class="mt-1 text-sm text-muted">Ringkasan pemesanan jasa fotografi dan status pembayaran.</p>
        </div>
        <a href="{{ route('bookings.create') }}" class="inline-flex items-center justify-center min-h-12 px-6 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow poster-btn">
            Buat Booking Baru
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-6">
        <div class="md:col-span-5 bg-ink text-cream border-2 border-ink rounded-xl p-5 poster-shadow flex flex-col justify-between">
            <span class="self-start zine-badge bg-amber-pop text-ink border-ink">RINGKASAN</span>
            <div class="mt-4">
                <p class="text-xs text-muted-dark">Total Pemesanan</p>
                <p class="mt-1 font-display text-4xl font-extrabold text-cream tabular-nums">{{ $stats['total'] }}</p>
            </div>
        </div>
        <div class="md:col-span-4 bg-amber-pop text-ink border-2 border-ink rounded-xl p-5 poster-shadow flex flex-col justify-between">
            <span class="self-start zine-badge bg-white text-ink border-ink">PERLU BAYAR</span>
            <div class="mt-4 flex items-end justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold text-ink">Menunggu Pembayaran</p>
                    <p class="mt-1 font-display text-4xl font-extrabold text-ink tabular-nums">{{ $stats['pending'] }}</p>
                </div>
                <a href="{{ route('bookings.index', ['status' => 'menunggu_pembayaran']) }}" class="text-xs font-bold underline text-ink">Cek</a>
            </div>
        </div>
        <div class="md:col-span-3 bg-white border-2 border-ink rounded-xl p-5 poster-shadow-cobalt flex flex-col justify-between gap-3">
            <div>
                <p class="font-mono text-xs text-muted uppercase">Sedang Berjalan</p>
                <p class="font-display text-2xl font-extrabold text-cobalt tabular-nums">{{ $stats['active'] }}</p>
            </div>
            <div class="pt-2 border-t border-dashed border-line-soft">
                <p class="font-mono text-xs text-muted uppercase">Selesai</p>
                <p class="font-display text-2xl font-extrabold text-ink tabular-nums">{{ $stats['completed'] }}</p>
            </div>
        </div>
    </div>

    <div class="sprocket-dots mb-7" aria-hidden="true"></div>

    <section class="bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
        <div class="px-5 py-3.5 bg-cobalt text-white border-b-2 border-ink flex items-center justify-between gap-3">
            <h2 class="text-base font-extrabold text-white">Pemesanan Terbaru</h2>
            <a href="{{ route('bookings.index') }}" class="font-mono text-xs font-bold text-cream underline">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-cream border-b-2 border-ink font-mono text-[11px] uppercase">
                    <tr>
                        <th class="px-4 py-3 font-bold">Kode</th>
                        <th class="px-4 py-3 font-bold">Paket</th>
                        <th class="px-4 py-3 font-bold">Jadwal</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                        <th class="px-4 py-3 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line-soft">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-cream/60">
                            <td class="px-4 py-3 font-mono text-xs font-bold whitespace-nowrap">{{ $booking->booking_code }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $booking->package->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap tabular-nums">
                                {{ $booking->shoot_date->format('d/m/Y') }}, {{ $booking->formattedTimeRange() }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="zine-badge {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('bookings.show', $booking) }}" class="text-cobalt font-bold underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-muted">
                                Belum ada pemesanan. Mulai dengan menekan tombol Buat Booking Baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

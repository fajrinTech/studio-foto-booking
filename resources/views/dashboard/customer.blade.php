@extends('layouts.app')

@section('title', 'Dashboard Pelanggan | Studio Foto Booking')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-ink">Halo, {{ auth()->user()->name }}</h1>
            <p class="mt-1 text-sm text-muted">Ringkasan pemesanan jasa fotografi dan status pembayaran.</p>
        </div>
        @if(Route::has('bookings.create'))
            <a href="{{ route('bookings.create') }}" class="inline-flex items-center justify-center min-h-11 px-5 rounded-md bg-accent text-white text-sm font-medium hover:bg-accent-hover">
                Buat Booking Baru
            </a>
        @endif
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white border border-line rounded-lg p-4">
            <p class="text-xs text-muted">Total Pemesanan</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-4">
            <p class="text-xs text-muted">Menunggu Pembayaran</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-4">
            <p class="text-xs text-muted">Sedang Berjalan</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['active'] }}</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-4">
            <p class="text-xs text-muted">Selesai</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['completed'] }}</p>
        </div>
    </div>

    <section class="bg-white border border-line rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-line flex items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-ink">Pemesanan Terbaru</h2>
            @if(Route::has('bookings.index'))
                <a href="{{ route('bookings.index') }}" class="text-sm text-accent font-medium underline">Lihat semua</a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 border-b border-line text-xs text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">Kode</th>
                        <th class="px-4 py-3 font-medium">Paket</th>
                        <th class="px-4 py-3 font-medium">Jadwal</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap">{{ $booking->booking_code }}</td>
                            <td class="px-4 py-3">{{ $booking->package->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">
                                {{ $booking->shoot_date->format('d/m/Y') }}, {{ $booking->formattedTimeRange() }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-sm border {{ $booking->statusBadgeClass() }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if(Route::has('bookings.show'))
                                    <a href="{{ route('bookings.show', $booking) }}" class="text-accent font-medium underline">Detail</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada pemesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

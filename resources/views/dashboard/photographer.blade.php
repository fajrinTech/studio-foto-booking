@extends('layouts.app')

@section('title', 'Dashboard Fotografer | Studio Foto Booking')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-ink">Dashboard Fotografer</h1>
        <p class="mt-1 text-sm text-muted">
            Ringkasan jadwal untuk {{ auth()->user()->name }}. Pembaruan status pemotretan dan unggah hasil foto akan dilengkapi di modul KF-09.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white border border-line rounded-lg p-4">
            <p class="text-xs text-muted">Total Penugasan</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-4">
            <p class="text-xs text-muted">Terkonfirmasi</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['confirmed'] }}</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-4">
            <p class="text-xs text-muted">Selesai</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['completed'] }}</p>
        </div>
    </div>

    <section class="bg-white border border-line rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-line">
            <h2 class="text-lg font-bold text-ink">Jadwal Aktif</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 border-b border-line text-xs text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">Tanggal</th>
                        <th class="px-4 py-3 font-medium">Jam</th>
                        <th class="px-4 py-3 font-medium">Paket</th>
                        <th class="px-4 py-3 font-medium">Pelanggan</th>
                        <th class="px-4 py-3 font-medium">Lokasi</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($upcomingBookings as $booking)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">{{ $booking->shoot_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">{{ $booking->formattedTimeRange() }}</td>
                            <td class="px-4 py-3">{{ $booking->package->name }}</td>
                            <td class="px-4 py-3">{{ $booking->user->name }}</td>
                            <td class="px-4 py-3">{{ $booking->location }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-sm border {{ $booking->statusBadgeClass() }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-muted">Belum ada jadwal penugasan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

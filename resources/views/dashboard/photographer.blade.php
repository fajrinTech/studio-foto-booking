@extends('layouts.app')

@section('title', 'Dashboard Fotografer | Studio Foto Booking')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-ink">Dashboard Fotografer</h1>
        <p class="mt-1 text-sm text-muted">
            Ringkasan jadwal untuk {{ auth()->user()->name }}. Pembaruan status pemotretan dan unggah hasil foto akan dilengkapi di modul KF-09.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-ink text-cream border-2 border-ink rounded-xl p-5 poster-shadow">
            <p class="font-mono text-xs text-amber-pop uppercase">Total Penugasan</p>
            <p class="mt-2 font-display text-4xl font-extrabold text-cream tabular-nums">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-cobalt text-white border-2 border-ink rounded-xl p-5 poster-shadow">
            <p class="font-mono text-xs text-cream uppercase">Terkonfirmasi</p>
            <p class="mt-2 font-display text-4xl font-extrabold text-white tabular-nums">{{ $stats['confirmed'] }}</p>
        </div>
        <div class="bg-amber-pop text-ink border-2 border-ink rounded-xl p-5 poster-shadow">
            <p class="font-mono text-xs text-ink uppercase">Selesai</p>
            <p class="mt-2 font-display text-4xl font-extrabold text-ink tabular-nums">{{ $stats['completed'] }}</p>
        </div>
    </div>

    <div class="sprocket-dots mb-7" aria-hidden="true"></div>

    <section class="bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
        <div class="px-5 py-3.5 bg-ink text-cream border-b-2 border-ink">
            <h2 class="text-base font-extrabold text-cream">Jadwal Aktif</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-cream border-b-2 border-ink font-mono text-[11px] uppercase">
                    <tr>
                        <th class="px-4 py-3 font-bold">Tanggal</th>
                        <th class="px-4 py-3 font-bold">Jam</th>
                        <th class="px-4 py-3 font-bold">Paket</th>
                        <th class="px-4 py-3 font-bold">Pelanggan</th>
                        <th class="px-4 py-3 font-bold">Lokasi</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line-soft">
                    @forelse($upcomingBookings as $booking)
                        <tr class="hover:bg-cream/60">
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap tabular-nums">{{ $booking->shoot_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap tabular-nums">{{ $booking->formattedTimeRange() }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $booking->package->name }}</td>
                            <td class="px-4 py-3">{{ $booking->user->name }}</td>
                            <td class="px-4 py-3">{{ $booking->location }}</td>
                            <td class="px-4 py-3">
                                <span class="zine-badge {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-muted">Belum ada jadwal penugasan untuk akun ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

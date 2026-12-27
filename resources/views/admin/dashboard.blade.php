@extends('layouts.app')

@section('title', 'Dashboard Admin | Studio Foto Booking')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 border-b-2 border-ink mb-6">
        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-ink">Dashboard Admin</h1>
            <p class="mt-1 text-sm text-muted">Verifikasi bukti bayar terlebih dahulu, lalu pantau pemesanan aktif.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center justify-center min-h-11 px-5 rounded-md border-2 border-ink bg-white text-ink text-sm font-bold poster-shadow-sm poster-btn">
                Laporan
            </a>
            <a href="{{ route('admin.paket-jasa.create') }}" class="inline-flex items-center justify-center min-h-11 px-5 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow-sm poster-btn">
                Tambah Paket
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">
        <div class="lg:col-span-7 bg-ink text-cream border-2 border-ink rounded-xl p-6 poster-shadow-lg flex flex-col justify-between min-h-44">
            <div class="flex items-center justify-between gap-2">
                <span class="zine-badge bg-amber-pop text-ink border-ink">TERVERIFIKASI</span>
                <span class="font-mono text-xs text-muted-dark">FRAME 01A</span>
            </div>
            <div class="mt-6">
                <p class="text-xs text-muted-dark font-medium">Pendapatan Terverifikasi</p>
                <p class="mt-1 font-display text-3xl sm:text-5xl font-extrabold text-cream tabular-nums">
                    Rp {{ number_format($stats['verified_revenue'], 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="lg:col-span-5 bg-amber-pop text-ink border-2 border-ink rounded-xl p-6 poster-shadow-lg flex flex-col justify-between min-h-44">
            <div class="flex items-center justify-between gap-2">
                <span class="zine-badge bg-flash text-ink border-ink">ANTREAN KASIR</span>
                <span class="font-mono text-xs font-bold text-ink">FRAME 02A</span>
            </div>
            <div class="mt-6 flex items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold text-ink">Pembayaran Menunggu</p>
                    <p class="mt-1 font-display text-4xl sm:text-5xl font-extrabold text-ink tabular-nums">{{ $stats['pending_payments'] }}</p>
                </div>
                <a href="{{ route('admin.payments.index', ['status' => 'menunggu']) }}" class="inline-flex items-center justify-center min-h-11 px-4 rounded-md border-2 border-ink bg-ink text-cream text-xs font-bold hover:bg-cobalt">
                    Buka Antrean
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white border-2 border-cobalt rounded-xl poster-shadow-cobalt grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-line-soft mb-7">
        <div class="px-5 py-4 flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-ink">Total Pemesanan</span>
            <span class="font-mono text-lg font-bold text-cobalt tabular-nums">{{ $stats['bookings'] }}</span>
        </div>
        <div class="px-5 py-4 flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-ink">Paket Jasa</span>
            <span class="font-mono text-lg font-bold text-cobalt tabular-nums">{{ $stats['packages'] }}</span>
        </div>
        <div class="px-5 py-4 flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-ink">Fotografer</span>
            <span class="font-mono text-lg font-bold text-cobalt tabular-nums">{{ $stats['photographers'] }}</span>
        </div>
        <div class="px-5 py-4 flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-ink">Pelanggan Terdaftar</span>
            <span class="font-mono text-lg font-bold text-cobalt tabular-nums">{{ $stats['customers'] }}</span>
        </div>
    </div>

    <div class="sprocket-dots mb-7" aria-hidden="true"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <section class="lg:col-span-7 bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
            <div class="px-5 py-3.5 bg-ink text-cream border-b-2 border-ink flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-6 px-2 items-center justify-center rounded-sm bg-flash text-ink font-mono text-[11px] font-bold">03A</span>
                    <h2 class="text-base font-extrabold text-cream">Menunggu Verifikasi</h2>
                </div>
                <span class="font-mono text-xs text-muted-dark">{{ $pendingPayments->count() }} ANTREAN</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-cream border-b-2 border-ink font-mono text-[11px] uppercase">
                        <tr>
                            <th class="px-4 py-3 font-bold">Kode</th>
                            <th class="px-4 py-3 font-bold">Pelanggan</th>
                            <th class="px-4 py-3 font-bold">Nominal</th>
                            <th class="px-4 py-3 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line-soft">
                        @forelse($pendingPayments as $payment)
                            <tr class="hover:bg-cream/60">
                                <td class="px-4 py-3 font-mono text-xs font-bold whitespace-nowrap">{{ $payment->booking->booking_code }}</td>
                                <td class="px-4 py-3 font-semibold">{{ $payment->booking->user->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap font-mono text-xs tabular-nums">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    <span class="block text-[11px] text-muted">{{ $payment->typeLabel() }}</span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.bookings.show', $payment->booking_id) }}" class="text-cobalt font-bold underline">Periksa</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-12 text-center">
                                    <p class="font-display text-base font-bold text-ink">Antrean verifikasi bersih</p>
                                    <p class="mt-1 text-xs text-muted">Tidak ada bukti pembayaran yang menunggu pemeriksaan saat ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="lg:col-span-5 bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
            <div class="px-5 py-3.5 bg-cobalt text-white border-b-2 border-ink flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-6 px-2 items-center justify-center rounded-sm bg-amber-pop text-ink font-mono text-[11px] font-bold">04A</span>
                    <h2 class="text-base font-extrabold text-white">Pemesanan Terbaru</h2>
                </div>
                <span class="font-mono text-xs text-cream">{{ $recentBookings->count() }} ENTRI</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-cream border-b-2 border-ink font-mono text-[11px] uppercase">
                        <tr>
                            <th class="px-4 py-3 font-bold">Kode</th>
                            <th class="px-4 py-3 font-bold">Status</th>
                            <th class="px-4 py-3 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line-soft">
                        @forelse($recentBookings as $booking)
                            <tr class="hover:bg-cream/60">
                                <td class="px-4 py-3">
                                    <p class="font-mono text-xs font-bold whitespace-nowrap">{{ $booking->booking_code }}</p>
                                    <p class="text-xs text-muted">{{ $booking->user->name }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="zine-badge {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="text-ink font-bold underline hover:text-cobalt">Kelola</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-12 text-center text-muted">Belum ada pemesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

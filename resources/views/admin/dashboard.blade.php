@extends('layouts.app')

@section('title', 'Dashboard Admin | Studio Foto Booking')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-ink">Dashboard Admin</h1>
        <p class="mt-1 text-sm text-muted">Ringkasan operasional studio, antrean verifikasi pembayaran, dan pemesanan terbaru.</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <div class="bg-white border border-line border-t-2 border-t-accent rounded-lg p-5">
            <p class="text-xs text-muted">Pendapatan Terverifikasi</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">Rp {{ number_format($stats['verified_revenue'], 0, ',', '.') }}</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-5">
            <p class="text-xs text-muted">Pembayaran Menunggu</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['pending_payments'] }}</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-5">
            <p class="text-xs text-muted">Total Pemesanan</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['bookings'] }}</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-5">
            <p class="text-xs text-muted">Paket Jasa</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['packages'] }}</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-5">
            <p class="text-xs text-muted">Fotografer</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['photographers'] }}</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-5">
            <p class="text-xs text-muted">Pelanggan Terdaftar</p>
            <p class="mt-1 text-2xl font-semibold text-ink tabular-nums">{{ $stats['customers'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="bg-white border border-line rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-line flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-ink">Menunggu Verifikasi</h2>
                <a href="{{ route('admin.payments.index', ['status' => 'menunggu']) }}" class="text-sm text-accent font-medium underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-stone-50 border-b border-line text-xs text-muted">
                        <tr>
                            <th class="px-4 py-3 font-medium">Kode</th>
                            <th class="px-4 py-3 font-medium">Pelanggan</th>
                            <th class="px-4 py-3 font-medium">Nominal</th>
                            <th class="px-4 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($pendingPayments as $payment)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs whitespace-nowrap">{{ $payment->booking->booking_code }}</td>
                                <td class="px-4 py-3">{{ $payment->booking->user->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap tabular-nums">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    <span class="block text-xs text-muted">{{ $payment->typeLabel() }}</span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.bookings.show', $payment->booking_id) }}" class="text-accent font-medium underline">Periksa</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-muted">Tidak ada pembayaran menunggu verifikasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white border border-line rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-line flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-ink">Pemesanan Terbaru</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-sm text-accent font-medium underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-stone-50 border-b border-line text-xs text-muted">
                        <tr>
                            <th class="px-4 py-3 font-medium">Kode</th>
                            <th class="px-4 py-3 font-medium">Pelanggan</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($recentBookings as $booking)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs whitespace-nowrap">{{ $booking->booking_code }}</td>
                                <td class="px-4 py-3">
                                    <p>{{ $booking->user->name }}</p>
                                    <p class="text-xs text-muted">{{ $booking->package->name }}</p>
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
                                <td colspan="4" class="px-4 py-8 text-center text-muted">Belum ada pemesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

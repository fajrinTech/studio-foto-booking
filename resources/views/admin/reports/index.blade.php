@extends('layouts.app')

@section('title', 'Laporan | Admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-ink">Laporan Pemesanan dan Pendapatan</h1>
        <p class="mt-1 text-sm text-muted">Rekap jadwal pemotretan, pendapatan pembayaran terverifikasi, dan paket terlaris per periode.</p>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="bg-white border border-line rounded-lg p-4 mb-6 flex flex-col sm:flex-row sm:items-end gap-3">
        <div>
            <label for="start_date" class="block text-xs font-medium text-ink">Tanggal Awal</label>
            <input id="start_date" type="date" name="start_date" value="{{ old('start_date', $startDate) }}"
                class="mt-1 min-h-11 rounded-md border border-line px-3 text-sm bg-white tabular-nums">
        </div>
        <div>
            <label for="end_date" class="block text-xs font-medium text-ink">Tanggal Akhir</label>
            <input id="end_date" type="date" name="end_date" value="{{ old('end_date', $endDate) }}"
                class="mt-1 min-h-11 rounded-md border border-line px-3 text-sm bg-white tabular-nums">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="min-h-11 px-5 rounded-md bg-accent text-white text-sm font-medium hover:bg-accent-hover cursor-pointer">Tampilkan</button>
            <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center min-h-11 px-4 rounded-md border border-line text-sm text-ink hover:bg-stone-100">Bulan Ini</a>
        </div>
    </form>

    @if($errors->any())
        <div role="alert" class="mb-6 rounded-md border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white border border-line border-t-2 border-t-accent rounded-lg p-5">
            <p class="text-xs text-muted">Pendapatan Terverifikasi</p>
            <p class="mt-1 text-xl font-semibold text-ink tabular-nums">Rp {{ number_format($summary['verified_revenue'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-muted">Berdasarkan tanggal verifikasi</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-5">
            <p class="text-xs text-muted">Nilai Booking Aktif</p>
            <p class="mt-1 text-xl font-semibold text-ink tabular-nums">Rp {{ number_format($summary['active_booking_value'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-muted">Tidak termasuk dibatalkan</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-5">
            <p class="text-xs text-muted">Total Pemesanan</p>
            <p class="mt-1 text-xl font-semibold text-ink tabular-nums">{{ $summary['total_bookings'] }}</p>
            <p class="mt-1 text-xs text-muted tabular-nums">Aktif: {{ $summary['active_bookings'] }}</p>
        </div>
        <div class="bg-white border border-line rounded-lg p-5">
            <p class="text-xs text-muted">Dibatalkan</p>
            <p class="mt-1 text-xl font-semibold text-ink tabular-nums">{{ $summary['cancelled_bookings'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8 items-start">
        <section class="lg:col-span-2 bg-white border border-line rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-line">
                <h2 class="text-lg font-bold text-ink">Paket Terlaris</h2>
                <p class="text-xs text-muted">Hanya menghitung pemesanan yang tidak dibatalkan.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-stone-50 border-b border-line text-xs text-muted">
                        <tr>
                            <th class="px-4 py-3 font-medium">No</th>
                            <th class="px-4 py-3 font-medium">Paket</th>
                            <th class="px-4 py-3 font-medium">Kategori</th>
                            <th class="px-4 py-3 font-medium text-right">Jumlah</th>
                            <th class="px-4 py-3 font-medium text-right">Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($topPackages as $row)
                            <tr>
                                <td class="px-4 py-3 tabular-nums">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-medium text-ink">{{ $row->name }}</td>
                                <td class="px-4 py-3">{{ $row->category }}</td>
                                <td class="px-4 py-3 text-right tabular-nums">{{ $row->total_bookings }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap tabular-nums">Rp {{ number_format((int) $row->total_value, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-muted">Belum ada pemesanan aktif pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white border border-line rounded-lg p-5">
            <h2 class="text-lg font-bold text-ink">Rincian Status</h2>
            <dl class="mt-4 space-y-2.5 text-sm">
                @foreach(\App\Models\Booking::STATUS_LABELS as $key => $label)
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">{{ $label }}</dt>
                        <dd class="font-medium text-ink tabular-nums">{{ $statusBreakdown[$key] ?? 0 }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>

    <section class="bg-white border border-line rounded-lg overflow-hidden">
        <div class="px-5 py-4 border-b border-line">
            <h2 class="text-lg font-bold text-ink">Rekap Pemesanan ({{ $startDate }} s.d. {{ $endDate }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 border-b border-line text-xs text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">Tanggal</th>
                        <th class="px-4 py-3 font-medium">Kode</th>
                        <th class="px-4 py-3 font-medium">Pelanggan</th>
                        <th class="px-4 py-3 font-medium">Paket</th>
                        <th class="px-4 py-3 font-medium">Total</th>
                        <th class="px-4 py-3 font-medium">Terbayar</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">{{ $booking->shoot_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="text-accent underline">{{ $booking->booking_code }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $booking->user->name }}</td>
                            <td class="px-4 py-3">{{ $booking->package->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">Rp {{ number_format($booking->verifiedPaidAmount(), 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-sm border {{ $booking->statusBadgeClass() }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-muted">Tidak ada pemesanan pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection

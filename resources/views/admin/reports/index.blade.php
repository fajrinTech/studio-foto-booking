@extends('layouts.app')

@section('title', 'Laporan | Admin')

@section('content')
    <div class="pb-6 border-b-2 border-ink mb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-ink">Laporan Pemesanan dan Pendapatan</h1>
        <p class="mt-1 text-sm text-muted">Rekap jadwal pemotretan, pendapatan pembayaran terverifikasi, dan paket terlaris per periode.</p>
    </div>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="bg-white border-2 border-ink rounded-xl p-4 mb-6 poster-shadow-sm flex flex-col sm:flex-row sm:items-end gap-3">
        <div>
            <label for="start_date" class="block font-mono text-xs font-bold text-ink uppercase mb-1">Tanggal Awal</label>
            <input id="start_date" type="date" name="start_date" value="{{ old('start_date', $startDate) }}" class="zine-input tabular-nums">
        </div>
        <div>
            <label for="end_date" class="block font-mono text-xs font-bold text-ink uppercase mb-1">Tanggal Akhir</label>
            <input id="end_date" type="date" name="end_date" value="{{ old('end_date', $endDate) }}" class="zine-input tabular-nums">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="min-h-11 px-6 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow-sm poster-btn cursor-pointer">Tampilkan</button>
            <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center min-h-11 px-4 rounded-md border-2 border-ink bg-cream text-ink text-sm font-bold hover:bg-amber-pop">Bulan Ini</a>
        </div>
    </form>

    @if($errors->any())
        <div role="alert" class="mb-6 rounded-xl border-2 border-ink bg-red-200 px-5 py-3.5 text-sm font-semibold text-red-950 poster-shadow-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-7">
        <div class="md:col-span-5 bg-ink text-cream border-2 border-ink rounded-xl p-5 poster-shadow">
            <span class="zine-badge bg-amber-pop text-ink border-ink">TERVERIFIKASI</span>
            <p class="mt-4 text-xs text-muted-dark">Pendapatan Periode (berdasarkan tanggal verifikasi)</p>
            <p class="mt-1 font-display text-3xl font-extrabold text-cream tabular-nums">Rp {{ number_format($summary['verified_revenue'], 0, ',', '.') }}</p>
        </div>
        <div class="md:col-span-4 bg-amber-pop text-ink border-2 border-ink rounded-xl p-5 poster-shadow">
            <span class="zine-badge bg-white text-ink border-ink">NILAI AKTIF</span>
            <p class="mt-4 text-xs font-semibold text-ink">Total Booking (tanpa dibatalkan)</p>
            <p class="mt-1 font-display text-3xl font-extrabold text-ink tabular-nums">Rp {{ number_format($summary['active_booking_value'], 0, ',', '.') }}</p>
        </div>
        <div class="md:col-span-3 bg-white border-2 border-cobalt rounded-xl p-5 poster-shadow-cobalt flex flex-col justify-between gap-2">
            <div>
                <p class="font-mono text-xs text-muted uppercase">Total Pemesanan</p>
                <p class="font-display text-2xl font-extrabold text-cobalt tabular-nums">{{ $summary['total_bookings'] }}</p>
                <p class="font-mono text-[11px] text-muted tabular-nums">Aktif: {{ $summary['active_bookings'] }}</p>
            </div>
            <div class="pt-2 border-t border-dashed border-line-soft flex items-center justify-between">
                <span class="font-mono text-xs text-muted uppercase">Dibatalkan</span>
                <span class="font-mono text-sm font-bold text-red-800 tabular-nums">{{ $summary['cancelled_bookings'] }}</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-7 items-start">
        <section class="lg:col-span-8 bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
            <div class="px-5 py-3.5 bg-cobalt text-white border-b-2 border-ink">
                <h2 class="text-base font-extrabold text-white">Paket Terlaris</h2>
                <p class="font-mono text-[11px] text-cream">Hanya menghitung pemesanan yang tidak dibatalkan.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-cream border-b-2 border-ink font-mono text-[11px] uppercase">
                        <tr>
                            <th class="px-4 py-3 font-bold">No</th>
                            <th class="px-4 py-3 font-bold">Paket</th>
                            <th class="px-4 py-3 font-bold">Kategori</th>
                            <th class="px-4 py-3 font-bold text-right">Jumlah</th>
                            <th class="px-4 py-3 font-bold text-right">Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line-soft">
                        @forelse($topPackages as $row)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs tabular-nums">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-bold text-ink">{{ $row->name }}</td>
                                <td class="px-4 py-3">{{ $row->category }}</td>
                                <td class="px-4 py-3 font-mono text-right font-bold tabular-nums">{{ $row->total_bookings }}</td>
                                <td class="px-4 py-3 font-mono text-right whitespace-nowrap tabular-nums">Rp {{ number_format((int) $row->total_value, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada pemesanan aktif pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="lg:col-span-4 bg-white border-2 border-ink rounded-xl p-5 poster-shadow">
            <h2 class="text-base font-extrabold text-ink pb-3 border-b-2 border-ink">Rincian Status</h2>
            <dl class="mt-4 space-y-2.5 text-sm">
                @foreach(\App\Models\Booking::STATUS_LABELS as $key => $label)
                    <div class="flex justify-between gap-2 pb-1.5 border-b border-dashed border-line-soft last:border-b-0">
                        <dt class="text-muted">{{ $label }}</dt>
                        <dd class="font-mono font-bold text-ink tabular-nums">{{ $statusBreakdown[$key] ?? 0 }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>

    <div class="sprocket-dots mb-7" aria-hidden="true"></div>

    <section class="bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
        <div class="px-5 py-3.5 bg-ink text-cream border-b-2 border-ink flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-extrabold text-cream">Rekap Pemesanan</h2>
            <span class="font-mono text-xs text-amber-pop tabular-nums">{{ $startDate }} s.d. {{ $endDate }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-cream border-b-2 border-ink font-mono text-[11px] uppercase">
                    <tr>
                        <th class="px-4 py-3 font-bold">Tanggal</th>
                        <th class="px-4 py-3 font-bold">Kode</th>
                        <th class="px-4 py-3 font-bold">Pelanggan</th>
                        <th class="px-4 py-3 font-bold">Paket</th>
                        <th class="px-4 py-3 font-bold">Total</th>
                        <th class="px-4 py-3 font-bold">Terbayar</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line-soft">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-cream/60">
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap tabular-nums">{{ $booking->shoot_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-mono text-xs font-bold whitespace-nowrap">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="text-cobalt underline">{{ $booking->booking_code }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $booking->user->name }}</td>
                            <td class="px-4 py-3">{{ $booking->package->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap tabular-nums">Rp {{ number_format($booking->verifiedPaidAmount(), 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span class="zine-badge {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-muted">Tidak ada pemesanan pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-4">{{ $bookings->links() }}</div>
@endsection

@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran | Admin')

@section('content')
    <div class="pb-6 border-b-2 border-ink mb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-ink">Antrean Pembayaran</h1>
        <p class="mt-1 text-sm text-muted">Periksa bukti transfer DP dan pelunasan yang dikirim pelanggan.</p>
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="bg-white border-2 border-ink rounded-xl p-4 mb-6 poster-shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode booking atau nama pelanggan..." aria-label="Cari pembayaran" class="zine-input flex-1">
        <select name="status" aria-label="Filter status pembayaran" class="zine-input sm:w-56">
            <option value="">Semua status</option>
            @foreach($statuses as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="min-h-11 px-5 rounded-md border-2 border-ink bg-ink text-cream text-sm font-bold cursor-pointer hover:bg-cobalt">Filter</button>
            <a href="{{ route('admin.payments.index') }}" class="inline-flex items-center min-h-11 px-4 rounded-md border-2 border-ink bg-cream text-ink text-sm font-bold hover:bg-amber-pop">Reset</a>
        </div>
    </form>

    <div class="bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-ink text-cream font-mono text-[11px] uppercase">
                    <tr>
                        <th class="px-4 py-3.5 font-bold">Kode Booking</th>
                        <th class="px-4 py-3.5 font-bold">Pelanggan</th>
                        <th class="px-4 py-3.5 font-bold">Jenis</th>
                        <th class="px-4 py-3.5 font-bold">Nominal</th>
                        <th class="px-4 py-3.5 font-bold">Status</th>
                        <th class="px-4 py-3.5 font-bold">Tanggal Kirim</th>
                        <th class="px-4 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line-soft">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-cream/60">
                            <td class="px-4 py-3 font-mono text-xs font-bold whitespace-nowrap">{{ $payment->booking->booking_code }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $payment->booking->user->name }}</td>
                            <td class="px-4 py-3">{{ $payment->typeLabel() }}</td>
                            <td class="px-4 py-3 font-mono text-xs font-bold whitespace-nowrap tabular-nums">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span class="zine-badge {{ $payment->statusBadgeClass() }}">{{ $payment->statusLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap tabular-nums text-muted">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.bookings.show', $payment->booking_id) }}" class="text-cobalt font-bold underline">Periksa</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-muted">Tidak ada data pembayaran yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $payments->links() }}</div>
@endsection

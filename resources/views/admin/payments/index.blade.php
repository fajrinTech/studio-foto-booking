@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran | Admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-ink">Antrean Pembayaran</h1>
        <p class="mt-1 text-sm text-muted">Periksa bukti transfer DP dan pelunasan yang dikirim pelanggan.</p>
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="bg-white border border-line rounded-lg p-4 mb-5 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode booking atau nama pelanggan..." aria-label="Cari pembayaran"
            class="flex-1 min-h-11 rounded-md border border-line px-3 text-sm bg-white">
        <select name="status" aria-label="Filter status pembayaran" class="min-h-11 rounded-md border border-line px-3 text-sm bg-white">
            <option value="">Semua status</option>
            @foreach($statuses as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="min-h-11 px-4 rounded-md bg-ink text-white text-sm font-medium cursor-pointer">Filter</button>
            <a href="{{ route('admin.payments.index') }}" class="inline-flex items-center min-h-11 px-4 rounded-md border border-line text-sm text-ink hover:bg-stone-100">Reset</a>
        </div>
    </form>

    <div class="bg-white border border-line rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 border-b border-line text-xs text-muted">
                    <tr>
                        <th class="px-4 py-3 font-medium">Kode Booking</th>
                        <th class="px-4 py-3 font-medium">Pelanggan</th>
                        <th class="px-4 py-3 font-medium">Jenis</th>
                        <th class="px-4 py-3 font-medium">Nominal</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Tanggal Kirim</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($payments as $payment)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs whitespace-nowrap">{{ $payment->booking->booking_code }}</td>
                            <td class="px-4 py-3">{{ $payment->booking->user->name }}</td>
                            <td class="px-4 py-3">{{ $payment->typeLabel() }}</td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-sm border {{ $payment->statusBadgeClass() }}">
                                    {{ $payment->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap tabular-nums text-xs text-muted">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.bookings.show', $payment->booking_id) }}" class="text-accent font-medium underline">Periksa</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-muted">Belum ada data pembayaran yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $payments->links() }}</div>
@endsection

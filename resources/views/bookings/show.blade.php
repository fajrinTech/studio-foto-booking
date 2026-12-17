@extends('layouts.app')

@section('title', 'Detail '.$booking->booking_code.' | Studio Foto Booking')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('bookings.index') }}" class="font-mono text-xs font-bold text-cobalt underline">Kembali ke daftar pemesanan</a>
            <h1 class="mt-1.5 text-3xl sm:text-4xl font-extrabold text-ink font-mono">{{ $booking->booking_code }}</h1>
            <p class="mt-1 text-sm text-muted">Dibuat {{ $booking->created_at->format('d/m/Y H:i') }} WIB</p>
        </div>
        <span class="self-start zine-badge {{ $booking->statusBadgeClass() }} text-xs px-3 py-1.5 poster-shadow-sm">
            {{ $booking->statusLabel() }}
        </span>
    </div>

    @if($booking->status === \App\Models\Booking::STATUS_CANCELLED)
        <div class="mb-7 rounded-xl border-2 border-ink bg-red-200 px-5 py-4 text-sm font-bold text-red-950 poster-shadow-sm">
            Pemesanan ini dibatalkan. Slot jadwal fotografer sudah dilepas kembali.
        </div>
    @else
        @php
            $steps = \App\Models\Booking::FLOW_STEPS;
            $currentIndex = array_search($booking->status, $steps, true);
        @endphp
        <div class="mb-7 rounded-xl border-2 border-ink bg-ink text-cream overflow-hidden poster-shadow">
            <div class="sprocket-light mt-1.5" aria-hidden="true"></div>
            <ol aria-label="Tahap pesanan" class="p-4 grid grid-cols-1 sm:grid-cols-5 gap-2.5">
                @foreach($steps as $index => $stepKey)
                    @php
                        $done = $currentIndex !== false && $index < $currentIndex;
                        $active = $index === $currentIndex;
                    @endphp
                    <li class="rounded-md border-2 px-3 py-2.5 text-xs {{ $active ? 'border-amber-pop bg-amber-pop text-ink font-bold' : ($done ? 'border-emerald-400 bg-stone-900 text-emerald-300 font-semibold' : 'border-stone-700 bg-stone-950/70 text-muted-dark') }}">
                        <span class="block font-mono tabular-nums">0{{ $index + 1 }}</span>
                        <span class="mt-0.5 block">{{ \App\Models\Booking::STATUS_LABELS[$stepKey] }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        <div class="lg:col-span-8 space-y-6">
            <section class="bg-white border-2 border-ink rounded-xl p-6 poster-shadow">
                <h2 class="text-xl font-extrabold text-ink pb-3 border-b-2 border-ink">Informasi Pemotretan</h2>
                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="font-mono text-xs text-muted uppercase">Paket Jasa</dt>
                        <dd class="mt-0.5 font-bold text-ink">{{ $booking->package->name }} ({{ $booking->package->category }})</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-xs text-muted uppercase">Fotografer</dt>
                        <dd class="mt-0.5 font-bold text-ink">{{ $booking->photographer->user->name }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-xs text-muted uppercase">Tanggal</dt>
                        <dd class="mt-0.5 font-mono font-bold text-ink tabular-nums">{{ $booking->shoot_date->format('d/m/Y') }}</dd>
                    </div>
                    <div>
                        <dt class="font-mono text-xs text-muted uppercase">Waktu</dt>
                        <dd class="mt-0.5 font-mono font-bold text-ink tabular-nums">{{ $booking->formattedTimeRange() }} WIB ({{ $booking->package->duration_hours }} jam)</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-mono text-xs text-muted uppercase">Lokasi</dt>
                        <dd class="mt-0.5 text-ink">{{ $booking->location }}</dd>
                    </div>
                    @if($booking->notes)
                        <div class="sm:col-span-2">
                            <dt class="font-mono text-xs text-muted uppercase">Catatan</dt>
                            <dd class="mt-0.5 text-ink">{{ $booking->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            @if($booking->result_link || $booking->result_file)
                @php
                    $safeLink = $booking->result_link
                        && filter_var($booking->result_link, FILTER_VALIDATE_URL)
                        && preg_match('/^https?:\/\//i', $booking->result_link);
                @endphp
                <section class="bg-cobalt text-white border-2 border-ink rounded-xl p-6 poster-shadow">
                    <h2 class="text-xl font-extrabold text-white">Hasil Foto Tersedia</h2>
                    <div class="mt-4 flex flex-wrap gap-3 text-sm">
                        @if($safeLink)
                            <a href="{{ $booking->result_link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center min-h-11 px-5 rounded-full border-2 border-ink bg-amber-pop text-ink font-bold poster-shadow-sm poster-btn">
                                Buka Tautan Hasil Foto
                            </a>
                        @endif
                        @if($booking->result_file && \Illuminate\Support\Facades\Storage::disk('public')->exists($booking->result_file))
                            <a href="{{ asset('storage/'.$booking->result_file) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center min-h-11 px-5 rounded-full border-2 border-ink bg-white text-ink font-bold poster-shadow-sm poster-btn">
                                Unduh Berkas Hasil
                            </a>
                        @endif
                    </div>
                </section>
            @endif

            <section class="bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
                <div class="px-5 py-3.5 bg-ink text-cream border-b-2 border-ink flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-cream">Riwayat Bukti Pembayaran</h2>
                    <span class="font-mono text-xs text-amber-pop">{{ $booking->payments->count() }} ENTRI</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-cream border-b-2 border-ink font-mono text-[11px] text-ink uppercase">
                            <tr>
                                <th class="px-4 py-3 font-bold">Jenis</th>
                                <th class="px-4 py-3 font-bold">Nominal</th>
                                <th class="px-4 py-3 font-bold">Bukti</th>
                                <th class="px-4 py-3 font-bold">Status</th>
                                <th class="px-4 py-3 font-bold">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line-soft">
                            @forelse($booking->payments as $payment)
                                <tr>
                                    <td class="px-4 py-3 font-semibold">{{ $payment->typeLabel() }}</td>
                                    <td class="px-4 py-3 font-mono whitespace-nowrap tabular-nums">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if(\Illuminate\Support\Facades\Storage::disk('public')->exists($payment->proof_path))
                                            <a href="{{ asset('storage/'.$payment->proof_path) }}" target="_blank" rel="noopener noreferrer" class="text-cobalt font-bold underline">Lihat bukti</a>
                                        @else
                                            <span class="font-mono text-xs text-muted">Contoh data</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="zine-badge {{ $payment->statusBadgeClass() }}">{{ $payment->statusLabel() }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-muted">
                                        @if($payment->status === \App\Models\Payment::STATUS_REJECTED && $payment->rejection_reason)
                                            <span class="font-semibold text-red-800">{{ $payment->rejection_reason }}</span>
                                        @elseif($payment->verified_at)
                                            Diverifikasi {{ $payment->verified_at->format('d/m/Y H:i') }}
                                        @else
                                            Menunggu pemeriksaan admin
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-muted">
                                        Belum ada bukti transfer. Unggah bukti DP pada panel di samping agar jadwal segera dikonfirmasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="receipt-jagged bg-white border-2 border-b-0 border-ink rounded-t-xl p-6 poster-shadow mb-3">
                <p class="font-mono text-[11px] font-bold text-muted uppercase">Ringkasan Tagihan</p>
                <h2 class="text-xl font-extrabold text-ink pb-3 border-b-2 border-ink">RINCIAN BIAYA</h2>
                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Total Biaya</dt>
                        <dd class="font-mono font-bold text-ink tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Minimal DP ({{ \App\Models\Booking::DP_PERCENT }}%)</dt>
                        <dd class="font-mono text-ink tabular-nums">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Terverifikasi</dt>
                        <dd class="font-mono font-bold text-emerald-900 tabular-nums">Rp {{ number_format($booking->verifiedPaidAmount(), 0, ',', '.') }}</dd>
                    </div>
                    <div class="mt-3 rounded-lg border-2 border-ink bg-amber-pop px-3.5 py-2.5 flex justify-between items-center gap-2">
                        <dt class="font-display text-sm font-extrabold text-ink">Sisa Tagihan</dt>
                        <dd class="font-mono text-base font-bold text-ink tabular-nums">Rp {{ number_format($booking->remainingAmount(), 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            @if(! in_array($booking->status, [\App\Models\Booking::STATUS_CANCELLED, \App\Models\Booking::STATUS_COMPLETED], true)
                && $booking->remainingAmount() > 0)
                @php
                    $dpLocked = $booking->payments->where('type', \App\Models\Payment::TYPE_DP)
                        ->whereIn('status', [\App\Models\Payment::STATUS_PENDING, \App\Models\Payment::STATUS_APPROVED])
                        ->isNotEmpty();
                    $finalLocked = $booking->payments->where('type', \App\Models\Payment::TYPE_FINAL)
                        ->whereIn('status', [\App\Models\Payment::STATUS_PENDING, \App\Models\Payment::STATUS_APPROVED])
                        ->isNotEmpty();
                @endphp
                @if(! $dpLocked || ! $finalLocked)
                    <form method="POST" action="{{ route('bookings.payments.store', $booking) }}" enctype="multipart/form-data" class="bg-white border-2 border-ink rounded-xl p-6 poster-shadow space-y-4">
                        @csrf
                        <h2 class="text-lg font-extrabold text-ink">Unggah Bukti Transfer</h2>

                        <div>
                            <label for="type" class="block text-sm font-bold text-ink mb-1">Jenis Pembayaran</label>
                            <select id="type" name="type" required class="zine-input">
                                @if(! $dpLocked && $booking->remainingAmount() >= $booking->dp_amount)
                                    <option value="dp" @selected(old('type') === 'dp')>
                                        DP (30%) - Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}
                                    </option>
                                @endif
                                @if(! $finalLocked)
                                    <option value="pelunasan" @selected(old('type') === 'pelunasan')>
                                        Pelunasan - Rp {{ number_format($booking->remainingAmount(), 0, ',', '.') }}
                                    </option>
                                @endif
                            </select>
                            @error('type')
                                <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="proof" class="block text-sm font-bold text-ink mb-1">Bukti Transfer</label>
                            <input id="proof" type="file" name="proof" required accept="image/jpeg,image/png,image/webp,application/pdf"
                                class="block w-full text-xs text-muted file:mr-3 file:min-h-11 file:px-3.5 file:rounded-md file:border-2 file:border-ink file:bg-cream file:text-ink file:font-bold file:cursor-pointer">
                            <p class="mt-1 text-xs text-muted">JPG, PNG, WEBP, atau PDF, maksimal 4 MB.</p>
                            @error('proof')
                                <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" data-loading-text="Mengunggah bukti..."
                            class="w-full min-h-12 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow poster-btn cursor-pointer">
                            Kirim Bukti Bayar
                        </button>
                    </form>
                @endif
            @endif

            @if($booking->canBeCancelledByCustomer())
                <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan pemesanan ini?')" class="bg-white border-2 border-ink rounded-xl p-4">
                    @csrf
                    @method('PATCH')
                    <button type="submit" data-loading-text="Membatalkan..."
                        class="w-full min-h-11 rounded-md border-2 border-ink bg-red-100 text-red-950 text-sm font-bold hover:bg-red-200 cursor-pointer">
                        Batalkan Pemesanan
                    </button>
                </form>
            @endif
        </aside>
    </div>
@endsection

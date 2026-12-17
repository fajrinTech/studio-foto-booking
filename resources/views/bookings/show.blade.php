@extends('layouts.app')

@section('title', 'Detail '.$booking->booking_code.' | Studio Foto Booking')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('bookings.index') }}" class="text-xs text-muted underline">Kembali ke daftar pemesanan</a>
            <h1 class="mt-1 text-2xl sm:text-3xl font-bold text-ink font-mono">{{ $booking->booking_code }}</h1>
            <p class="mt-1 text-sm text-muted">Dibuat {{ $booking->created_at->format('d/m/Y H:i') }} WIB</p>
        </div>
        <span class="self-start inline-block px-3 py-1 text-xs font-medium rounded-sm border {{ $booking->statusBadgeClass() }}">
            {{ $booking->statusLabel() }}
        </span>
    </div>

    @if($booking->status === \App\Models\Booking::STATUS_CANCELLED)
        <div class="mb-6 rounded-md border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900">
            Pemesanan ini dibatalkan. Slot jadwal fotografer sudah dilepas kembali.
        </div>
    @else
        @php
            $steps = \App\Models\Booking::FLOW_STEPS;
            $currentIndex = array_search($booking->status, $steps, true);
        @endphp
        <ol aria-label="Tahap pesanan" class="mb-6 grid grid-cols-1 sm:grid-cols-5 gap-2">
            @foreach($steps as $index => $stepKey)
                @php
                    $done = $currentIndex !== false && $index < $currentIndex;
                    $active = $index === $currentIndex;
                @endphp
                <li class="rounded-md border px-3 py-2.5 text-xs {{ $active ? 'border-accent bg-white font-semibold text-accent' : ($done ? 'border-emerald-300 bg-emerald-50 text-emerald-900' : 'border-line bg-stone-50 text-muted') }}">
                    <span class="block tabular-nums">{{ $index + 1 }}.</span>
                    <span>{{ \App\Models\Booking::STATUS_LABELS[$stepKey] }}</span>
                </li>
            @endforeach
        </ol>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 space-y-6">
            <section class="bg-white border border-line rounded-lg p-6">
                <h2 class="text-lg font-bold text-ink">Informasi Pemotretan</h2>
                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-xs text-muted">Paket Jasa</dt>
                        <dd class="mt-0.5 font-medium text-ink">{{ $booking->package->name }} ({{ $booking->package->category }})</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">Fotografer</dt>
                        <dd class="mt-0.5 font-medium text-ink">{{ $booking->photographer->user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">Tanggal</dt>
                        <dd class="mt-0.5 font-medium text-ink tabular-nums">{{ $booking->shoot_date->format('d/m/Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">Waktu</dt>
                        <dd class="mt-0.5 font-medium text-ink tabular-nums">{{ $booking->formattedTimeRange() }} WIB ({{ $booking->package->duration_hours }} jam)</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-muted">Lokasi</dt>
                        <dd class="mt-0.5 text-ink">{{ $booking->location }}</dd>
                    </div>
                    @if($booking->notes)
                        <div class="sm:col-span-2">
                            <dt class="text-xs text-muted">Catatan</dt>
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
                <section class="bg-white border border-line rounded-lg p-6">
                    <h2 class="text-lg font-bold text-ink">Hasil Foto</h2>
                    <div class="mt-3 flex flex-wrap gap-3 text-sm">
                        @if($safeLink)
                            <a href="{{ $booking->result_link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center min-h-11 px-4 rounded-md bg-accent text-white font-medium hover:bg-accent-hover">
                                Buka Tautan Hasil Foto
                            </a>
                        @endif
                        @if($booking->result_file && \Illuminate\Support\Facades\Storage::disk('public')->exists($booking->result_file))
                            <a href="{{ asset('storage/'.$booking->result_file) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center min-h-11 px-4 rounded-md border border-line text-ink font-medium hover:bg-stone-100">
                                Unduh Berkas Hasil
                            </a>
                        @endif
                    </div>
                </section>
            @endif

            <section class="bg-white border border-line rounded-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-line">
                    <h2 class="text-lg font-bold text-ink">Riwayat Bukti Pembayaran</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-stone-50 border-b border-line text-xs text-muted">
                            <tr>
                                <th class="px-4 py-3 font-medium">Jenis</th>
                                <th class="px-4 py-3 font-medium">Nominal</th>
                                <th class="px-4 py-3 font-medium">Bukti</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                                <th class="px-4 py-3 font-medium">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @forelse($booking->payments as $payment)
                                <tr>
                                    <td class="px-4 py-3">{{ $payment->typeLabel() }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap tabular-nums">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if(\Illuminate\Support\Facades\Storage::disk('public')->exists($payment->proof_path))
                                            <a href="{{ asset('storage/'.$payment->proof_path) }}" target="_blank" rel="noopener noreferrer" class="text-accent underline">Lihat bukti</a>
                                        @else
                                            <span class="text-xs text-muted">Contoh data</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-sm border {{ $payment->statusBadgeClass() }}">
                                            {{ $payment->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-muted">
                                        @if($payment->status === \App\Models\Payment::STATUS_REJECTED && $payment->rejection_reason)
                                            <span class="text-red-800">{{ $payment->rejection_reason }}</span>
                                        @elseif($payment->verified_at)
                                            Diverifikasi {{ $payment->verified_at->format('d/m/Y H:i') }}
                                        @else
                                            Menunggu pemeriksaan admin
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-muted">Belum ada bukti pembayaran yang diunggah.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <aside class="space-y-6">
            <div class="bg-white border border-line rounded-lg p-6">
                <h2 class="text-lg font-bold text-ink">Ringkasan Pembayaran</h2>
                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Total Biaya</dt>
                        <dd class="font-medium text-ink tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Minimal DP ({{ \App\Models\Booking::DP_PERCENT }}%)</dt>
                        <dd class="text-ink tabular-nums">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Terverifikasi</dt>
                        <dd class="text-emerald-900 font-medium tabular-nums">Rp {{ number_format($booking->verifiedPaidAmount(), 0, ',', '.') }}</dd>
                    </div>
                    <div class="pt-2.5 border-t border-line flex justify-between gap-2">
                        <dt class="font-medium text-ink">Sisa Tagihan</dt>
                        <dd class="font-semibold text-accent tabular-nums">Rp {{ number_format($booking->remainingAmount(), 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            @if(Route::has('bookings.payments.store')
                && ! in_array($booking->status, [\App\Models\Booking::STATUS_CANCELLED, \App\Models\Booking::STATUS_COMPLETED], true)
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
                    <form method="POST" action="{{ route('bookings.payments.store', $booking) }}" enctype="multipart/form-data" class="bg-white border border-line border-t-2 border-t-accent rounded-lg p-6 space-y-4">
                        @csrf
                        <h2 class="text-lg font-bold text-ink">Unggah Bukti Transfer</h2>

                        <div>
                            <label for="type" class="block text-sm font-medium text-ink">Jenis Pembayaran</label>
                            <select id="type" name="type" required class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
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
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="proof" class="block text-sm font-medium text-ink">Bukti Transfer</label>
                            <input id="proof" type="file" name="proof" required accept="image/jpeg,image/png,image/webp,application/pdf"
                                class="mt-1 block w-full text-sm text-muted file:mr-3 file:min-h-11 file:px-3 file:rounded-md file:border file:border-line file:bg-stone-50 file:text-ink file:text-xs">
                            <p class="mt-1 text-xs text-muted">JPG, PNG, WEBP, atau PDF, maksimal 4 MB.</p>
                            @error('proof')
                                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" data-loading-text="Mengunggah..."
                            class="w-full min-h-11 rounded-md bg-accent text-white text-sm font-medium hover:bg-accent-hover cursor-pointer">
                            Kirim Bukti Bayar
                        </button>
                    </form>
                @endif
            @endif

            @if($booking->canBeCancelledByCustomer())
                <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan pemesanan ini?')" class="bg-white border border-line rounded-lg p-4">
                    @csrf
                    @method('PATCH')
                    <button type="submit" data-loading-text="Membatalkan..."
                        class="w-full min-h-11 rounded-md border border-red-300 text-red-800 text-sm font-medium hover:bg-red-50 cursor-pointer">
                        Batalkan Pemesanan
                    </button>
                </form>
            @endif
        </aside>
    </div>
@endsection

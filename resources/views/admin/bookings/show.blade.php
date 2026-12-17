@extends('layouts.app')

@section('title', 'Kelola '.$booking->booking_code.' | Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs text-muted underline">Kembali ke daftar pemesanan</a>
            <h1 class="mt-1 text-2xl sm:text-3xl font-bold text-ink font-mono">{{ $booking->booking_code }}</h1>
            <p class="mt-1 text-sm text-muted">Pelanggan: {{ $booking->user->name }} ({{ $booking->user->phone ?: $booking->user->email }})</p>
        </div>
        <span class="self-start inline-block px-3 py-1 text-xs font-medium rounded-sm border {{ $booking->statusBadgeClass() }}">
            {{ $booking->statusLabel() }}
        </span>
    </div>

    @if($errors->any())
        <div role="alert" class="mb-6 rounded-md border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 space-y-6">
            <section class="bg-white border border-line rounded-lg p-6">
                <h2 class="text-lg font-bold text-ink">Detail Pemotretan</h2>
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
                            <dt class="text-xs text-muted">Catatan Pelanggan</dt>
                            <dd class="mt-0.5 text-ink">{{ $booking->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="bg-white border border-line rounded-lg p-6">
                <h2 class="text-lg font-bold text-ink">Verifikasi Pembayaran</h2>
                <div class="mt-4 space-y-4">
                    @forelse($booking->payments as $payment)
                        <div class="border border-line rounded-md p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="text-sm font-semibold text-ink tabular-nums">
                                        {{ $payment->typeLabel() }}: Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-muted">Diunggah {{ $payment->created_at->format('d/m/Y H:i') }} WIB</p>
                                </div>
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-sm border {{ $payment->statusBadgeClass() }}">
                                    {{ $payment->statusLabel() }}
                                </span>
                            </div>

                            <div class="mt-3 text-sm">
                                @if(\Illuminate\Support\Facades\Storage::disk('public')->exists($payment->proof_path))
                                    <a href="{{ asset('storage/'.$payment->proof_path) }}" target="_blank" rel="noopener noreferrer" class="text-accent font-medium underline">
                                        Buka bukti transfer
                                    </a>
                                @else
                                    <span class="text-xs text-muted">Contoh data (tidak ada berkas di storage).</span>
                                @endif
                            </div>

                            @if($payment->status === \App\Models\Payment::STATUS_PENDING)
                                <div class="mt-4 pt-3 border-t border-line flex flex-col gap-3">
                                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="decision" value="diterima">
                                        <button type="submit" data-loading-text="Memverifikasi..."
                                            class="min-h-11 px-4 rounded-md bg-emerald-800 text-white text-sm font-medium hover:bg-emerald-900 cursor-pointer">
                                            Terima Pembayaran
                                        </button>
                                    </form>

                                    <details class="border border-red-200 rounded-md p-3 bg-red-50/50">
                                        <summary class="text-sm font-medium text-red-900 cursor-pointer">Tolak Pembayaran</summary>
                                        <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="mt-3 space-y-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="decision" value="ditolak">
                                            <label for="reason-{{ $payment->id }}" class="block text-xs font-medium text-red-900">Alasan penolakan (wajib)</label>
                                            <textarea id="reason-{{ $payment->id }}" name="rejection_reason" rows="2" required placeholder="Contoh: Nominal transfer tidak sesuai atau gambar buram"
                                                class="block w-full rounded-md border border-red-300 bg-white p-2 text-sm"></textarea>
                                            <button type="submit" data-loading-text="Menolak..."
                                                class="min-h-11 px-4 rounded-md bg-red-800 text-white text-sm font-medium hover:bg-red-900 cursor-pointer">
                                                Konfirmasi Tolak
                                            </button>
                                        </form>
                                    </details>
                                </div>
                            @elseif($payment->status === \App\Models\Payment::STATUS_REJECTED)
                                <p class="mt-3 text-xs text-red-800">Alasan ditolak: {{ $payment->rejection_reason }}</p>
                            @elseif($payment->verified_at)
                                <p class="mt-3 text-xs text-muted">
                                    Diverifikasi oleh {{ $payment->verifier?->name ?? 'Admin' }} pada {{ $payment->verified_at->format('d/m/Y H:i') }} WIB.
                                </p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-muted">Belum ada bukti pembayaran yang dikirim pelanggan.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="space-y-6">
            <div class="bg-white border border-line rounded-lg p-6">
                <h2 class="text-lg font-bold text-ink">Ringkasan Tagihan</h2>
                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Total</dt>
                        <dd class="font-medium tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">DP ({{ \App\Models\Booking::DP_PERCENT }}%)</dt>
                        <dd class="tabular-nums">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Terverifikasi</dt>
                        <dd class="text-emerald-900 font-medium tabular-nums">Rp {{ number_format($booking->verifiedPaidAmount(), 0, ',', '.') }}</dd>
                    </div>
                    <div class="pt-2.5 border-t border-line flex justify-between gap-2">
                        <dt class="font-medium text-ink">Sisa</dt>
                        <dd class="font-semibold text-accent tabular-nums">Rp {{ number_format($booking->remainingAmount(), 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white border border-line border-t-2 border-t-accent rounded-lg p-6">
                <h2 class="text-lg font-bold text-ink">Ubah Status Pesanan</h2>
                @if(empty($nextStatuses))
                    <p class="mt-3 text-sm text-muted">Status sudah final dan tidak dapat diubah lagi.</p>
                @else
                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="mt-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="status" class="block text-sm font-medium text-ink">Status Berikutnya</label>
                            <select id="status" name="status" required class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
                                @foreach($nextStatuses as $statusKey)
                                    <option value="{{ $statusKey }}">{{ \App\Models\Booking::STATUS_LABELS[$statusKey] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" data-loading-text="Menyimpan..."
                            class="w-full min-h-11 rounded-md bg-accent text-white text-sm font-medium hover:bg-accent-hover cursor-pointer">
                            Perbarui Status
                        </button>
                    </form>
                @endif
            </div>
        </aside>
    </div>
@endsection

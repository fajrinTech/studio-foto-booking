@extends('layouts.app')

@section('title', 'Kelola '.$booking->booking_code.' | Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 pb-6 border-b-2 border-ink mb-6">
        <div>
            <a href="{{ route('admin.bookings.index') }}" class="font-mono text-xs font-bold text-cobalt underline">Kembali ke daftar pemesanan</a>
            <h1 class="mt-1.5 text-3xl sm:text-4xl font-extrabold text-ink font-mono">{{ $booking->booking_code }}</h1>
            <p class="mt-1 text-sm text-muted">Pelanggan: <span class="font-semibold text-ink">{{ $booking->user->name }}</span> ({{ $booking->user->phone ?: $booking->user->email }})</p>
        </div>
        <span class="self-start zine-badge {{ $booking->statusBadgeClass() }} text-xs px-3 py-1.5 poster-shadow-sm">
            {{ $booking->statusLabel() }}
        </span>
    </div>

    @if($errors->any())
        <div role="alert" class="mb-6 rounded-xl border-2 border-ink bg-red-200 px-5 py-3.5 text-sm font-semibold text-red-950 poster-shadow-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        <div class="lg:col-span-8 space-y-6">
            <section class="bg-white border-2 border-ink rounded-xl p-6 poster-shadow">
                <h2 class="text-xl font-extrabold text-ink pb-3 border-b-2 border-ink">Detail Pemotretan</h2>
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
                            <dt class="font-mono text-xs text-muted uppercase">Catatan Pelanggan</dt>
                            <dd class="mt-0.5 text-ink">{{ $booking->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <section class="bg-white border-2 border-ink rounded-xl overflow-hidden poster-shadow">
                <div class="px-5 py-3.5 bg-ink text-cream border-b-2 border-ink flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-cream">Verifikasi Pembayaran</h2>
                    <span class="font-mono text-xs text-amber-pop">{{ $booking->payments->count() }} BUKTI</span>
                </div>
                <div class="p-5 space-y-4">
                    @forelse($booking->payments as $payment)
                        <div class="border-2 border-ink rounded-xl p-4 bg-cream/50">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="font-display text-base font-extrabold text-ink tabular-nums">
                                        {{ $payment->typeLabel() }}: <span class="font-mono">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                                    </p>
                                    <p class="font-mono text-xs text-muted">Diunggah {{ $payment->created_at->format('d/m/Y H:i') }} WIB</p>
                                </div>
                                <span class="zine-badge {{ $payment->statusBadgeClass() }}">{{ $payment->statusLabel() }}</span>
                            </div>

                            <div class="mt-3 text-sm">
                                @if(\Illuminate\Support\Facades\Storage::disk('public')->exists($payment->proof_path))
                                    <a href="{{ asset('storage/'.$payment->proof_path) }}" target="_blank" rel="noopener noreferrer" class="text-cobalt font-bold underline">
                                        Buka bukti transfer
                                    </a>
                                @else
                                    <span class="font-mono text-xs text-muted">Contoh data (tidak ada berkas di storage).</span>
                                @endif
                            </div>

                            @if($payment->status === \App\Models\Payment::STATUS_PENDING)
                                <div class="mt-4 pt-3 border-t-2 border-dashed border-line-soft flex flex-col gap-3">
                                    <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="decision" value="diterima">
                                        <button type="submit" data-loading-text="Memverifikasi..."
                                            class="min-h-11 px-5 rounded-full border-2 border-ink bg-emerald-300 text-ink text-sm font-bold poster-shadow-sm poster-btn cursor-pointer">
                                            Terima Pembayaran
                                        </button>
                                    </form>

                                    <details class="border-2 border-ink rounded-lg p-3 bg-white">
                                        <summary class="text-sm font-bold text-red-900 cursor-pointer">Tolak Pembayaran</summary>
                                        <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="mt-3 space-y-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="decision" value="ditolak">
                                            <label for="reason-{{ $payment->id }}" class="block text-xs font-bold text-ink">Alasan penolakan (wajib)</label>
                                            <textarea id="reason-{{ $payment->id }}" name="rejection_reason" rows="2" required placeholder="Contoh: Nominal transfer tidak sesuai atau gambar buram"
                                                class="w-full rounded-md border-2 border-ink bg-white p-2 text-sm"></textarea>
                                            <button type="submit" data-loading-text="Menolak..."
                                                class="min-h-11 px-5 rounded-md border-2 border-ink bg-red-200 text-red-950 text-sm font-bold hover:bg-red-300 cursor-pointer">
                                                Konfirmasi Tolak
                                            </button>
                                        </form>
                                    </details>
                                </div>
                            @elseif($payment->status === \App\Models\Payment::STATUS_REJECTED)
                                <p class="mt-3 text-xs font-semibold text-red-900">Alasan ditolak: {{ $payment->rejection_reason }}</p>
                            @elseif($payment->verified_at)
                                <p class="mt-3 text-xs text-muted">
                                    Diverifikasi oleh {{ $payment->verifier?->name ?? 'Admin' }} pada {{ $payment->verified_at->format('d/m/Y H:i') }} WIB.
                                </p>
                            @endif
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-muted">Belum ada bukti pembayaran yang dikirim pelanggan.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="receipt-jagged bg-white border-2 border-b-0 border-ink rounded-t-xl p-6 poster-shadow mb-3">
                <p class="font-mono text-[11px] font-bold text-muted uppercase">Kasir Studio</p>
                <h2 class="text-xl font-extrabold text-ink pb-3 border-b-2 border-ink">RINGKASAN TAGIHAN</h2>
                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Total</dt>
                        <dd class="font-mono font-bold tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">DP ({{ \App\Models\Booking::DP_PERCENT }}%)</dt>
                        <dd class="font-mono tabular-nums">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Terverifikasi</dt>
                        <dd class="font-mono font-bold text-emerald-900 tabular-nums">Rp {{ number_format($booking->verifiedPaidAmount(), 0, ',', '.') }}</dd>
                    </div>
                    <div class="mt-3 rounded-lg border-2 border-ink bg-amber-pop px-3.5 py-2.5 flex justify-between items-center gap-2">
                        <dt class="font-display text-sm font-extrabold text-ink">Sisa</dt>
                        <dd class="font-mono text-base font-bold text-ink tabular-nums">Rp {{ number_format($booking->remainingAmount(), 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white border-2 border-ink rounded-xl p-6 poster-shadow">
                <h2 class="text-lg font-extrabold text-ink">Ubah Status Pesanan</h2>
                @if(empty($nextStatuses))
                    <p class="mt-3 text-sm text-muted">Status sudah final dan tidak dapat diubah lagi.</p>
                @else
                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="mt-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="status" class="block text-sm font-bold text-ink mb-1">Status Berikutnya</label>
                            <select id="status" name="status" required class="zine-input">
                                @foreach($nextStatuses as $statusKey)
                                    <option value="{{ $statusKey }}">{{ \App\Models\Booking::STATUS_LABELS[$statusKey] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" data-loading-text="Menyimpan..."
                            class="w-full min-h-11 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow-sm poster-btn cursor-pointer">
                            Perbarui Status
                        </button>
                    </form>
                @endif
            </div>
        </aside>
    </div>
@endsection

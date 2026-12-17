@extends('layouts.app')

@section('title', 'Buat Booking | Studio Foto Booking')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-ink">Buat Pemesanan Baru</h1>
        <p class="mt-2 text-sm sm:text-base text-muted max-w-2xl">
            Pilih paket dan jadwal sesi. Sistem menghitung otomatis DP {{ \App\Models\Booking::DP_PERCENT }}% dan memastikan fotografer tidak bentrok.
        </p>
    </div>

    <div class="sprocket-divider mb-8" aria-hidden="true"></div>

    @if($packages->isEmpty() || $photographers->isEmpty())
        <div class="bg-white border-2 border-ink rounded-2xl p-10 text-center poster-shadow">
            <p class="font-display text-lg font-bold text-ink">Pemesanan belum tersedia.</p>
            <p class="mt-1 text-sm text-muted">Paket aktif atau fotografer aktif belum disiapkan oleh admin.</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            <form method="POST" action="{{ route('bookings.store') }}" class="lg:col-span-8 bg-white border-2 border-ink rounded-xl p-5 sm:p-7 poster-shadow-lg space-y-7">
                @csrf

                <fieldset>
                    <div class="flex items-center justify-between gap-2 mb-3.5">
                        <legend class="inline-flex items-center gap-2 font-display text-lg font-extrabold text-ink">
                            <span class="inline-flex h-6 px-2 items-center justify-center rounded-sm bg-ink text-cream font-mono text-xs">01</span>
                            Pilih Paket Jasa
                        </legend>
                        <span class="font-mono text-[11px] font-bold text-muted">WAJIB DIPILIH</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        @foreach($packages as $package)
                            @php $checked = (int) $selectedPackageId === $package->id; @endphp
                            <label class="pkg-card relative block cursor-pointer rounded-xl border-2 border-ink p-4 transition-all {{ $checked ? 'bg-cream poster-shadow' : 'bg-white hover:bg-cream/60' }}">
                                <input
                                    type="radio"
                                    name="package_id"
                                    value="{{ $package->id }}"
                                    data-price="{{ $package->price }}"
                                    data-duration="{{ $package->duration_hours }}"
                                    data-name="{{ $package->name }}"
                                    class="pkg-radio sr-only peer"
                                    required
                                    @checked($checked)
                                >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="zine-badge bg-amber-pop text-ink border-ink">{{ $package->duration_hours }} Jam</span>
                                    <span class="pkg-check inline-flex h-6 w-6 items-center justify-center rounded-full border-2 border-ink {{ $checked ? 'bg-flash text-ink' : 'bg-white text-transparent' }}" aria-hidden="true">
                                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                                            <path d="M2.5 6.2L5 8.7L9.5 3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="square"/>
                                        </svg>
                                    </span>
                                </div>
                                <p class="mt-3 font-display text-lg font-extrabold text-ink">{{ $package->name }}</p>
                                <p class="mt-1 text-xs text-muted line-clamp-2 min-h-8">{{ $package->description ?: $package->category }}</p>
                                <div class="mt-3 pt-2.5 border-t border-dashed border-line-soft flex items-center justify-between gap-2">
                                    <span class="font-mono text-[10px] font-bold text-muted uppercase">Tarif Paket</span>
                                    <span class="font-mono text-sm font-bold text-ink tabular-nums">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('package_id')
                        <p class="mt-2 text-xs font-semibold text-red-700">{{ $message }}</p>
                    @enderror
                </fieldset>

                <fieldset>
                    <legend class="inline-flex items-center gap-2 font-display text-lg font-extrabold text-ink mb-3.5">
                        <span class="inline-flex h-6 px-2 items-center justify-center rounded-sm bg-ink text-cream font-mono text-xs">02</span>
                        Pilih Fotografer
                    </legend>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        @foreach($photographers as $idx => $photographer)
                            @php
                                $pInitials = collect(explode(' ', trim($photographer->user->name)))->filter()->take(2)->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))->implode('');
                                $pChecked = (int) old('photographer_id') === $photographer->id;
                            @endphp
                            <label class="photo-card relative flex items-center justify-between gap-3 rounded-xl border-2 border-ink p-3.5 cursor-pointer bg-white transition-all"
                                data-packages="{{ $photographer->packages->pluck('id')->implode(',') }}">
                                <input
                                    type="radio"
                                    name="photographer_id"
                                    value="{{ $photographer->id }}"
                                    data-name="{{ $photographer->user->name }}"
                                    class="photo-radio sr-only peer"
                                    required
                                    @checked($pChecked)
                                >
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 border-ink font-mono text-xs font-bold {{ $idx % 2 === 0 ? 'bg-cobalt text-white' : 'bg-amber-pop text-ink' }}" aria-hidden="true">
                                        {{ $pInitials }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-ink truncate">{{ $photographer->user->name }}</p>
                                        <p class="text-xs text-muted truncate">{{ $photographer->specialty ?: 'Fotografer studio' }}</p>
                                    </div>
                                </div>
                                <span class="photo-status zine-badge shrink-0 border-ink bg-white text-ink">PILIH</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-2 text-xs text-muted">Fotografer otomatis disesuaikan dengan paket yang dipilih.</p>
                    @error('photographer_id')
                        <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="shoot_date" class="inline-flex items-center gap-2 text-sm font-bold text-ink mb-2">
                            <span class="inline-flex h-5 px-1.5 items-center justify-center rounded-sm bg-ink text-cream font-mono text-[11px]">03</span>
                            Tanggal Pemotretan
                        </label>
                        <input id="shoot_date" type="date" name="shoot_date" min="{{ now()->toDateString() }}" value="{{ old('shoot_date') }}" required class="zine-input tabular-nums">
                        @error('shoot_date')
                            <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="start_time" class="inline-flex items-center gap-2 text-sm font-bold text-ink mb-2">
                            <span class="inline-flex h-5 px-1.5 items-center justify-center rounded-sm bg-ink text-cream font-mono text-[11px]">04</span>
                            Jam Mulai (WIB)
                        </label>
                        <input id="start_time" type="time" name="start_time" min="06:00" max="21:00" value="{{ old('start_time', '09:00') }}" required class="zine-input tabular-nums">
                        <p class="mt-1 text-xs text-muted">Operasional 06:00 - 22:00 WIB.</p>
                        @error('start_time')
                            <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="location" class="inline-flex items-center gap-2 text-sm font-bold text-ink mb-2">
                        <span class="inline-flex h-5 px-1.5 items-center justify-center rounded-sm bg-ink text-cream font-mono text-[11px]">05</span>
                        Lokasi Pemotretan
                    </label>
                    <input id="location" type="text" name="location" value="{{ old('location') }}" required placeholder="Contoh: Studio Utama Ruang A atau alamat outdoor" class="zine-input">
                    @error('location')
                        <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="inline-flex items-center gap-2 text-sm font-bold text-ink mb-2">
                        <span class="inline-flex h-5 px-1.5 items-center justify-center rounded-sm bg-ink text-cream font-mono text-[11px]">06</span>
                        Catatan Tambahan (Opsional)
                    </label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Jumlah orang, konsep warna, atau kebutuhan properti khusus"
                        class="w-full border-2 border-ink rounded-lg bg-white p-3 text-sm text-ink placeholder:text-[#6B655B]">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-5 border-t-2 border-dashed border-line-soft flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <a href="{{ route('bookings.index') }}" class="inline-flex items-center justify-center min-h-11 px-5 rounded-full border-2 border-ink bg-white text-ink text-sm font-bold hover:bg-cream">
                        Kembali
                    </a>
                    <button type="submit" data-loading-text="Memeriksa jadwal..."
                        class="inline-flex items-center justify-center min-h-12 px-7 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow poster-btn cursor-pointer">
                        Kirim Pemesanan
                    </button>
                </div>
            </form>

            <aside aria-label="Ringkasan biaya" class="lg:col-span-4 lg:sticky lg:top-24 pb-4">
                <div class="receipt-jagged bg-white border-2 border-b-0 border-ink rounded-t-xl p-6 poster-shadow-lg">
                    <div class="flex items-start justify-between gap-2 pb-4 border-b-2 border-ink">
                        <div>
                            <p class="font-mono text-[11px] font-bold text-muted uppercase">Ringkasan Biaya</p>
                            <h2 class="text-xl font-extrabold text-ink">SLIP EST. 001</h2>
                        </div>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-ink text-amber-pop font-mono text-xs font-bold" aria-hidden="true">RP</span>
                    </div>

                    <dl class="mt-4 space-y-2.5 text-sm pb-4 border-b-2 border-dashed border-line-soft">
                        <div class="flex justify-between gap-3">
                            <dt class="font-mono text-xs text-muted uppercase">Paket</dt>
                            <dd id="summary-package" class="font-bold text-ink text-right">Belum dipilih</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="font-mono text-xs text-muted uppercase">Fotografer</dt>
                            <dd id="summary-photographer" class="font-bold text-ink text-right">Belum dipilih</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="font-mono text-xs text-muted uppercase">Perkiraan Sesi</dt>
                            <dd id="summary-time" class="font-mono text-xs font-bold text-ink tabular-nums">-</dd>
                        </div>
                    </dl>

                    <div class="mt-4 space-y-3">
                        <div class="flex justify-between items-baseline gap-2">
                            <span class="text-sm text-muted font-medium">Total Biaya</span>
                            <span id="summary-total" class="font-mono text-base font-bold text-ink tabular-nums">Rp 0</span>
                        </div>

                        <div class="rounded-lg border-2 border-ink bg-amber-pop px-3.5 py-3 flex items-center justify-between gap-2">
                            <div>
                                <p class="font-display text-sm font-extrabold text-ink">DP ({{ \App\Models\Booking::DP_PERCENT }}%)</p>
                                <p class="font-mono text-[10px] font-bold text-ink uppercase">Wajib dibayar awal</p>
                            </div>
                            <span id="summary-dp" class="font-mono text-base font-bold text-ink tabular-nums">Rp 0</span>
                        </div>

                        <div class="flex justify-between items-baseline gap-2 pt-1">
                            <span class="text-sm text-muted font-medium">Sisa Pelunasan</span>
                            <span id="summary-remaining" class="font-mono text-sm font-bold text-ink tabular-nums">Rp 0</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t-2 border-dashed border-line-soft">
                        <div class="barcode-strip opacity-85" aria-hidden="true"></div>
                        <p class="mt-2 text-center font-mono text-[10px] text-muted">STUDIO FOTO BOOKING // 2026</p>
                    </div>
                </div>
            </aside>
        </div>
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const pkgRadios = Array.from(document.querySelectorAll('.pkg-radio'));
    const photoCards = Array.from(document.querySelectorAll('.photo-card'));
    const startInput = document.getElementById('start_time');
    if (!pkgRadios.length || !startInput) return;

    const dpPercent = {{ \App\Models\Booking::DP_PERCENT }};
    const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

    const refresh = () => {
        const selectedPkg = pkgRadios.find((r) => r.checked) || null;
        const pkgId = selectedPkg ? selectedPkg.value : '';
        const price = Number(selectedPkg?.dataset.price || 0);
        const duration = Number(selectedPkg?.dataset.duration || 0);

        pkgRadios.forEach((radio) => {
            const card = radio.closest('.pkg-card');
            const badge = card.querySelector('.pkg-check');
            card.classList.toggle('bg-cream', radio.checked);
            card.classList.toggle('poster-shadow', radio.checked);
            card.classList.toggle('bg-white', !radio.checked);
            badge.classList.toggle('bg-flash', radio.checked);
            badge.classList.toggle('text-ink', radio.checked);
            badge.classList.toggle('bg-white', !radio.checked);
            badge.classList.toggle('text-transparent', !radio.checked);
        });

        let selectedPhotoName = 'Belum dipilih';
        photoCards.forEach((card) => {
            const radio = card.querySelector('.photo-radio');
            const pill = card.querySelector('.photo-status');
            const supported = (card.dataset.packages || '').split(',').filter(Boolean);
            const allowed = !pkgId || supported.includes(pkgId);

            radio.disabled = !allowed;
            if (!allowed && radio.checked) {
                radio.checked = false;
            }

            card.classList.toggle('opacity-50', !allowed);
            card.classList.toggle('cursor-not-allowed', !allowed);
            card.classList.toggle('cursor-pointer', allowed);
            card.classList.toggle('bg-stone-100', !allowed);
            card.classList.toggle('bg-cream', allowed && radio.checked);
            card.classList.toggle('poster-shadow', allowed && radio.checked);
            card.classList.toggle('bg-white', allowed && !radio.checked);

            if (!allowed) {
                pill.textContent = 'NON-PAKET';
                pill.className = 'photo-status zine-badge shrink-0 border-stone-400 bg-stone-200 text-muted';
            } else if (radio.checked) {
                pill.textContent = 'AKTIF';
                pill.className = 'photo-status zine-badge shrink-0 border-ink bg-cobalt text-white';
                selectedPhotoName = radio.dataset.name || 'Terpilih';
            } else {
                pill.textContent = 'PILIH';
                pill.className = 'photo-status zine-badge shrink-0 border-ink bg-white text-ink';
            }
        });

        const dp = Math.round(price * dpPercent / 100);
        document.getElementById('summary-package').textContent = selectedPkg?.dataset.name || 'Belum dipilih';
        document.getElementById('summary-photographer').textContent = selectedPhotoName;
        document.getElementById('summary-total').textContent = rupiah(price);
        document.getElementById('summary-dp').textContent = rupiah(dp);
        document.getElementById('summary-remaining').textContent = rupiah(Math.max(0, price - dp));

        if (duration > 0 && startInput.value) {
            const [h, m] = startInput.value.split(':').map(Number);
            const endStr = String(h + duration).padStart(2, '0') + ':' + String(m).padStart(2, '0');
            document.getElementById('summary-time').textContent = startInput.value + ' - ' + endStr + ' WIB';
        } else {
            document.getElementById('summary-time').textContent = '-';
        }
    };

    pkgRadios.forEach((r) => r.addEventListener('change', refresh));
    photoCards.forEach((c) => c.querySelector('.photo-radio').addEventListener('change', refresh));
    startInput.addEventListener('change', refresh);
    refresh();
});
</script>
@endpush

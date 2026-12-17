@extends('layouts.app')

@section('title', 'Buat Booking | Studio Foto Booking')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-ink">Buat Pemesanan Baru</h1>
        <p class="mt-1 text-sm text-muted">Total biaya, DP {{ \App\Models\Booking::DP_PERCENT }}%, dan jam selesai dihitung otomatis oleh sistem.</p>
    </div>

    @if($packages->isEmpty() || $photographers->isEmpty())
        <div class="bg-white border border-line rounded-lg p-8 text-center text-sm text-muted">
            Pemesanan belum dapat dilakukan karena paket aktif atau fotografer aktif belum tersedia.
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <form method="POST" action="{{ route('bookings.store') }}" class="lg:col-span-2 bg-white border border-line border-t-2 border-t-accent rounded-lg p-6 space-y-4">
                @csrf

                <div>
                    <label for="package_id" class="block text-sm font-medium text-ink">Paket Jasa</label>
                    <select id="package_id" name="package_id" required
                        class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
                        <option value="">Pilih paket</option>
                        @foreach($packages as $package)
                            <option
                                value="{{ $package->id }}"
                                data-price="{{ $package->price }}"
                                data-duration="{{ $package->duration_hours }}"
                                data-name="{{ $package->name }}"
                                @selected((int) $selectedPackageId === $package->id)
                            >
                                {{ $package->name }} ({{ $package->category }}, {{ $package->duration_hours }} jam, Rp {{ number_format($package->price, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('package_id')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="photographer_id" class="block text-sm font-medium text-ink">Fotografer</label>
                    <select id="photographer_id" name="photographer_id" required
                        class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
                        <option value="">Pilih fotografer</option>
                        @foreach($photographers as $photographer)
                            <option
                                value="{{ $photographer->id }}"
                                data-packages="{{ $photographer->packages->pluck('id')->implode(',') }}"
                                @selected((int) old('photographer_id') === $photographer->id)
                            >
                                {{ $photographer->user->name }}@if($photographer->specialty) ({{ $photographer->specialty }})@endif
                            </option>
                        @endforeach
                    </select>
                    <p id="photographer-hint" class="mt-1 text-xs text-muted">Hanya fotografer yang melayani paket terpilih yang dapat dipilih.</p>
                    @error('photographer_id')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="shoot_date" class="block text-sm font-medium text-ink">Tanggal Pemotretan</label>
                        <input id="shoot_date" type="date" name="shoot_date" min="{{ now()->toDateString() }}" value="{{ old('shoot_date') }}" required
                            class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white tabular-nums">
                        @error('shoot_date')
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="start_time" class="block text-sm font-medium text-ink">Jam Mulai (WIB)</label>
                        <input id="start_time" type="time" name="start_time" min="06:00" max="21:00" value="{{ old('start_time', '09:00') }}" required
                            class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white tabular-nums">
                        <p class="mt-1 text-xs text-muted">Operasional 06:00 - 22:00 WIB.</p>
                        @error('start_time')
                            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-ink">Lokasi Pemotretan</label>
                    <input id="location" type="text" name="location" value="{{ old('location') }}" required placeholder="Contoh: Studio Utama Ruang A atau alamat outdoor"
                        class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
                    @error('location')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-ink">Catatan Tambahan (Opsional)</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Jumlah orang, konsep warna, atau kebutuhan khusus"
                        class="mt-1 block w-full rounded-md border border-line p-3 text-sm bg-white">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-line flex flex-wrap gap-3">
                    <button type="submit" data-loading-text="Memeriksa jadwal..."
                        class="min-h-11 px-5 rounded-md bg-accent text-white text-sm font-medium hover:bg-accent-hover cursor-pointer">
                        Kirim Pemesanan
                    </button>
                    <a href="{{ route('bookings.index') }}" class="inline-flex items-center min-h-11 px-5 rounded-md border border-line text-sm text-ink hover:bg-stone-100">
                        Batal
                    </a>
                </div>
            </form>

            <aside aria-label="Ringkasan biaya" class="bg-white border border-line rounded-lg p-6">
                <h2 class="text-lg font-bold text-ink">Ringkasan Biaya</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Paket</dt>
                        <dd id="summary-package" class="font-medium text-ink text-right">Belum dipilih</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Perkiraan Sesi</dt>
                        <dd id="summary-time" class="font-medium text-ink tabular-nums">-</dd>
                    </div>
                    <div class="pt-3 border-t border-line flex justify-between gap-2">
                        <dt class="text-muted">Total Biaya</dt>
                        <dd id="summary-total" class="font-semibold text-ink tabular-nums">Rp 0</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">DP ({{ \App\Models\Booking::DP_PERCENT }}%)</dt>
                        <dd id="summary-dp" class="font-semibold text-accent tabular-nums">Rp 0</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-muted">Sisa Pelunasan</dt>
                        <dd id="summary-remaining" class="font-medium text-ink tabular-nums">Rp 0</dd>
                    </div>
                </dl>
                <p class="mt-4 pt-3 border-t border-line text-xs text-muted">
                    Setelah pemesanan dibuat, unggah bukti transfer DP agar jadwal dikonfirmasi oleh admin.
                </p>
            </aside>
        </div>
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const pkgSelect = document.getElementById('package_id');
    const photoSelect = document.getElementById('photographer_id');
    const startInput = document.getElementById('start_time');
    if (!pkgSelect || !photoSelect || !startInput) return;

    const dpPercent = {{ \App\Models\Booking::DP_PERCENT }};
    const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

    const refresh = () => {
        const opt = pkgSelect.options[pkgSelect.selectedIndex];
        const pkgId = pkgSelect.value;
        const price = Number(opt?.dataset.price || 0);
        const duration = Number(opt?.dataset.duration || 0);

        document.getElementById('summary-package').textContent = opt?.dataset.name || 'Belum dipilih';
        const dp = Math.round(price * dpPercent / 100);
        document.getElementById('summary-total').textContent = rupiah(price);
        document.getElementById('summary-dp').textContent = rupiah(dp);
        document.getElementById('summary-remaining').textContent = rupiah(Math.max(0, price - dp));

        if (duration > 0 && startInput.value) {
            const [h, m] = startInput.value.split(':').map(Number);
            const endH = h + duration;
            const endStr = String(endH).padStart(2, '0') + ':' + String(m).padStart(2, '0');
            document.getElementById('summary-time').textContent = startInput.value + ' - ' + endStr + ' WIB';
        } else {
            document.getElementById('summary-time').textContent = '-';
        }

        Array.from(photoSelect.options).forEach((pOpt) => {
            if (!pOpt.value) return;
            const supported = (pOpt.dataset.packages || '').split(',').filter(Boolean);
            const allowed = !pkgId || supported.includes(pkgId);
            pOpt.hidden = !allowed;
            pOpt.disabled = !allowed;
            if (!allowed && pOpt.selected) {
                photoSelect.value = '';
            }
        });
    };

    pkgSelect.addEventListener('change', refresh);
    startInput.addEventListener('change', refresh);
    refresh();
});
</script>
@endpush

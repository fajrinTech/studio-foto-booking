@extends('layouts.app')

@section('title', 'Beranda | Studio Foto Booking')

@section('content')
    <section class="bg-white border border-line border-t-2 border-t-accent rounded-lg p-6 sm:p-10 mb-10">
        <h1 class="text-3xl sm:text-4xl font-bold text-ink leading-tight max-w-2xl">
            Pemesanan jadwal pemotretan studio dan outdoor.
        </h1>
        <p class="mt-4 text-base text-muted max-w-2xl">
            Pilih paket jasa, tentukan fotografer dan waktu sesi, unggah bukti DP 30%, lalu pantau status pemesanan hingga hasil foto diterima.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center min-h-11 px-5 rounded-md bg-accent text-white text-sm font-medium hover:bg-accent-hover">
                    Buka Dashboard
                </a>
                @if(auth()->user()->isCustomer() && Route::has('bookings.create'))
                    <a href="{{ route('bookings.create') }}" class="inline-flex items-center justify-center min-h-11 px-5 rounded-md border border-line bg-white text-ink text-sm font-medium hover:bg-stone-100">
                        Pesan Jadwal Baru
                    </a>
                @endif
            @else
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-11 px-5 rounded-md bg-accent text-white text-sm font-medium hover:bg-accent-hover">
                    Daftar Akun Pelanggan
                </a>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-11 px-5 rounded-md border border-line bg-white text-ink text-sm font-medium hover:bg-stone-100">
                    Masuk ke Akun
                </a>
            @endauth
        </div>
    </section>

    <section aria-labelledby="daftar-paket-heading">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-5">
            <div>
                <h2 id="daftar-paket-heading" class="text-2xl font-bold text-ink">Paket Tersedia</h2>
                <p class="text-sm text-muted">Menampilkan sebagian paket aktif dari database. Katalog lengkap, filter, dan galeri portofolio masuk modul KF-04.</p>
            </div>
        </div>

        @if($packages->isEmpty())
            <div class="bg-white border border-line rounded-lg p-8 text-center text-sm text-muted">
                Belum ada paket jasa yang aktif saat ini.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @foreach($packages as $package)
                    <article class="bg-white border border-line rounded-lg overflow-hidden flex flex-col">
                        @if($package->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($package->photo))
                            <img src="{{ asset('storage/'.$package->photo) }}" alt="{{ $package->name }}" class="w-full h-44 object-cover border-b border-line">
                        @else
                            <div class="w-full h-32 bg-stone-100 border-b border-line flex items-center justify-center text-xs text-muted">
                                Foto belum diunggah
                            </div>
                        @endif
                        <div class="p-5 flex-1 flex flex-col">
                            <p class="text-xs font-medium text-accent">{{ $package->category }}</p>
                            <h3 class="mt-1 text-lg font-bold text-ink">{{ $package->name }}</h3>
                            @if($package->description)
                                <p class="mt-2 text-sm text-muted flex-1">{{ $package->description }}</p>
                            @else
                                <div class="flex-1"></div>
                            @endif
                            <div class="mt-4 pt-4 border-t border-line flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-base font-semibold text-ink tabular-nums">Rp {{ number_format($package->price, 0, ',', '.') }}</p>
                                    <p class="text-xs text-muted tabular-nums">Durasi {{ $package->duration_hours }} jam</p>
                                </div>
                                @if(Route::has('bookings.create') && (! auth()->check() || auth()->user()->isCustomer()))
                                    <a href="{{ route('bookings.create', ['package' => $package->id]) }}" class="inline-flex items-center justify-center min-h-11 px-4 rounded-md border border-accent text-accent text-sm font-medium hover:bg-accent hover:text-white">
                                        Pesan Paket
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection

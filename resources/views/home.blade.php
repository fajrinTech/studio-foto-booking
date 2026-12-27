@extends('layouts.app')

@section('title', 'Beranda | Studio Foto Booking')
@section('full_bleed', 'true')

@section('content')
    <section class="overflow-x-clip bg-cream">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-10 pb-14 sm:pt-14 sm:pb-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
                <div class="lg:col-span-6 hero-reveal">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-ink leading-[1.03]">
                        Pesan jadwal foto, langsung masuk studio.
                    </h1>
                    <p class="mt-5 text-base sm:text-lg text-muted max-w-lg leading-relaxed">
                        Pilih paket foto, tentukan fotografer, unggah bukti DP 30%, dan pantau status pemesanan hingga hasil siap diterima.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3.5">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center min-h-12 px-6 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow poster-btn">
                                Buka Dashboard
                            </a>
                            @if(auth()->user()->isCustomer())
                                <a href="{{ route('bookings.create') }}" class="inline-flex items-center justify-center min-h-12 px-6 rounded-full border-2 border-ink bg-white text-ink text-sm font-bold poster-shadow-sm poster-btn">
                                    Pesan Jadwal Baru
                                </a>
                            @endif
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-12 px-6 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow poster-btn">
                                Daftar Akun Pelanggan
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-12 px-6 rounded-full border-2 border-ink bg-white text-ink text-sm font-bold poster-shadow-sm poster-btn">
                                Masuk ke Akun
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="lg:col-span-6 hero-reveal" style="animation-delay: 80ms">
                    <div class="relative mx-auto max-w-md sm:max-w-lg h-[310px] sm:h-[400px]">
                        <figure class="polaroid-card absolute left-0 top-1 w-[56%] bg-white border-2 border-ink p-2.5 sm:p-3 poster-shadow z-10 -rotate-2">
                            <div class="relative border border-ink overflow-hidden bg-cream">
                                <img src="{{ asset('images/samples/hero-portrait.jpg') }}" alt="Contoh sesi potret studio dengan kamera analog" class="w-full h-44 sm:h-56 object-cover object-top">
                                <span class="pointer-events-none absolute top-2 left-2 w-3.5 h-3.5 border-t-2 border-l-2 border-ink" aria-hidden="true"></span>
                            </div>
                            <figcaption class="mt-2 font-mono text-[11px] font-bold text-ink flex justify-between">
                                <span>01A</span>
                                <span class="text-muted">POTRET</span>
                            </figcaption>
                        </figure>

                        <figure class="polaroid-card absolute right-0 top-8 w-[54%] bg-cobalt border-2 border-ink p-2.5 sm:p-3 poster-shadow z-20 rotate-3">
                            <div class="relative border border-ink overflow-hidden bg-ink">
                                <img src="{{ asset('images/samples/wisuda.jpg') }}" alt="Contoh sesi wisuda studio berlatar biru kobalt" class="w-full h-40 sm:h-52 object-cover object-top">
                                <span class="pointer-events-none absolute top-2 left-2 w-3.5 h-3.5 border-t-2 border-l-2 border-cream" aria-hidden="true"></span>
                                <span class="pointer-events-none absolute bottom-2 right-2 w-3.5 h-3.5 border-b-2 border-r-2 border-cream" aria-hidden="true"></span>
                            </div>
                            <figcaption class="mt-2 font-mono text-[11px] font-bold text-white flex justify-between">
                                <span>02A</span>
                                <span>WISUDA STUDIO</span>
                            </figcaption>
                        </figure>

                        <figure class="polaroid-card absolute left-[18%] bottom-0 w-[48%] bg-amber-pop border-2 border-ink p-2 sm:p-2.5 poster-shadow-lg z-30 -rotate-1">
                            <div class="border border-ink overflow-hidden bg-cream">
                                <img src="{{ asset('images/samples/produk.jpg') }}" alt="Contoh foto katalog produk dengan pencahayaan studio" class="w-full h-28 sm:h-36 object-cover">
                            </div>
                            <figcaption class="mt-1.5 font-mono text-[10px] sm:text-[11px] font-bold text-ink flex justify-between">
                                <span>03A</span>
                                <span>KATALOG PRODUK</span>
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="alur-heading" class="bg-ink text-cream border-y-2 border-ink py-3">
        <div class="sprocket-light" aria-hidden="true"></div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-7">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <h2 id="alur-heading" class="font-mono text-xs sm:text-sm font-bold text-amber-pop tracking-wider uppercase">
                    Alur Pemesanan
                </h2>
                <span class="inline-flex items-center px-3 py-1 rounded-md border-2 border-amber-pop bg-amber-pop text-ink font-mono text-xs font-bold tabular-nums">
                    06:00 - 22:00 WIB
                </span>
            </div>
            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                @foreach(\App\Models\Booking::FLOW_STEPS as $idx => $stepKey)
                    @php $isLast = $loop->last; @endphp
                    <li class="rounded-md border-2 p-4 {{ $isLast ? 'border-amber-pop bg-stone-900' : 'border-stone-700 bg-stone-950/70' }}">
                        <span class="block font-mono text-xs font-bold {{ $isLast ? 'text-amber-pop' : 'text-flash-dark' }} tabular-nums">
                            0{{ $idx + 1 }}
                        </span>
                        <span class="mt-1.5 block text-sm font-bold {{ $isLast ? 'text-amber-pop' : 'text-cream' }}">
                            {{ \App\Models\Booking::STATUS_LABELS[$stepKey] }}
                        </span>
                    </li>
                @endforeach
            </ol>
        </div>
        <div class="sprocket-light" aria-hidden="true"></div>
    </section>

    <section aria-labelledby="paket-heading" class="bg-cream py-14 sm:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-8">
                <div>
                    <p class="font-mono text-xs font-bold text-muted">CONTACT SHEET // 2026</p>
                    <h2 id="paket-heading" class="mt-1 text-3xl sm:text-4xl font-extrabold text-ink">Paket Tersedia</h2>
                </div>
                <p class="text-sm text-muted max-w-md">
                    Menampilkan sebagian paket aktif dari database. Katalog lengkap, filter harga/kategori, dan galeri portofolio masuk modul KF-04.
                </p>
            </div>

            @if($packages->isEmpty())
                <div class="bg-white border-2 border-ink rounded-2xl p-10 text-center poster-shadow">
                    <p class="font-display text-lg font-bold text-ink">Belum ada paket jasa yang aktif.</p>
                    <p class="mt-1 text-sm text-muted">Admin dapat menambahkan paket baru dari halaman Kelola Paket Jasa.</p>
                </div>
            @else
                @php
                    $featured = $packages->first();
                    $stacked = $packages->slice(1, 2)->values();
                    $remaining = $packages->slice(3)->values();
                    $canBook = ! auth()->check() || auth()->user()->isCustomer();
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                    <article class="{{ $stacked->isEmpty() ? 'lg:col-span-12' : 'lg:col-span-7' }} bg-cobalt text-white border-2 border-ink rounded-2xl p-5 sm:p-6 poster-shadow-lg flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="zine-badge bg-amber-pop text-ink border-ink uppercase">{{ $featured->category }}</span>
                                <span class="font-mono text-xs font-bold text-cream">FRAME 01A</span>
                            </div>
                            <div class="relative rounded-xl border-2 border-ink overflow-hidden bg-ink">
                                @if($featured->photoUrl())
                                    <img src="{{ $featured->photoUrl() }}" alt="Contoh {{ $featured->name }}" class="w-full h-64 sm:h-80 object-cover">
                                @else
                                    <div class="w-full h-64 bg-stone-900 flex items-center justify-center font-mono text-xs text-muted-dark">Foto belum diunggah</div>
                                @endif
                                <span class="pointer-events-none absolute top-3 left-3 w-4 h-4 border-t-2 border-l-2 border-cream" aria-hidden="true"></span>
                                <span class="pointer-events-none absolute bottom-3 right-3 w-4 h-4 border-b-2 border-r-2 border-cream" aria-hidden="true"></span>
                            </div>
                            <h3 class="mt-5 text-2xl sm:text-3xl font-extrabold text-white">{{ $featured->name }}</h3>
                            <p class="mt-1.5 font-mono text-base font-bold text-cream tabular-nums">
                                Rp {{ number_format($featured->price, 0, ',', '.') }} / {{ $featured->duration_hours }} jam
                            </p>
                            @if($featured->description)
                                <p class="mt-3 text-sm text-cream leading-relaxed max-w-xl">{{ $featured->description }}</p>
                            @endif
                        </div>

                        @if($canBook)
                            <div class="mt-6 pt-4 border-t-2 border-ink/30">
                                <a href="{{ route('bookings.create', ['package' => $featured->id]) }}" class="inline-flex items-center justify-center min-h-11 px-6 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow-sm poster-btn">
                                    Pesan Paket
                                </a>
                            </div>
                        @endif
                    </article>

                    @if($stacked->isNotEmpty())
                        <div class="lg:col-span-5 flex flex-col gap-6">
                            @foreach($stacked as $i => $pkg)
                                <article class="flex-1 bg-white border-2 border-ink rounded-2xl p-5 poster-shadow flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="zine-badge bg-cream text-ink border-ink uppercase">{{ $pkg->category }}</span>
                                            <span class="font-mono text-xs font-bold text-muted">FRAME 0{{ $i + 2 }}A</span>
                                        </div>
                                        <div class="rounded-lg border-2 border-ink overflow-hidden bg-cream">
                                            @if($pkg->photoUrl())
                                                <img src="{{ $pkg->photoUrl() }}" alt="Contoh {{ $pkg->name }}" class="w-full h-44 object-cover object-top">
                                            @else
                                                <div class="w-full h-36 bg-stone-100 flex items-center justify-center font-mono text-xs text-muted">Foto belum diunggah</div>
                                            @endif
                                        </div>
                                        <h3 class="mt-4 text-xl font-extrabold text-ink">{{ $pkg->name }}</h3>
                                        <p class="mt-1 font-mono text-sm font-bold text-ink tabular-nums">
                                            Rp {{ number_format($pkg->price, 0, ',', '.') }} / {{ $pkg->duration_hours }} jam
                                        </p>
                                    </div>
                                    @if($canBook)
                                        <div class="mt-4">
                                            <a href="{{ route('bookings.create', ['package' => $pkg->id]) }}" class="w-full inline-flex items-center justify-center min-h-11 px-5 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow-sm poster-btn">
                                                Pesan Paket
                                            </a>
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>

                @foreach($remaining as $i => $pkg)
                    <article class="mt-6 bg-white border-2 border-ink rounded-2xl p-5 poster-shadow grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                        <div class="md:col-span-5 relative rounded-lg border-2 border-ink overflow-hidden bg-ink">
                            @if($pkg->photoUrl())
                                <img src="{{ $pkg->photoUrl() }}" alt="Contoh {{ $pkg->name }}" class="w-full h-52 object-cover">
                            @else
                                <div class="w-full h-44 bg-stone-100 flex items-center justify-center font-mono text-xs text-muted">Foto belum diunggah</div>
                            @endif
                            <span class="pointer-events-none absolute bottom-2.5 right-2.5 w-3.5 h-3.5 border-b-2 border-r-2 border-cream" aria-hidden="true"></span>
                        </div>
                        <div class="md:col-span-7 flex flex-col justify-between h-full">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="zine-badge bg-amber-pop text-ink border-ink uppercase">{{ $pkg->category }}</span>
                                    <span class="font-mono text-xs font-bold text-muted">FRAME 0{{ $i + 4 }}A</span>
                                </div>
                                <h3 class="text-2xl font-extrabold text-ink">{{ $pkg->name }}</h3>
                                <p class="mt-1 font-mono text-sm font-bold text-ink tabular-nums">
                                    Rp {{ number_format($pkg->price, 0, ',', '.') }} / {{ $pkg->duration_hours }} jam
                                </p>
                                @if($pkg->description)
                                    <p class="mt-2.5 text-sm text-muted max-w-xl">{{ $pkg->description }}</p>
                                @endif
                            </div>
                            @if($canBook)
                                <div class="mt-5">
                                    <a href="{{ route('bookings.create', ['package' => $pkg->id]) }}" class="inline-flex items-center justify-center min-h-11 px-6 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow-sm poster-btn">
                                        Pesan Paket
                                    </a>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            @endif
        </div>
    </section>

    <section class="bg-amber-pop border-t-2 border-ink py-10 sm:py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div>
                <p class="font-mono text-xs font-bold text-ink uppercase">Siap masuk studio</p>
                <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-ink">Kunci jadwal pemotretan sekarang.</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                @auth
                    <a href="{{ auth()->user()->isCustomer() ? route('bookings.create') : route('dashboard') }}" class="inline-flex items-center justify-center min-h-12 px-6 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow-sm poster-btn">
                        {{ auth()->user()->isCustomer() ? 'Buat Booking Baru' : 'Buka Dashboard' }}
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center min-h-12 px-6 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow-sm poster-btn">
                        Daftar Akun Pelanggan
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-12 px-6 rounded-full border-2 border-ink bg-white text-ink text-sm font-bold poster-shadow-sm poster-btn">
                        Masuk ke Akun
                    </a>
                @endauth
            </div>
        </div>
    </section>
@endsection

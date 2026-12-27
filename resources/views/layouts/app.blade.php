@php
    $isAdminArea = auth()->check() && auth()->user()->isAdmin() && request()->routeIs('admin.*');
    $fullBleed = trim($__env->yieldContent('full_bleed')) === 'true';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Studio Foto Booking')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-cream text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-amber-pop focus:text-ink focus:px-4 focus:py-2 focus:rounded-md focus:border-2 focus:border-ink focus:font-bold">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-40 border-b-2 border-ink {{ $isAdminArea ? 'bg-ink text-cream' : 'bg-cream text-ink' }}">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between min-h-18 gap-4">
                <a href="{{ $isAdminArea ? route('admin.dashboard') : route('home') }}" class="inline-flex items-center gap-2.5 whitespace-nowrap group">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-md border-2 {{ $isAdminArea ? 'border-amber-pop bg-flash text-ink' : 'border-ink bg-ink text-amber-pop' }}" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <rect x="2" y="2" width="12" height="12" stroke="currentColor" stroke-width="1.8"/>
                            <circle cx="8" cy="8" r="2.8" fill="currentColor"/>
                        </svg>
                    </span>
                    <span class="font-display text-lg font-extrabold tracking-tight {{ $isAdminArea ? 'text-amber-pop' : 'text-ink' }}">
                        Studio Foto Booking
                    </span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1.5 text-sm font-semibold">
                    @auth
                        @if(auth()->user()->isAdmin())
                            @php
                                $adminLinks = [
                                    ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard'],
                                    ['route' => 'admin.paket-jasa.index', 'match' => 'admin.paket-jasa.*', 'label' => 'Paket Jasa'],
                                    ['route' => 'admin.bookings.index', 'match' => 'admin.bookings.*', 'label' => 'Pemesanan'],
                                    ['route' => 'admin.payments.index', 'match' => 'admin.payments.*', 'label' => 'Pembayaran'],
                                    ['route' => 'admin.reports.index', 'match' => 'admin.reports.*', 'label' => 'Laporan'],
                                ];
                            @endphp
                            @foreach($adminLinks as $item)
                                @php $active = request()->routeIs($item['match']); @endphp
                                <a href="{{ route($item['route']) }}"
                                    class="px-3 py-2 border-b-2 transition-colors {{ $isAdminArea ? ($active ? 'border-flash text-flash-dark' : 'border-transparent text-cream hover:text-amber-pop') : ($active ? 'border-flash text-ink' : 'border-transparent text-muted hover:text-ink') }}">
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        @elseif(auth()->user()->isCustomer())
                            <a href="{{ route('dashboard') }}" class="px-3 py-2 border-b-2 {{ request()->routeIs('dashboard') ? 'border-flash text-ink' : 'border-transparent text-muted hover:text-ink' }}">Dashboard</a>
                            <a href="{{ route('bookings.index') }}" class="px-3 py-2 border-b-2 {{ request()->routeIs('bookings.index', 'bookings.show') ? 'border-flash text-ink' : 'border-transparent text-muted hover:text-ink' }}">Pemesanan</a>
                            <a href="{{ route('bookings.create') }}" class="ml-2 inline-flex items-center justify-center min-h-10 px-4 rounded-full border-2 border-ink bg-flash text-ink font-bold poster-shadow-sm poster-btn">
                                Buat Booking
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="px-3 py-2 border-b-2 {{ request()->routeIs('dashboard') ? 'border-flash text-ink' : 'border-transparent text-muted hover:text-ink' }}">Dashboard</a>
                        @endif

                        @php
                            $initials = collect(explode(' ', trim(auth()->user()->name)))->filter()->take(2)->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))->implode('');
                        @endphp
                        <span class="ml-3 inline-flex items-center gap-2 px-2.5 py-1 rounded-md border {{ $isAdminArea ? 'border-stone-600 text-cream' : 'border-line-soft bg-white text-ink' }}">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full border border-ink bg-cobalt text-white font-mono text-[10px] font-bold" aria-hidden="true">{{ $initials }}</span>
                            <span class="text-xs max-w-28 truncate">{{ auth()->user()->name }}</span>
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="ml-1.5 min-h-10 px-3.5 rounded-md border-2 text-xs font-bold cursor-pointer {{ $isAdminArea ? 'border-flash bg-flash text-ink hover:bg-amber-pop hover:border-amber-pop' : 'border-ink bg-white text-ink hover:bg-amber-pop' }}">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('home') }}" class="px-3 py-2 border-b-2 {{ request()->routeIs('home') ? 'border-flash text-ink' : 'border-transparent text-muted hover:text-ink' }}">Beranda</a>
                        <a href="{{ route('login') }}" class="px-3 py-2 border-b-2 {{ request()->routeIs('login') ? 'border-flash text-ink' : 'border-transparent text-ink hover:text-cobalt' }}">Masuk</a>
                        <a href="{{ route('register') }}" class="ml-2 inline-flex items-center justify-center min-h-10 px-5 rounded-full border-2 border-ink bg-flash text-ink font-bold poster-shadow-sm poster-btn">
                            Daftar
                        </a>
                    @endauth
                </nav>

                <button
                    id="mobile-menu-toggle"
                    type="button"
                    class="md:hidden inline-flex items-center justify-center min-h-11 px-4 rounded-md border-2 text-sm font-bold cursor-pointer {{ $isAdminArea ? 'border-amber-pop bg-ink text-amber-pop' : 'border-ink bg-white text-ink poster-shadow-sm' }}"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                >
                    Menu
                </button>
            </div>

            <nav id="mobile-menu" aria-label="Navigasi seluler" class="hidden md:hidden pb-4 pt-3 border-t-2 {{ $isAdminArea ? 'border-stone-700' : 'border-ink' }} space-y-1.5 text-sm font-semibold">
                @auth
                    <p class="px-3 py-1.5 font-mono text-xs {{ $isAdminArea ? 'text-muted-dark' : 'text-muted' }}">{{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center min-h-11 px-3 rounded-md {{ $isAdminArea ? 'hover:bg-stone-800' : 'hover:bg-white' }}">Dashboard</a>
                        <a href="{{ route('admin.paket-jasa.index') }}" class="flex items-center min-h-11 px-3 rounded-md {{ $isAdminArea ? 'hover:bg-stone-800' : 'hover:bg-white' }}">Paket Jasa</a>
                        <a href="{{ route('admin.bookings.index') }}" class="flex items-center min-h-11 px-3 rounded-md {{ $isAdminArea ? 'hover:bg-stone-800' : 'hover:bg-white' }}">Pemesanan</a>
                        <a href="{{ route('admin.payments.index') }}" class="flex items-center min-h-11 px-3 rounded-md {{ $isAdminArea ? 'hover:bg-stone-800' : 'hover:bg-white' }}">Pembayaran</a>
                        <a href="{{ route('admin.reports.index') }}" class="flex items-center min-h-11 px-3 rounded-md {{ $isAdminArea ? 'hover:bg-stone-800' : 'hover:bg-white' }}">Laporan</a>
                    @elseif(auth()->user()->isCustomer())
                        <a href="{{ route('dashboard') }}" class="flex items-center min-h-11 px-3 rounded-md hover:bg-white">Dashboard</a>
                        <a href="{{ route('bookings.index') }}" class="flex items-center min-h-11 px-3 rounded-md hover:bg-white">Pemesanan</a>
                        <a href="{{ route('bookings.create') }}" class="flex items-center justify-center min-h-11 px-4 rounded-full border-2 border-ink bg-flash text-ink font-bold poster-shadow-sm">Buat Booking</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="flex items-center min-h-11 px-3 rounded-md hover:bg-white">Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full text-left min-h-11 px-3 rounded-md border-2 {{ $isAdminArea ? 'border-flash bg-flash text-ink' : 'border-ink bg-white text-ink' }} font-bold">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('home') }}" class="flex items-center min-h-11 px-3 rounded-md hover:bg-white">Beranda</a>
                    <a href="{{ route('login') }}" class="flex items-center min-h-11 px-3 rounded-md hover:bg-white">Masuk</a>
                    <a href="{{ route('register') }}" class="flex items-center justify-center min-h-11 px-4 rounded-full border-2 border-ink bg-flash text-ink font-bold poster-shadow-sm">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1 w-full {{ $fullBleed ? '' : 'max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10' }}">
        @if(session('success') || session('error'))
            <div class="{{ $fullBleed ? 'max-w-6xl mx-auto px-4 sm:px-6 pt-6' : 'mb-6' }}">
                @if(session('success'))
                    <div role="status" class="rounded-lg border-2 border-ink bg-emerald-200 px-4 py-3 text-sm font-semibold text-ink poster-shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div role="alert" class="rounded-lg border-2 border-ink bg-red-200 px-4 py-3 text-sm font-semibold text-red-950 poster-shadow-sm">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-ink text-cream border-t-2 border-ink py-8 text-xs">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="font-display text-sm font-bold text-cream">Studio Foto Booking, Kelompok 1 (Pemrograman Web Laravel)</p>
                <p class="mt-1 font-mono text-muted-dark">Jam operasional pemotretan: 06:00 - 22:00 WIB. Foto katalog bawaan adalah contoh ilustrasi.</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 font-semibold">
                <a href="{{ route('home') }}" class="text-amber-pop hover:underline">Beranda</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-cream hover:text-amber-pop">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-cream hover:text-amber-pop">Masuk</a>
                    <a href="{{ route('register') }}" class="text-cream hover:text-amber-pop">Daftar</a>
                @endauth
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

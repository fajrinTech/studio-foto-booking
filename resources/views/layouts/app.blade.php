<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Studio Foto Booking')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-paper text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:bg-white focus:px-4 focus:py-2 focus:rounded-md focus:border focus:border-accent">
        Lewati ke konten utama
    </a>

    <header class="bg-white border-t-2 border-t-accent border-b border-b-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between min-h-16 gap-4">
                <a href="{{ route('home') }}" class="font-serif text-lg font-bold text-ink tracking-tight whitespace-nowrap">
                    Studio Foto Booking
                </a>

                <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1 text-sm">
                    @auth
                        @if(auth()->user()->isAdmin())
                            @if(Route::has('admin.dashboard'))
                                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('admin.dashboard') ? 'bg-stone-100 font-semibold text-ink' : 'text-muted hover:text-ink' }}">Dashboard</a>
                            @endif
                            <a href="{{ route('admin.paket-jasa.index') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('admin.paket-jasa.*') ? 'bg-stone-100 font-semibold text-ink' : 'text-muted hover:text-ink' }}">Paket Jasa</a>
                            @if(Route::has('admin.bookings.index'))
                                <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('admin.bookings.*') ? 'bg-stone-100 font-semibold text-ink' : 'text-muted hover:text-ink' }}">Pemesanan</a>
                            @endif
                            @if(Route::has('admin.payments.index'))
                                <a href="{{ route('admin.payments.index') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('admin.payments.*') ? 'bg-stone-100 font-semibold text-ink' : 'text-muted hover:text-ink' }}">Pembayaran</a>
                            @endif
                            @if(Route::has('admin.reports.index'))
                                <a href="{{ route('admin.reports.index') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('admin.reports.*') ? 'bg-stone-100 font-semibold text-ink' : 'text-muted hover:text-ink' }}">Laporan</a>
                            @endif
                        @elseif(auth()->user()->isCustomer())
                            <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('dashboard') ? 'bg-stone-100 font-semibold text-ink' : 'text-muted hover:text-ink' }}">Dashboard</a>
                            @if(Route::has('bookings.index'))
                                <a href="{{ route('bookings.index') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('bookings.*') ? 'bg-stone-100 font-semibold text-ink' : 'text-muted hover:text-ink' }}">Pemesanan</a>
                            @endif
                            @if(Route::has('bookings.create'))
                                <a href="{{ route('bookings.create') }}" class="ml-1 px-4 py-2 rounded-md bg-accent text-white font-medium hover:bg-accent-hover">Buat Booking</a>
                            @endif
                        @else
                            <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('dashboard') ? 'bg-stone-100 font-semibold text-ink' : 'text-muted hover:text-ink' }}">Dashboard</a>
                        @endif

                        <span class="mx-2 h-5 w-px bg-line" aria-hidden="true"></span>
                        <span class="text-xs text-muted max-w-40 truncate">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="ml-1 px-3 py-2 rounded-md border border-line text-ink hover:bg-stone-100 cursor-pointer">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('home') }}" class="px-3 py-2 rounded-md {{ request()->routeIs('home') ? 'bg-stone-100 font-semibold text-ink' : 'text-muted hover:text-ink' }}">Beranda</a>
                        <a href="{{ route('login') }}" class="px-3 py-2 rounded-md text-ink hover:bg-stone-100">Masuk</a>
                        <a href="{{ route('register') }}" class="ml-1 px-4 py-2 rounded-md bg-accent text-white font-medium hover:bg-accent-hover">Daftar</a>
                    @endauth
                </nav>

                <button
                    id="mobile-menu-toggle"
                    type="button"
                    class="md:hidden inline-flex items-center justify-center min-h-11 px-3 rounded-md border border-line text-sm font-medium text-ink"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                >
                    Menu
                </button>
            </div>

            <nav id="mobile-menu" aria-label="Navigasi seluler" class="hidden md:hidden pb-4 pt-2 border-t border-line space-y-1 text-sm">
                @auth
                    <p class="px-3 py-2 text-xs text-muted">Masuk sebagai {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
                    @if(auth()->user()->isAdmin())
                        @if(Route::has('admin.dashboard'))
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center min-h-11 px-3 rounded-md text-ink hover:bg-stone-100">Dashboard</a>
                        @endif
                        <a href="{{ route('admin.paket-jasa.index') }}" class="flex items-center min-h-11 px-3 rounded-md text-ink hover:bg-stone-100">Paket Jasa</a>
                        @if(Route::has('admin.bookings.index'))
                            <a href="{{ route('admin.bookings.index') }}" class="flex items-center min-h-11 px-3 rounded-md text-ink hover:bg-stone-100">Pemesanan</a>
                        @endif
                        @if(Route::has('admin.payments.index'))
                            <a href="{{ route('admin.payments.index') }}" class="flex items-center min-h-11 px-3 rounded-md text-ink hover:bg-stone-100">Pembayaran</a>
                        @endif
                        @if(Route::has('admin.reports.index'))
                            <a href="{{ route('admin.reports.index') }}" class="flex items-center min-h-11 px-3 rounded-md text-ink hover:bg-stone-100">Laporan</a>
                        @endif
                    @elseif(auth()->user()->isCustomer())
                        <a href="{{ route('dashboard') }}" class="flex items-center min-h-11 px-3 rounded-md text-ink hover:bg-stone-100">Dashboard</a>
                        @if(Route::has('bookings.index'))
                            <a href="{{ route('bookings.index') }}" class="flex items-center min-h-11 px-3 rounded-md text-ink hover:bg-stone-100">Pemesanan</a>
                        @endif
                        @if(Route::has('bookings.create'))
                            <a href="{{ route('bookings.create') }}" class="flex items-center justify-center min-h-11 px-4 rounded-md bg-accent text-white font-medium">Buat Booking</a>
                        @endif
                    @else
                        <a href="{{ route('dashboard') }}" class="flex items-center min-h-11 px-3 rounded-md text-ink hover:bg-stone-100">Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full text-left min-h-11 px-3 rounded-md border border-line text-ink hover:bg-stone-100">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('home') }}" class="flex items-center min-h-11 px-3 rounded-md text-ink hover:bg-stone-100">Beranda</a>
                    <a href="{{ route('login') }}" class="flex items-center min-h-11 px-3 rounded-md text-ink hover:bg-stone-100">Masuk</a>
                    <a href="{{ route('register') }}" class="flex items-center justify-center min-h-11 px-4 rounded-md bg-accent text-white font-medium">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8">
        @if(session('success'))
            <div role="status" class="mb-6 rounded-md border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div role="alert" class="mb-6 rounded-md border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-line bg-white py-5 text-xs text-muted">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <p>Studio Foto Booking, Kelompok 1 (Pemrograman Web Laravel).</p>
            <p>Jam operasional pemotretan: 06:00 - 22:00 WIB.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

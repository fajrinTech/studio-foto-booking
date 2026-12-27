@extends('layouts.app')

@section('title', 'Daftar Pelanggan | Studio Foto Booking')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch max-w-4xl mx-auto my-2 sm:my-6">
        <div class="lg:col-span-5 bg-cobalt text-white border-2 border-ink rounded-2xl poster-shadow-lg p-6 sm:p-7 flex flex-col justify-between gap-6">
            <div>
                <p class="inline-block px-2.5 py-1 rounded-md border-2 border-ink bg-amber-pop text-ink font-mono text-xs font-bold">AKUN PELANGGAN</p>
                <h2 class="mt-4 text-3xl font-extrabold leading-tight text-white">
                    Bikin akun sekali, pesan jadwal kapan saja.
                </h2>
                <p class="mt-3 text-sm text-cream">
                    Setiap akun baru otomatis berstatus pelanggan. Akun fotografer dibuat langsung oleh admin studio.
                </p>
            </div>
            <div class="rounded-xl border-2 border-ink bg-white p-2 poster-shadow-sm">
                <img src="{{ asset('images/samples/prewedding.jpg') }}" alt="Contoh foto prewedding outdoor" class="w-full h-44 object-cover rounded-md border border-ink">
                <p class="mt-2 font-mono text-[11px] font-bold text-ink flex justify-between">
                    <span>01A // OUTDOOR</span>
                    <span>DP 30%</span>
                </p>
            </div>
        </div>

        <div class="lg:col-span-7 bg-white border-2 border-ink rounded-2xl p-6 sm:p-8 poster-shadow-lg">
            <h1 class="text-3xl font-extrabold text-ink">Daftar Akun Pelanggan</h1>
            <p class="mt-1 text-sm text-muted">Isi data dasar untuk mulai memesan paket fotografi.</p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-bold text-ink mb-1">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama lengkap" class="zine-input">
                    @error('name')
                        <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-bold text-ink mb-1">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com" class="zine-input">
                        @error('email')
                            <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-bold text-ink mb-1">Nomor HP</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="0812xxxxxxxx" class="zine-input tabular-nums">
                        @error('phone')
                            <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-bold text-ink mb-1">Kata Sandi</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="zine-input">
                        @error('password')
                            <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-ink mb-1">Konfirmasi Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi" class="zine-input">
                    </div>
                </div>

                <button type="submit" data-loading-text="Membuat akun..."
                    class="w-full min-h-12 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow poster-btn cursor-pointer">
                    Buat Akun Pelanggan
                </button>
            </form>

            <p class="mt-6 pt-4 border-t-2 border-dashed border-line-soft text-sm text-muted">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-cobalt font-bold underline">Masuk di sini</a>
            </p>
        </div>
    </div>
@endsection

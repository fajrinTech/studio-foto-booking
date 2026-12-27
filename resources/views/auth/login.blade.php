@extends('layouts.app')

@section('title', 'Masuk | Studio Foto Booking')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch max-w-4xl mx-auto my-2 sm:my-6">
        <div class="lg:col-span-5 bg-ink text-cream border-2 border-ink rounded-2xl poster-shadow-lg overflow-hidden flex flex-col justify-between">
            <div class="sprocket-light mt-2" aria-hidden="true"></div>
            <div class="p-6 sm:p-7 space-y-5">
                <p class="font-mono text-xs text-amber-pop">FRAME 00 / AKSES AKUN</p>
                <h2 class="text-3xl font-extrabold leading-tight text-cream">
                    Kembali ke jadwal sesi foto.
                </h2>
                <p class="text-sm text-muted-dark">
                    Masuk untuk memesan paket baru, mengunggah bukti transfer DP 30%, atau memantau status pemotretan.
                </p>
                <div class="rounded-xl border-2 border-amber-pop overflow-hidden bg-cobalt">
                    <img src="{{ asset('images/samples/wisuda.jpg') }}" alt="Contoh foto wisuda studio" class="w-full h-44 object-cover object-top">
                </div>
            </div>
            <div class="sprocket-light mb-2" aria-hidden="true"></div>
        </div>

        <div class="lg:col-span-7 bg-white border-2 border-ink rounded-2xl p-6 sm:p-8 poster-shadow-lg flex flex-col justify-center">
            <h1 class="text-3xl font-extrabold text-ink">Masuk</h1>
            <p class="mt-1 text-sm text-muted">Gunakan email dan kata sandi akun yang sudah terdaftar.</p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-ink mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@email.com" class="zine-input">
                    @error('email')
                        <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-ink mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="zine-input">
                    @error('password')
                        <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input id="remember" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-2 border-ink accent-cobalt">
                    <label for="remember" class="text-sm text-muted">Ingat sesi di perangkat ini</label>
                </div>

                <button type="submit" data-loading-text="Memeriksa akun..."
                    class="w-full min-h-12 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow poster-btn cursor-pointer">
                    Masuk ke Akun
                </button>
            </form>

            <p class="mt-6 pt-4 border-t-2 border-dashed border-line-soft text-sm text-muted">
                Belum punya akun pelanggan?
                <a href="{{ route('register') }}" class="text-cobalt font-bold underline">Daftar di sini</a>
            </p>
        </div>
    </div>
@endsection

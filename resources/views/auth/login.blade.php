@extends('layouts.app')

@section('title', 'Masuk | Studio Foto Booking')

@section('content')
    <div class="max-w-md mx-auto bg-white border border-line border-t-2 border-t-accent rounded-lg p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-ink">Masuk</h1>
        <p class="mt-1 text-sm text-muted">Gunakan email dan kata sandi akun terdaftar.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-ink">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                    class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
                @error('email')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-ink">Kata Sandi</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
                @error('password')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input id="remember" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-line accent-accent">
                <label for="remember" class="text-sm text-muted">Ingat sesi di perangkat ini</label>
            </div>

            <button type="submit" data-loading-text="Memproses..."
                class="w-full min-h-11 rounded-md bg-accent text-white text-sm font-medium hover:bg-accent-hover cursor-pointer">
                Masuk
            </button>
        </form>

        <p class="mt-6 pt-4 border-t border-line text-sm text-muted">
            Belum punya akun pelanggan?
            <a href="{{ route('register') }}" class="text-accent font-medium underline">Daftar di sini</a>
        </p>
    </div>
@endsection

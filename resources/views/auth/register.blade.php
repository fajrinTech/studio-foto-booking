@extends('layouts.app')

@section('title', 'Daftar Pelanggan | Studio Foto Booking')

@section('content')
    <div class="max-w-md mx-auto bg-white border border-line border-t-2 border-t-accent rounded-lg p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-ink">Daftar Akun Pelanggan</h1>
        <p class="mt-1 text-sm text-muted">Akun fotografer dibuat langsung oleh admin studio.</p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-ink">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                    class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
                @error('name')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-ink">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                    class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
                @error('email')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-ink">Nomor HP</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel" placeholder="081234567890"
                    class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
                @error('phone')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-ink">Kata Sandi</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
                <p class="mt-1 text-xs text-muted">Minimal 8 karakter.</p>
                @error('password')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-ink">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
            </div>

            <button type="submit" data-loading-text="Mendaftar..."
                class="w-full min-h-11 rounded-md bg-accent text-white text-sm font-medium hover:bg-accent-hover cursor-pointer">
                Buat Akun Pelanggan
            </button>
        </form>

        <p class="mt-6 pt-4 border-t border-line text-sm text-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-accent font-medium underline">Masuk di sini</a>
        </p>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Paket Jasa | Admin')

@section('content')
    <div class="max-w-2xl bg-white border-2 border-ink rounded-2xl p-6 sm:p-8 poster-shadow-lg">
        <a href="{{ route('admin.paket-jasa.index') }}" class="font-mono text-xs font-bold text-cobalt underline">Kembali ke daftar paket</a>
        <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold text-ink">Edit Paket Jasa</h1>
        <form method="POST" action="{{ route('admin.paket-jasa.update', $package) }}" enctype="multipart/form-data" class="mt-6">
            @csrf
            @method('PUT')
            @include('admin.paket-jasa._form')
            <div class="mt-6 pt-5 border-t-2 border-dashed border-line-soft flex flex-wrap gap-3">
                <button type="submit" data-loading-text="Menyimpan..." class="min-h-11 px-6 rounded-full border-2 border-ink bg-flash text-ink text-sm font-bold poster-shadow-sm poster-btn cursor-pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.paket-jasa.index') }}" class="inline-flex items-center min-h-11 px-5 rounded-full border-2 border-ink bg-white text-ink text-sm font-bold hover:bg-cream">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection

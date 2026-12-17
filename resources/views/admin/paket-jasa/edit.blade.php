@extends('layouts.app')

@section('title', 'Edit Paket Jasa | Admin')

@section('content')
    <div class="max-w-2xl bg-white border border-line border-t-2 border-t-accent rounded-lg p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-ink">Edit Paket Jasa</h1>
        <form method="POST" action="{{ route('admin.paket-jasa.update', $package) }}" enctype="multipart/form-data" class="mt-6">
            @csrf
            @method('PUT')
            @include('admin.paket-jasa._form')
            <div class="mt-6 pt-4 border-t border-line flex flex-wrap gap-3">
                <button type="submit" data-loading-text="Menyimpan..." class="min-h-11 px-5 rounded-md bg-accent text-white text-sm font-medium hover:bg-accent-hover cursor-pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.paket-jasa.index') }}" class="inline-flex items-center min-h-11 px-5 rounded-md border border-line text-sm text-ink hover:bg-stone-100">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection

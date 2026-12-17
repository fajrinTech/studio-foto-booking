<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium text-ink">Nama Paket</label>
        <input id="name" type="text" name="name" value="{{ old('name', $package->name ?? '') }}" required
            class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
        @error('name')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="category" class="block text-sm font-medium text-ink">Kategori</label>
            <select id="category" name="category" required
                class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white">
                <option value="">Pilih kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(old('category', $package->category ?? '') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category')
                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="price" class="block text-sm font-medium text-ink">Harga (Rp)</label>
            <input id="price" type="number" name="price" min="0" step="1000" value="{{ old('price', $package->price ?? '') }}" required
                class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white tabular-nums">
            @error('price')
                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="duration_hours" class="block text-sm font-medium text-ink">Durasi (Jam)</label>
            <input id="duration_hours" type="number" name="duration_hours" min="1" max="12" value="{{ old('duration_hours', $package->duration_hours ?? '') }}" required
                class="mt-1 block w-full min-h-11 rounded-md border border-line px-3 text-sm bg-white tabular-nums">
            @error('duration_hours')
                <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-ink">Deskripsi</label>
        <textarea id="description" name="description" rows="4"
            class="mt-1 block w-full rounded-md border border-line p-3 text-sm bg-white">{{ old('description', $package->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="photo" class="block text-sm font-medium text-ink">Foto Contoh (Opsional)</label>
        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"
            class="mt-1 block w-full text-sm text-muted file:mr-3 file:min-h-11 file:px-4 file:rounded-md file:border file:border-line file:bg-stone-50 file:text-ink file:text-sm">
        <p class="mt-1 text-xs text-muted">Format JPG, PNG, atau WEBP, maksimal 2 MB.</p>
        @error('photo')
            <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
        @enderror

        @if(isset($package) && $package->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($package->photo))
            <img src="{{ asset('storage/'.$package->photo) }}" alt="{{ $package->name }}" class="mt-3 h-24 w-36 object-cover rounded-md border border-line">
        @endif
    </div>

    <div class="flex items-center gap-2">
        <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active ?? true))
            class="h-4 w-4 rounded border-line accent-accent">
        <label for="is_active" class="text-sm text-ink">Paket aktif (tampil di pilihan booking)</label>
    </div>
</div>

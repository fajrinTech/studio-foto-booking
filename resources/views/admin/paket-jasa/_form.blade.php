<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-bold text-ink mb-1">Nama Paket</label>
        <input id="name" type="text" name="name" value="{{ old('name', $package->name ?? '') }}" required class="zine-input">
        @error('name')
            <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="category" class="block text-sm font-bold text-ink mb-1">Kategori</label>
            <select id="category" name="category" required class="zine-input">
                <option value="">Pilih kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(old('category', $package->category ?? '') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category')
                <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="price" class="block text-sm font-bold text-ink mb-1">Harga (Rp)</label>
            <input id="price" type="number" name="price" min="0" step="1000" value="{{ old('price', $package->price ?? '') }}" required class="zine-input tabular-nums">
            @error('price')
                <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="duration_hours" class="block text-sm font-bold text-ink mb-1">Durasi (Jam)</label>
            <input id="duration_hours" type="number" name="duration_hours" min="1" max="12" value="{{ old('duration_hours', $package->duration_hours ?? '') }}" required class="zine-input tabular-nums">
            @error('duration_hours')
                <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-bold text-ink mb-1">Deskripsi</label>
        <textarea id="description" name="description" rows="4"
            class="w-full border-2 border-ink rounded-lg bg-white p-3 text-sm text-ink">{{ old('description', $package->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="photo" class="block text-sm font-bold text-ink mb-1">Foto Contoh (Opsional)</label>
        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"
            class="block w-full text-xs text-muted file:mr-3 file:min-h-11 file:px-4 file:rounded-md file:border-2 file:border-ink file:bg-cream file:text-ink file:font-bold file:cursor-pointer">
        <p class="mt-1 text-xs text-muted">Format JPG, PNG, atau WEBP, maksimal 2 MB.</p>
        @error('photo')
            <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
        @enderror

        @if(isset($package) && $package->photoUrl())
            <img src="{{ $package->photoUrl() }}" alt="{{ $package->name }}" class="mt-3 h-28 w-40 object-cover rounded-lg border-2 border-ink">
        @endif
    </div>

    <div class="flex items-center gap-2 pt-1">
        <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $package->is_active ?? true))
            class="h-4 w-4 rounded border-2 border-ink accent-cobalt">
        <label for="is_active" class="text-sm font-medium text-ink">Paket aktif (tampil di pilihan booking)</label>
    </div>
</div>

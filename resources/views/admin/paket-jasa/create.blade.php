<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket Jasa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 650px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; margin-top: 7px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 5px; }
        button, a { display: inline-block; padding: 10px 15px; margin-top: 20px; border: none; border-radius: 5px; text-decoration: none; cursor: pointer; }
        button { background: #198754; color: white; }
        a { background: #6c757d; color: white; }
        .error { color: red; font-size: 13px; }
    </style>
</head>
<body>
<div class="container">

    <h2>Tambah Paket Jasa</h2>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.paket-jasa.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Paket</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>

        <label>Kategori</label>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="Wedding" {{ old('kategori') == 'Wedding' ? 'selected' : '' }}>Wedding</option>
            <option value="Prewedding" {{ old('kategori') == 'Prewedding' ? 'selected' : '' }}>Prewedding</option>
            <option value="Graduation" {{ old('kategori') == 'Graduation' ? 'selected' : '' }}>Graduation</option>
            <option value="Family" {{ old('kategori') == 'Family' ? 'selected' : '' }}>Family</option>
            <option value="Produk" {{ old('kategori') == 'Produk' ? 'selected' : '' }}>Produk</option>
            <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
        </select>

        <label>Harga (Rp)</label>
        <input type="number" name="harga" min="0" value="{{ old('harga') }}" required>

        <label>Durasi (Jam)</label>
        <input type="number" name="durasi" min="1" value="{{ old('durasi') }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>

        <label>Foto Paket</label>
        <input type="file" name="foto" accept="image/*">
        <p class="error">* Foto paket wajib diupload</p>

        <button type="submit">Simpan Paket</button>
        <a href="{{ route('admin.paket-jasa.index') }}">Kembali</a>
    </form>

</div>
</body>
</html>

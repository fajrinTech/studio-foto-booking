
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket Jasa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            max-width: 600px;
            margin: auto;
            border-radius: 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        button, .back {
            padding: 10px 15px;
            background: #0d6efd;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            background: #6c757d;
        }

        .error {
            color: red;
        }

        img {
            width: 120px;
            display: block;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Paket Jasa</h2>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('paket.update', $paket->id) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Nama Paket</label>
        <input type="text" name="nama" value="{{ old('nama', $paket->nama) }}" required>

        <label>Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori', $paket->kategori) }}" required>

        <label>Harga</label>
        <input type="number" name="harga" value="{{ old('harga', $paket->harga) }}" min="0" required>

        <label>Durasi</label>
        <input type="text" name="durasi" value="{{ old('durasi', $paket->durasi) }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi', $paket->deskripsi) }}</textarea>

        <label>Foto Paket Saat Ini</label>

        @if($paket->foto)
            <img src="{{ asset('storage/'.$paket->foto) }}" alt="Foto Paket">
        @else
            <p>Belum ada foto.</p>
        @endif

        <label>Ganti Foto (Opsional)</label>
        <input type="file" name="foto" accept="image/*">

        <button type="submit">Update Paket</button>

        <a href="{{ route('paket.index') }}" class="back">Kembali</a>

    </form>

</div>

</body>
</html>

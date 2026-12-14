<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket Jasa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #101827, #243247);
            min-height: 100vh;
            padding: 40px 20px;
            color: #1e293b;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        .header {
            background: #172438;
            color: white;
            padding: 28px 35px;
            border-bottom: 4px solid #c9a45c;
        }

        .header h2 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            color: #cbd5e1;
            font-size: 14px;
        }

        .form-content {
            padding: 30px 35px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            color: #26364a;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #f8fafc;
            color: #1e293b;
            outline: none;
            transition: 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #c9a45c;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(201,164,92,0.15);
        }

        textarea {
            resize: vertical;
        }

        .section-title {
            font-size: 16px;
            color: #172438;
            font-weight: bold;
            padding-bottom: 12px;
            margin-bottom: 22px;
            border-bottom: 2px solid #e2e8f0;
        }

        .photo-box {
            padding: 18px;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
        }

        .photo-box img {
            width: 150px;
            height: 110px;
            object-fit: cover;
            display: block;
            margin-top: 12px;
            border-radius: 8px;
            border: 2px solid #c9a45c;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 2px solid #e2e8f0;
        }

        button, .back-button {
            padding: 13px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: 0.2s;
        }

        button {
            background: #c9a45c;
            color: #172438;
        }

        button:hover {
            background: #b38b3f;
        }

        .back-button {
            background: #e2e8f0;
            color: #334155;
        }

        .back-button:hover {
            background: #cbd5e1;
        }

        @media (max-width: 600px) {
            .form-content {
                padding: 22px;
            }

            .header {
                padding: 24px;
            }

            .button-group {
                flex-direction: column;
            }

            button, .back-button {
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Edit Paket Jasa</h2>
        <p>Perbarui informasi dan detail paket jasa fotografi.</p>
    </div>

    <div class="form-content">

        @if($errors->any())
            <div class="error">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.paket-jasa.update', $paketJasa->id) }}"
              method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="section-title">Informasi Paket</div>

            <div class="form-group">
                <label>Nama Paket</label>
                <input type="text" name="nama"
                    value="{{ old('nama', $paketJasa->nama) }}" required>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori"
                    value="{{ old('kategori', $paketJasa->kategori) }}" required>
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" min="0"
                    value="{{ old('harga', $paketJasa->harga) }}" required>
            </div>

            <div class="form-group">
                <label>Durasi (Jam)</label>
                <input type="number" name="durasi" min="1"
                    value="{{ old('durasi', $paketJasa->durasi) }}" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Paket</label>
                <textarea name="deskripsi" rows="4">{{ old('deskripsi', $paketJasa->deskripsi) }}</textarea>
            </div>

            <div class="section-title">Foto Paket</div>

            <div class="form-group">
                <label>Foto Paket Saat Ini</label>

                <div class="photo-box">
                    @if($paketJasa->foto)
                        <img src="{{ asset('storage/' . $paketJasa->foto) }}"
                             alt="Foto paket">
                    @else
                        <p>Belum ada foto paket.</p>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <label>Ganti Foto (Opsional)</label>
                <input type="file" name="foto" accept="image/*">
            </div>

            <div class="button-group">
                <button type="submit">Simpan Perubahan</button>

                <a href="{{ route('admin.paket-jasa.index') }}"
                   class="back-button">Kembali</a>
            </div>

        </form>
    </div>
</div>

</body>
</html>

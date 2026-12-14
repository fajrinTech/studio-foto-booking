
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Paket Jasa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f4f4;
        }

        h2 {
            color: #333;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #198754;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #333;
            color: white;
        }

        img {
            width: 80px;
        }

        .edit {
            background: #0d6efd;
        }

        .delete {
            background: #dc3545;
        }
    </style>
</head>
<body>

    <h2>Data Paket Jasa Fotografi</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('paket.create') }}" class="btn">
        + Tambah Paket
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Durasi</th>
                <th>Deskripsi</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pakets as $paket)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $paket->nama }}</td>
                    <td>{{ $paket->kategori }}</td>
                    <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                    <td>{{ $paket->durasi }}</td>
                    <td>{{ $paket->deskripsi }}</td>
                    <td>
                        @if($paket->foto)
                            <img src="{{ asset('storage/'.$paket->foto) }}" alt="Foto Paket">
                        @else
                            Tidak ada foto
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('paket.edit', $paket->id) }}"
                           class="btn edit">Edit</a>

                        <form action="{{ route('paket.destroy', $paket->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus paket ini?')"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn delete">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data paket.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Paket Jasa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        h2 { color: #333; }
        a, button { padding: 9px 13px; border: none; border-radius: 5px; text-decoration: none; cursor: pointer; }
        .tambah { background: #198754; color: white; }
        .edit { background: #ffc107; color: #222; }
        .hapus { background: #dc3545; color: white; }
        input { padding: 9px; border: 1px solid #ccc; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #eee; }
        img { width: 75px; height: 55px; object-fit: cover; }
        .success { background: #d1e7dd; padding: 12px; margin: 15px 0; }
        .aksi { display: flex; gap: 5px; }
    </style>
</head>
<body>
<div class="container">

    <h2>Data Paket Jasa Fotografi</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.paket-jasa.create') }}" class="tambah">
        + Tambah Paket
    </a>

    <form action="{{ route('admin.paket-jasa.index') }}" method="GET" style="margin-top:20px;">
        <input type="text" name="search" placeholder="Cari nama atau kategori..."
               value="{{ request('search') }}">
        <button type="submit">Cari</button>
        <a href="{{ route('admin.paket-jasa.index') }}">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Paket</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Durasi</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pakets as $paket)
                <tr>
                    <td>{{ $loop->iteration + ($pakets->currentPage() - 1) * $pakets->perPage() }}</td>
                    <td>{{ $paket->nama }}</td>
                    <td>{{ $paket->kategori }}</td>
                    <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                    <td>{{ $paket->durasi }} jam</td>
                    <td>
                        @if($paket->foto)
                            <img src="{{ asset('storage/' . $paket->foto) }}" alt="Foto paket">
                        @else
                            Tidak ada foto
                        @endif
                    </td>
                    <td>
                        <div class="aksi">
                            <a href="{{ route('admin.paket-jasa.edit', $paket->id) }}" class="edit">Edit</a>

                            <form action="{{ route('admin.paket-jasa.destroy', $paket->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="hapus">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada data paket jasa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $pakets->links() }}
    </div>

</div>
</body>
</html>

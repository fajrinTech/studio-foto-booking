<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Paket Jasa | Admin Studio Fotografi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #41badf;
            color: #9ab4dd;
            padding: 35px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            font-size: 27px;
            font-weight: 700;
            color: #172554;
            margin-bottom: 7px;
        }

        .header p {
            color: #363891;
            font-size: 14px;
        }

        .admin-label {
            background: #235899;
            color: #e7e9ec;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            border: 1px solid #289fd6;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .card-header h2 {
            font-size: 19px;
            color: #1e293b;
        }

        .card-header p {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 5px;
        }

        /* BUTTON */
        a {
            text-decoration: none;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-tambah {
            background: #2563eb;
            color: white;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .btn-cari {
            background: #2563eb;
            color: white;
        }

        .btn-edit {
            background: #fef3c7;
            color: #92400e;
            padding: 8px 13px;
        }

        .btn-edit:hover {
            background: #fde68a;
        }

        .btn-hapus {
            background: #fee2e2;
            color: #b91c1c;
            padding: 8px 13px;
        }

        .btn-hapus:hover {
            background: #fecaca;
        }

        /* ALERT */
        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px 18px;
            border-radius: 9px;
            margin-bottom: 20px;
            border: 1px solid #bbf7d0;
            font-size: 14px;
        }

        /* SEARCH */
        .search-form {
            display: flex;
            gap: 9px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .search-form input {
            width: 280px;
            max-width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            font-size: 13px;
        }

        .search-form input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-reset {
            color: #64748b;
            padding: 10px 12px;
            font-size: 13px;
        }

        .btn-reset:hover {
            color: #2563eb;
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead {
            background: #6ed176;
        }

        
th {
    color: #475569;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 16px;
    text-align: left;
    border: 1px solid #cbd5e1;
    background: #eaf0f8;
}

td {
    padding: 16px;
    border: 1px solid #cbd5e1;
    font-size: 13px;
    color: #475569;
    vertical-align: middle;
}


        td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
            color: #475569;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .nomor {
            color: #94a3b8;
            font-weight: 600;
        }

        .nama-paket {
            color: #1e293b;
            font-weight: 600;
        }

        .kategori {
            display: inline-block;
            background: #eff6ff;
            color: #2563eb;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .harga {
            color: #15803d;
            font-weight: 700;
        }

        .foto {
            width: 65px;
            height: 52px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .no-foto {
            color: #94a3b8;
            font-size: 12px;
        }

        .aksi {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 100%;
}

.aksi form {
    display: flex;
    align-items: center;
    margin: 0;
}

        .kosong {
            text-align: center;
            padding: 35px !important;
            color: #94a3b8;
        }

        /* PAGINATION */
        .pagination {
            margin-top: 22px;
            overflow-x: auto;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pagination nav > div:last-child {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .pagination nav a,
        .pagination nav span[aria-current="page"] {
            display: inline-block;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            color: #475569;
            font-size: 12px;
            text-decoration: none;
        }

        .pagination nav span[aria-current="page"] span {
            background: #2563eb;
            color: white;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            body {
                padding: 18px;
            }

            .header h1 {
                font-size: 22px;
            }

            .card {
                padding: 17px;
            }

            .card-header {
                align-items: flex-start;
            }

            .search-form input {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div>
            <h1>Data Paket Jasa</h1>
            <p>Kelola seluruh paket layanan fotografi studio Anda.</p>
        </div>

        <div class="admin-label">
            ADMIN PANEL
        </div>
    </div>

    <!-- CARD -->
    <div class="card">

        <div class="card-header">
            <div>
                <h2>Daftar Paket Fotografi</h2>
                <p>Informasi dan pengelolaan paket jasa fotografi.</p>
            </div>

            <a href="{{ route('admin.paket-jasa.create') }}"
               class="btn btn-tambah">
                + Tambah Paket
            </a>
        </div>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="success">
                ✓ {{ session('success') }}
            </div>
        @endif

        <!-- PENCARIAN -->
        <form action="{{ route('admin.paket-jasa.index') }}"
              method="GET"
              class="search-form">

            <input type="text"
                   name="search"
                   placeholder="Cari nama atau kategori paket..."
                   value="{{ request('search') }}">

            <button type="submit" class="btn btn-cari">
                Cari
            </button>

            <a href="{{ route('admin.paket-jasa.index') }}"
               class="btn-reset">
                Reset
            </a>
        </form>

        <!-- TABEL -->
        <div class="table-wrapper">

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
                            <td class="nomor">
                                {{ $loop->iteration + ($pakets->currentPage() - 1) * $pakets->perPage() }}
                            </td>

                            <td class="nama-paket">
                                {{ $paket->nama }}
                            </td>

                            <td>
                                <span class="kategori">
                                    {{ $paket->kategori }}
                                </span>
                            </td>

                            <td class="harga">
                                Rp {{ number_format($paket->harga, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $paket->durasi }} jam
                            </td>

                            <td>
                                @if($paket->foto)
                                    <img src="{{ asset('storage/' . $paket->foto) }}"
                                         alt="Foto paket"
                                         class="foto">
                                @else
                                    <span class="no-foto">
                                        Tidak ada foto
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="aksi">

                                    <a href="{{ route('admin.paket-jasa.edit', $paket->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.paket-jasa.destroy', $paket->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus paket ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-hapus">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="kosong">
                                Belum ada data paket jasa.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <!-- PAGINATION -->
        <div class="pagination">
            {{ $pakets->links() }}
        </div>

    </div>

</div>

</body>
</html>

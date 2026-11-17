<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kurir | Priangan Kilat Express</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #edf3fa;
            color: #173b62;
        }

        .navbar {
            min-height: 76px;
            background: #0c2d50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 32px;
            gap: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 230px;
            text-decoration: none;
        }

        .brand img {
            width: 90px;
            height: 48px;
            object-fit: contain;
        }

        .brand-text h3 {
            color: #ff9b24;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .brand-text p {
            color: #c3d2e4;
            font-size: 9px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 5px;
            flex: 1;
        }

        .nav-menu a {
            text-decoration: none;
            color: #c4d1df;
            font-size: 11px;
            padding: 12px 15px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .nav-menu a.active,
        .nav-menu a:hover {
            background: #194c7a;
            color: white;
        }

        .nav-menu a.active {
            font-weight: bold;
        }

        .profile {
            background: #19436c;
            border-radius: 9px;
            padding: 9px 16px;
            min-width: 105px;
            color: white;
            text-align: center;
        }

        .profile strong {
            display: block;
            font-size: 10px;
            margin-bottom: 3px;
        }

        .profile span {
            font-size: 9px;
            color: #c4d1df;
        }

        /* AKUN ADMIN DAN LOGOUT */
        .navbar-account {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            border: 1px solid #d95364;
            background: transparent;
            color: white;
            padding: 10px 13px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
            transition: 0.2s;
        }

        .logout-btn:hover {
            background: #d95364;
        }

        .container {
            padding: 27px 5.5%;
            max-width: 1600px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 27px;
        }

        .page-heading h1 {
            font-size: 24px;
            color: #153c65;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #8a9eb5;
            font-size: 12px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2.1fr 1fr;
            gap: 22px;
            align-items: stretch;
        }

        .card {
            background: white;
            border: 1px solid #dce6f1;
            border-radius: 12px;
            padding: 22px;
        }

        .card-heading h2 {
            font-size: 15px;
            color: #173d65;
            margin-bottom: 6px;
        }

        .card-heading p {
            color: #91a2b6;
            font-size: 10px;
        }

        .search-row {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 12px;
            margin: 18px 0;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            width: 100%;
            height: 40px;
            padding: 0 14px 0 36px;
            border: 1px solid #d8e3ef;
            border-radius: 8px;
            outline: none;
            font-size: 11px;
        }

        .search-box input:focus {
            border-color: #235582;
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 11px;
            color: #8b9db1;
            font-size: 14px;
        }

        .btn-add {
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #082d54;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 11px;
            font-weight: bold;
        }

        .btn-add:hover {
            background: #174a78;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e0e8f1;
            border-radius: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        thead {
            background: #f1f5fa;
        }

        th {
            padding: 13px 11px;
            text-align: left;
            color: #8295aa;
            font-size: 9px;
            font-weight: bold;
        }

        td {
            padding: 13px 11px;
            border-bottom: 1px solid #e5ebf2;
            color: #526c88;
            font-size: 9px;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        td:nth-child(3) {
            color: #193e65;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 8px;
            font-weight: bold;
        }

        .status-active {
            background: #e2f5e9;
            color: #217443;
        }

        .status-inactive {
            background: #ffebeb;
            color: #a52b2b;
        }

        .action-links {
            display: flex;
            gap: 9px;
            align-items: center;
            flex-wrap: wrap;
        }

        .action-links a,
        .action-links button {
            border: none;
            background: none;
            color: #2474bc;
            text-decoration: none;
            font-weight: bold;
            font-size: 9px;
            cursor: pointer;
        }

        .action-links .delete {
            color: #c34b4b;
        }

        .action-links .toggle {
            color: #217443;
        }

        .empty-data {
            text-align: center;
            padding: 35px 10px;
            color: #8295aa;
        }

        .table-footer {
            padding-top: 13px;
            font-size: 9px;
            color: #92a3b7;
        }

        .info-card {
            background: #10375f;
            color: white;
            border-radius: 12px;
            padding: 23px;
            display: flex;
            flex-direction: column;
        }

        .info-heading {
            padding-bottom: 18px;
            border-bottom: 1px solid #ffffff25;
            margin-bottom: 5px;
        }

        .info-heading h2 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .info-heading p {
            font-size: 9px;
            color: #bdcfe0;
        }

        .info-item {
            padding: 18px 0;
            border-bottom: 1px solid #ffffff25;
        }

        .info-item label {
            display: block;
            color: #b6c9dd;
            font-size: 8px;
            margin-bottom: 9px;
        }

        .info-item strong {
            display: block;
            font-size: 13px;
            color: white;
        }

        .info-note {
            margin-top: auto;
            padding-top: 22px;
            color: #b6c9dd;
            font-size: 8px;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 17px;
            font-size: 12px;
        }

        .alert-success {
            background: #e2f5e9;
            color: #217443;
        }

        .alert-error {
            background: #ffebeb;
            color: #a52b2b;
        }

        .pagination {
            margin-top: 15px;
            font-size: 10px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            color: #286da9;
        }

        @media (max-width: 1050px) {
            .navbar {
                flex-wrap: wrap;
            }

            .nav-menu {
                order: 3;
                width: 100%;
                overflow-x: auto;
                justify-content: flex-start;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .info-card {
                min-height: 350px;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px;
            }

            .container {
                padding: 22px 15px;
            }

            .search-row {
                grid-template-columns: 1fr;
            }

            .brand {
                min-width: 0;
            }

            .brand img {
                width: 65px;
            }

            .nav-menu a {
                padding: 10px;
                font-size: 10px;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .navbar-account {
                margin-left: auto;
                gap: 6px;
            }

            .profile {
                min-width: auto;
                padding: 8px 10px;
            }

            .logout-btn {
                padding: 9px 10px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">

    <a href="{{ route('admin.dashboard') }}" class="brand">
        <img src="{{ asset('image/logo_pke.png') }}" alt="Logo PKE">

        <div class="brand-text">
            <h3>PRIANGAN KILAT EXPRESS</h3>
            <p>SISTEM INFORMASI EKSPEDISI</p>
        </div>
    </a>

    <nav class="nav-menu">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.paket.index') }}">Paket</a>
        <a href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
        <a href="{{ route('admin.kurir.index') }}" class="active">Kurir</a>
        <a href="{{ route('admin.penugasan.index') }}">Penugasan</a>
        <a href="{{ route('admin.penugasan.index') }}#setoran-cod">Setoran COD</a>
    </nav>

    <div class="navbar-account">

        <div class="profile">
            <strong>ADMIN</strong>
            <span>{{ auth()->user()->name ?? 'Admin' }}</span>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf

            <button
                type="submit"
                class="logout-btn"
                onclick="return confirm('Yakin ingin keluar dari akun Admin?')"
            >
                Keluar
            </button>
        </form>

    </div>

</header>

<main class="container">

    <div class="page-heading">
        <h1>Data Kurir</h1>
        <p>Kelola informasi dan status kurir Priangan Kilat Express.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="content-grid">

        <section class="card">

            <div class="card-heading">
                <h2>Daftar Kurir</h2>
                <p>Data kurir yang terdaftar dalam sistem ekspedisi.</p>
            </div>

            <div class="search-row">

                <form action="{{ route('admin.kurir.index') }}"
                      method="GET"
                      class="search-box">

                    <span class="search-icon">⌕</span>

                    <input
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Cari kode, nama, atau telepon..."
                    >
                </form>

                <a href="{{ route('admin.kurir.create') }}" class="btn-add">
                    + Tambah Data Kurir
                </a>

            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Kurir</th>
                            <th>Nama Kurir</th>
                            <th>No. Telepon</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kurirs as $index => $kurir)
                            <tr>
                                <td>
                                    {{ str_pad($kurirs->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                </td>

                                <td>{{ $kurir->kode_kurir }}</td>

                                <td>{{ $kurir->nama_kurir }}</td>

                                <td>{{ $kurir->telepon }}</td>

                                <td>
                                    @if($kurir->aktif)
                                        <span class="status status-active">Aktif</span>
                                    @else
                                        <span class="status status-inactive">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="action-links">

                                        <a href="{{ route('admin.kurir.edit', $kurir->id) }}">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.kurir.status', $kurir->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="toggle">
                                                {{ $kurir->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.kurir.destroy', $kurir->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data kurir ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty-data">
                                    Belum ada data kurir.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            <div class="table-footer">
                Menampilkan {{ $kurirs->count() }} dari
                {{ $kurirs->total() }} kurir.
            </div>

            <div class="pagination">
                {{ $kurirs->links() }}
            </div>

        </section>

        <aside class="info-card">

            <div class="info-heading">
                <h2>Informasi Kurir</h2>
                <p>Ringkasan data kurir yang terdaftar.</p>
            </div>

            <div class="info-item">
                <label>TOTAL KURIR</label>
                <strong>
                    {{ number_format(\App\Models\Kurir::count(), 0, ',', '.') }} kurir
                </strong>
            </div>

            <div class="info-item">
                <label>KURIR AKTIF</label>
                <strong>
                    {{ number_format(\App\Models\Kurir::where('aktif', true)->count(), 0, ',', '.') }}
                    kurir
                </strong>
            </div>

            <div class="info-item">
                <label>KURIR NONAKTIF</label>
                <strong>
                    {{ number_format(\App\Models\Kurir::where('aktif', false)->count(), 0, ',', '.') }}
                    kurir
                </strong>
            </div>

            <div class="info-item">
                <label>HARI / TANGGAL</label>
                <strong>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</strong>
            </div>

            <p class="info-note">
                Informasi diperbarui berdasarkan data kurir yang tersimpan dalam sistem.
            </p>

        </aside>

    </div>

</main>

</body>
</html>

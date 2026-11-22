<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan | Priangan Kilat Express</title>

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

        /* TWO COLUMN */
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

        /* SEARCH */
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

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e0e8f1;
            border-radius: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 540px;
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

        td:nth-child(2) {
            color: #193e65;
            font-weight: bold;
        }

        .action-links {
            display: flex;
            gap: 10px;
        }

        .action-links a {
            color: #2474bc;
            text-decoration: none;
            font-weight: bold;
            font-size: 9px;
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

        /* INFORMATION CARD */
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

        .info-item:last-of-type {
            border-bottom: none;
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

        /* ALERT */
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

        /* PAGINATION */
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

        /* RESPONSIVE */
        @media (max-width: 1100px) {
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
        <a href="{{ route('admin.pelanggan.index') }}" class="active">Pelanggan</a>
        <a href="{{ route('admin.kurir.index') }}">Kurir</a>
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
        <h1>Data Pelanggan</h1>
        <p>Kelola informasi pelanggan yang terdaftar dalam sistem ekspedisi.</p>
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

        <!-- DAFTAR PELANGGAN -->
        <section class="card">

            <div class="card-heading">
                <h2>Daftar Pelanggan</h2>
                <p>Data pelanggan yang tersimpan dalam sistem.</p>
            </div>

            <div class="search-row">

                <form action="{{ route('admin.pelanggan.index') }}"
                      method="GET"
                      class="search-box">

                    <span class="search-icon">⌕</span>

                    <input
                        type="text"
                        name="cari"
                        value="{{ $cari ?? request('cari') }}"
                        placeholder="Cari nama atau nomor telepon..."
                    >
                </form>

                <a href="{{ route('admin.pelanggan.create') }}"
                   class="btn-add">
                    + Tambah Data Pelanggan
                </a>

            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pelanggan</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pelanggans as $index => $pelanggan)

                            <tr>
                                <td>
                                    {{ str_pad($pelanggans->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                                </td>

                                <td>{{ $pelanggan->nama_pelanggan }}</td>

                                <td>{{ $pelanggan->telepon }}</td>

                                <td>{{ $pelanggan->alamat }}</td>

                                <td>
                                    <div class="action-links">

                                        <a href="{{ route('admin.pelanggan.edit', $pelanggan->id) }}">
                                            Lihat
                                        </a>

                                        <a href="{{ route('admin.pelanggan.edit', $pelanggan->id) }}">
                                            Edit
                                        </a>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-data">
                                    Belum ada data pelanggan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            <div class="table-footer">
                Menampilkan {{ $pelanggans->count() }} dari
                {{ $pelanggans->total() }} pelanggan.
            </div>

            <div class="pagination">
                {{ $pelanggans->links() }}
            </div>

        </section>

        <!-- INFORMASI PELANGGAN -->
        <aside class="info-card">

            <div class="info-heading">
                <h2>Informasi Pelanggan</h2>
                <p>Ringkasan data pelanggan terdaftar.</p>
            </div>

            <div class="info-item">
                <label>TOTAL PELANGGAN</label>
                <strong>
                    {{ number_format($pelanggans->total(), 0, ',', '.') }}
                    pelanggan
                </strong>
            </div>

            <div class="info-item">
                <label>HARI / TANGGAL</label>
                <strong>
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </strong>
            </div>

            <div class="info-item">
                <label>KONTAK TERDAFTAR</label>
                <strong>
                    {{ \App\Models\Pelanggan::whereNotNull('telepon')->count() }}
                    nomor telepon
                </strong>
            </div>

            <div class="info-item">
                <label>ALAMAT TERDAFTAR</label>
                <strong>
                    {{ \App\Models\Pelanggan::whereNotNull('alamat')->count() }}
                    alamat
                </strong>
            </div>

            <p class="info-note">
                Informasi diperbarui berdasarkan data yang tersimpan.
            </p>

        </aside>

    </div>

</main>

</body>
</html>

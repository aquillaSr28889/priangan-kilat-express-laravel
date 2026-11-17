<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan - Priangan Kilat Express</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #1d3b60;
        }

        /* NAVBAR SAMA DENGAN DASHBOARD */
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

        .nav-menu a.active {
            background: #194c7a;
            color: white;
            font-weight: bold;
        }

        .nav-menu a:hover {
            background: #194c7a;
            color: white;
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

        /* KONTEN ASLI TETAP DIPERTAHANKAN */
        .main {
            min-height: calc(100vh - 76px);
        }

        .topbar {
            height: 74px;
            background: white;
            padding: 15px 36px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid #e8edf4;
        }

        .topbar h2 {
            font-size: 20px;
            margin-bottom: 6px;
        }

        .breadcrumb {
            color: #8192aa;
            font-size: 11px;
        }

        .admin-name {
            font-size: 13px;
            font-weight: bold;
            padding-top: 5px;
        }

        .content {
            padding: 30px 36px;
        }

        .description {
            color: #8192aa;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .form-card {
            background: white;
            border: 1px solid #e1e8f0;
            border-radius: 11px;
            padding: 25px;
            max-width: 850px;
        }

        .form-card h3 {
            font-size: 15px;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input, textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dce4ee;
            border-radius: 7px;
            font-size: 13px;
            outline: none;
            font-family: Arial, sans-serif;
        }

        input:focus, textarea:focus {
            border-color: #315477;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .error {
            color: #bd3333;
            font-size: 11px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 7px;
            text-decoration: none;
            border: 0;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .btn-primary {
            background: #1b3b60;
            color: white;
        }

        .btn-secondary {
            background: #edf1f6;
            color: #52677f;
        }

        @media(max-width: 1000px) {
            .navbar {
                flex-wrap: wrap;
            }

            .nav-menu {
                order: 3;
                width: 100%;
                overflow-x: auto;
            }
        }

        @media(max-width: 800px) {
            .content {
                padding: 20px 15px;
            }

            .topbar {
                padding: 15px;
            }
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 15px;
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
        }
    </style>
</head>

<body>

<!-- NAVBAR DASHBOARD -->
<header class="navbar">

    <div class="brand">
        <img src="{{ asset('image/logo_pke.png') }}" alt="Logo PKE">

        <div class="brand-text">
            <h3>PRIANGAN KILAT EXPRESS</h3>
            <p>SISTEM INFORMASI EKSPEDISI</p>
        </div>
    </div>

    <nav class="nav-menu">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.paket.index') }}">Paket</a>
        <a href="{{ route('admin.pelanggan.index') }}" class="active">Pelanggan</a>
        <a href="{{ route('admin.kurir.index') }}">Kurir</a>
        <a href="{{ route('admin.penugasan.index') }}">Penugasan</a>
        <a href="{{ route('admin.setoran-cod.index') }}">Setoran COD</a>
    </nav>

    <div class="profile">
        <strong>ADMIN</strong>
        <span>{{ auth()->user()->name ?? 'Administrator' }}</span>
    </div>

</header>

<main class="main">

    <header class="topbar">
        <div>
            <h2>Tambah Data Pelanggan</h2>
            <div class="breadcrumb">
                Beranda / Data Pelanggan / Tambah Data
            </div>
        </div>

        <div class="admin-name">Admin</div>
    </header>

    <section class="content">

        <p class="description">
            Masukkan informasi pelanggan baru ke dalam sistem.
        </p>

        <div class="form-card">

            <h3>Informasi Pelanggan</h3>

            <form action="{{ route('admin.pelanggan.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama_pelanggan">Nama Pelanggan</label>

                    <input
                        type="text"
                        id="nama_pelanggan"
                        name="nama_pelanggan"
                        value="{{ old('nama_pelanggan') }}"
                        placeholder="Masukkan nama lengkap pelanggan"
                        required
                    >

                    @error('nama_pelanggan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="telepon">Nomor Telepon</label>

                    <input
                        type="text"
                        id="telepon"
                        name="telepon"
                        value="{{ old('telepon') }}"
                        placeholder="Contoh: 081234567890"
                        required
                    >

                    @error('telepon')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat Lengkap</label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        placeholder="Masukkan alamat lengkap pelanggan"
                        required
                    >{{ old('alamat') }}</textarea>

                    @error('alamat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">
                        Simpan Data
                    </button>

                    <a
                        href="{{ route('admin.pelanggan.index') }}"
                        class="btn btn-secondary"
                    >
                        Kembali
                    </a>
                </div>

            </form>

        </div>

    </section>

</main>

</body>
</html>

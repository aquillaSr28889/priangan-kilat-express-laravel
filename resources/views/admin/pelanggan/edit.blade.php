<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan - Priangan Kilat Express</title>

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

        /* NAVBAR */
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

        .navbar-account {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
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

        /* KONTEN */
        .container {
            padding: 35px 46px;
            max-width: 1500px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            color: #153b63;
            margin-bottom: 8px;
        }

        .breadcrumb {
            color: #8192aa;
            font-size: 13px;
        }

        .description {
            color: #8192aa;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-card {
            background: white;
            border: 1px solid #e1e8f0;
            border-radius: 13px;
            padding: 30px 32px;
            max-width: 850px;
        }

        .form-card h3 {
            font-size: 19px;
            color: #153b63;
            margin-bottom: 27px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 11px;
            color: #173b60;
        }

        input,
        textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #dce4ee;
            border-radius: 9px;
            font-size: 15px;
            outline: none;
            font-family: Arial, sans-serif;
            color: #111;
        }

        input:focus,
        textarea:focus {
            border-color: #315477;
        }

        textarea {
            min-height: 140px;
            resize: vertical;
        }

        .error {
            color: #bd3333;
            font-size: 12px;
            margin-top: 7px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 15px 30px;
            border-radius: 9px;
            text-decoration: none;
            border: 0;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
        }

        .btn-primary {
            background: #1b3b60;
            color: white;
        }

        .btn-primary:hover {
            background: #244e79;
        }

        .btn-secondary {
            background: #edf1f6;
            color: #52677f;
        }

        .btn-secondary:hover {
            background: #dfe6ef;
        }

        .btn-danger {
            background: #c94343;
            color: white;
        }

        .btn-danger:hover {
            background: #ad3333;
        }

        .delete-section {
            margin-top: 20px;
        }

        /* RESPONSIVE */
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
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px;
            }

            .container {
                padding: 22px 15px;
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

            .page-heading h1 {
                font-size: 21px;
            }

            .form-card {
                padding: 22px 18px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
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

    <!-- KONTEN EDIT PELANGGAN -->
    <main class="container">

        <div class="page-heading">
            <h1>Edit Data Pelanggan</h1>

            <div class="breadcrumb">
                Beranda / Data Pelanggan / Edit Data
            </div>
        </div>

        <p class="description">
            Perbarui informasi pelanggan yang tersimpan dalam sistem.
        </p>

        <div class="form-card">

            <h3>Informasi Pelanggan</h3>

            <!-- FORM UPDATE -->
            <form
                action="{{ route('admin.pelanggan.update', $pelanggan->id) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_pelanggan">Nama Pelanggan</label>

                    <input
                        type="text"
                        id="nama_pelanggan"
                        name="nama_pelanggan"
                        value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}"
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
                        value="{{ old('telepon', $pelanggan->telepon) }}"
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
                        required>{{ old('alamat', $pelanggan->alamat) }}</textarea>

                    @error('alamat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="actions">

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a
                        href="{{ route('admin.pelanggan.index') }}"
                        class="btn btn-secondary"
                    >
                        Kembali
                    </a>

                </div>
            </form>

            <!-- FORM HAPUS PELANGGAN -->
            <div class="delete-section">

                <form
                    action="{{ route('admin.pelanggan.destroy', $pelanggan->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus data pelanggan ini?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Hapus Pelanggan
                    </button>
                </form>

            </div>

        </div>

    </main>

</body>
</html>

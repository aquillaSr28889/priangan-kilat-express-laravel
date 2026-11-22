<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Data CSV - PKE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #edf2f8;
            color: #102f53;
        }

        /* NAVBAR */
        .navbar {
            min-height: 76px;
            background: #0c2d50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 32px;
            gap: 20px;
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
            padding: 12px 13px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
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

        /* KONTEN */
        .main-content {
            padding: 28px 32px 35px;
            max-width: 1700px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h1 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #8a9eb7;
            font-size: 12px;
        }

        .breadcrumb {
            color: #8a9eb7;
            font-size: 11px;
            margin-top: 8px;
        }

        /* NOTIFIKASI */
        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-success {
            background: #e8f7ed;
            color: #216b3a;
            border: 1px solid #ccebd6;
        }

        .alert-error {
            background: #fff0f0;
            color: #a52a2a;
            border: 1px solid #f4d0d0;
        }

        .alert-info {
            background: #eaf3fc;
            color: #245987;
            border: 1px solid #d3e4f5;
        }

        .alert-warning {
            background: #fff5df;
            color: #956515;
            border: 1px solid #f1dfb5;
        }

        .alert h3 {
            font-size: 15px;
            margin-bottom: 10px;
        }

        .alert ul {
            padding-left: 19px;
            margin-top: 7px;
        }

        .result-summary {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        /* GRID IMPORT */
        .import-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-top: 22px;
        }

        /* CARD */
        .import-card {
            background: white;
            border: 1px solid #dce5ef;
            border-radius: 14px;
            padding: 22px;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .card-icon {
            width: 43px;
            height: 43px;
            border-radius: 10px;
            background: #edf4fc;
            color: #245987;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 16px;
        }

        .import-card h2 {
            font-size: 17px;
            color: #173b62;
            margin-bottom: 8px;
        }

        .import-card p {
            color: #8a9eb7;
            font-size: 11px;
            line-height: 1.6;
            min-height: 36px;
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            color: #244365;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            border: 1px solid #dce5ef;
            border-radius: 8px;
            padding: 11px;
            background: #fff;
            color: #536b87;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
        }

        .form-control:focus {
            outline: none;
            border-color: #194c7a;
            box-shadow: 0 0 0 3px rgba(25, 76, 122, .10);
        }

        .file-note {
            color: #91a3b8;
            font-size: 9px;
            margin-top: 8px;
            line-height: 1.5;
        }

        /* BUTTON */
        .btn-import {
            display: block;
            width: 100%;
            margin-top: 18px;
            padding: 12px 16px;
            border: none;
            border-radius: 8px;
            background: #0c2d50;
            color: white;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-import:hover {
            background: #194c7a;
        }

        .btn-import:active {
            transform: scale(.99);
        }

        /* CATATAN */
        .notice {
            margin-top: 20px;
            padding: 15px 18px;
            background: #fff5df;
            border: 1px solid #f1dfb5;
            border-radius: 9px;
            color: #956515;
            font-size: 11px;
            line-height: 1.7;
        }

        .notice strong {
            color: #80540d;
        }

        .back-area {
            margin-top: 20px;
        }

        .btn-back {
            display: inline-block;
            padding: 11px 17px;
            background: white;
            border: 1px solid #dce5ef;
            color: #244365;
            border-radius: 8px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-back:hover {
            background: #edf4fc;
            color: #0c2d50;
        }

        /* RESPONSIVE */
        @media (max-width: 1150px) {
            .navbar {
                flex-wrap: wrap;
            }

            .nav-menu {
                order: 3;
                width: 100%;
                overflow-x: auto;
            }

            .import-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .import-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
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

            .main-content {
                padding: 20px 13px;
            }

            .page-heading h1 {
                font-size: 22px;
            }

            .import-card {
                padding: 17px;
            }

            .result-summary {
                gap: 10px;
                flex-direction: column;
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
        <a href="{{ route('admin.paket.index') }}" class="active">Paket</a>
        <a href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
        <a href="{{ route('admin.kurir.index') }}">Kurir</a>
        <a href="{{ route('admin.penugasan.index') }}">Penugasan</a>
        <a href="{{ route('admin.penugasan.index') }}#setoran-cod">Setoran COD</a>
    </nav>

    <div class="profile">
        <strong>ADMIN</strong>
        <span>{{ auth()->user()->name ?? 'Administrator' }}</span>
    </div>

</header>

<main class="main-content">

    <!-- JUDUL -->
    <div class="page-heading">
        <h1>Import Data CSV</h1>

        <p>
            Impor data awal kurir, pelanggan, dan paket historis ke dalam sistem.
        </p>

        <div class="breadcrumb">
            Beranda / Paket / Import CSV
        </div>
    </div>

    <!-- NOTIFIKASI SUKSES -->
    @if(session('success'))
        <div class="alert alert-success">
            <strong>{{ session('success') }}</strong>
        </div>
    @endif

    <!-- NOTIFIKASI ERROR -->
    @if($errors->any())
        <div class="alert alert-error">
            <strong>Import belum dapat diproses:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- HASIL IMPORT -->
    @if(session('import_result'))
        @php($result = session('import_result'))

        <div class="alert alert-info">

            <h3>{{ $result['judul'] }}</h3>

            <div class="result-summary">
                <div>
                    Berhasil diimpor:
                    <strong>{{ $result['berhasil'] }}</strong>
                </div>

                <div>
                    Data duplikat dilewati:
                    <strong>{{ $result['duplikat'] }}</strong>
                </div>

                <div>
                    Data gagal:
                    <strong>{{ count($result['gagal']) }}</strong>
                </div>
            </div>

            @if(count($result['gagal']))
                <hr style="border:0;border-top:1px solid #cbdced;margin:13px 0;">

                <strong>Rincian data yang perlu diperiksa:</strong>

                <ul>
                    @foreach($result['gagal'] as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            @endif

        </div>
    @endif

    <!-- KARTU IMPORT -->
    <section class="import-grid">

        <!-- IMPORT KURIR -->
        <div class="import-card">

            <div class="card-icon">
                K
            </div>

            <h2>Import Data Kurir</h2>

            <p>
                Masukkan file kurir.csv untuk menambahkan data kurir ke dalam sistem.
            </p>

            <form action="{{ route('admin.import.kurir') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <label class="form-label">
                    Pilih File CSV
                </label>

                <input
                    type="file"
                    name="file"
                    class="form-control"
                    accept=".csv,.txt"
                    required
                >

                <div class="file-note">
                    Format file yang didukung: CSV atau TXT. Maksimal 5 MB.
                </div>

                <button type="submit" class="btn-import">
                    Import Kurir
                </button>

            </form>

        </div>

        <!-- IMPORT PELANGGAN -->
        <div class="import-card">

            <div class="card-icon">
                P
            </div>

            <h2>Import Data Pelanggan</h2>

            <p>
                Masukkan file pelanggan.csv untuk menambahkan data pelanggan ke dalam sistem.
            </p>

            <form action="{{ route('admin.import.pelanggan') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <label class="form-label">
                    Pilih File CSV
                </label>

                <input
                    type="file"
                    name="file"
                    class="form-control"
                    accept=".csv,.txt"
                    required
                >

                <div class="file-note">
                    Format file yang didukung: CSV atau TXT. Maksimal 5 MB.
                </div>

                <button type="submit" class="btn-import">
                    Import Pelanggan
                </button>

            </form>

        </div>

        <!-- IMPORT PAKET HISTORIS -->
        <div class="import-card">

            <div class="card-icon">
                PK
            </div>

            <h2>Import Paket Historis</h2>

            <p>
                Masukkan file paket_historis.csv untuk mengimpor data paket dan riwayat pengiriman.
            </p>

            <form action="{{ route('admin.import.paket') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <label class="form-label">
                    Pilih File CSV
                </label>

                <input
                    type="file"
                    name="file"
                    class="form-control"
                    accept=".csv,.txt"
                    required
                >

                <div class="file-note">
                    Format file yang didukung: CSV atau TXT. Maksimal 5 MB.
                </div>

                <button type="submit" class="btn-import">
                    Import Paket
                </button>

            </form>

        </div>

    </section>

    <!-- PERHATIAN -->
    <div class="notice">
        <strong>Perhatian:</strong>
        Data duplikat akan dilewati. Data yang tidak lengkap atau tidak valid
        akan dilaporkan agar dapat diperiksa. Pastikan format dan isi file CSV
        sudah sesuai sebelum melakukan import.
    </div>

    <!-- KEMBALI -->
    <div class="back-area">
        <a href="{{ route('admin.paket.index') }}" class="btn-back">
            ← Kembali ke Data Paket
        </a>
    </div>

</main>

</body>
</html>

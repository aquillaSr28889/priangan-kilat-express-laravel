<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Data - Priangan Kilat Express</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
            color: #263247;
        }
        .navbar {
            background: #172b4d;
        }
        .navbar-brand, .nav-link {
            color: white !important;
        }
        .page-title {
            font-weight: 700;
            color: #172b4d;
        }
        .import-card {
            background: white;
            border: 1px solid #e5e9f0;
            border-radius: 12px;
            padding: 24px;
            height: 100%;
        }
        .import-card h5 {
            font-weight: 700;
            color: #172b4d;
        }
        .btn-import {
            background: #172b4d;
            color: white;
        }
        .btn-import:hover {
            background: #263f69;
            color: white;
        }
        .form-control {
            padding: 11px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            PRIANGAN KILAT EXPRESS
        </a>

        <button class="navbar-toggler bg-light" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('admin.paket.index') }}">Paket</a>
                <a class="nav-link" href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
                <a class="nav-link" href="{{ route('admin.kurir.index') }}">Kurir</a>
                <a class="nav-link" href="{{ route('admin.penugasan.index') }}">Penugasan</a>
                <a class="nav-link active fw-bold" href="{{ route('admin.import.index') }}">Import CSV</a>

                <form action="{{ route('logout') }}" method="POST" class="ms-lg-3">
                    @csrf
                    <button class="btn btn-sm btn-outline-light mt-1" type="submit">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="container py-4">

    <div class="mb-4">
        <h3 class="page-title">Import Data CSV</h3>
        <p class="text-muted">
            Import data awal kurir, pelanggan, dan paket historis ke sistem.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Import belum dapat diproses:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('import_result'))
        @php($result = session('import_result'))

        <div class="alert alert-info">
            <h5 class="fw-bold">{{ $result['judul'] }}</h5>

            <div>Berhasil diimpor: <strong>{{ $result['berhasil'] }}</strong></div>
            <div>Data duplikat dilewati: <strong>{{ $result['duplikat'] }}</strong></div>
            <div>Data gagal: <strong>{{ count($result['gagal']) }}</strong></div>

            @if(count($result['gagal']))
                <hr>
                <strong>Rincian data yang dilewati:</strong>
                <ul class="mt-2 mb-0">
                    @foreach($result['gagal'] as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    <div class="row g-4">

        {{-- IMPORT KURIR --}}
        <div class="col-md-4">
            <div class="import-card">
                <h5>Import Data Kurir</h5>
                <p class="text-muted small">
                    Masukkan file kurir.csv untuk menambahkan data kurir.
                </p>

                <form action="{{ route('admin.import.kurir') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    <label class="form-label fw-semibold">Pilih File CSV</label>
                    <input type="file" name="file" class="form-control"
                        accept=".csv,.txt" required>

                    <button type="submit" class="btn btn-import w-100 mt-3">
                        Import Kurir
                    </button>
                </form>
            </div>
        </div>

        {{-- IMPORT PELANGGAN --}}
        <div class="col-md-4">
            <div class="import-card">
                <h5>Import Data Pelanggan</h5>
                <p class="text-muted small">
                    Masukkan file pelanggan.csv untuk menambahkan data pelanggan.
                </p>

                <form action="{{ route('admin.import.pelanggan') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    <label class="form-label fw-semibold">Pilih File CSV</label>
                    <input type="file" name="file" class="form-control"
                        accept=".csv,.txt" required>

                    <button type="submit" class="btn btn-import w-100 mt-3">
                        Import Pelanggan
                    </button>
                </form>
            </div>
        </div>

        {{-- IMPORT PAKET --}}
        <div class="col-md-4">
            <div class="import-card">
                <h5>Import Paket Historis</h5>
                <p class="text-muted small">
                    Masukkan file paket_historis.csv untuk mengimpor riwayat pengiriman.
                </p>

                <form action="{{ route('admin.import.paket') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    <label class="form-label fw-semibold">Pilih File CSV</label>
                    <input type="file" name="file" class="form-control"
                        accept=".csv,.txt" required>

                    <button type="submit" class="btn btn-import w-100 mt-3">
                        Import Paket
                    </button>
                </form>
            </div>
        </div>

    </div>

    <div class="alert alert-warning mt-4">
        <strong>Perhatian:</strong>
        Data duplikat akan dilewati. Data yang tidak lengkap atau tidak valid
        akan dilaporkan agar dapat diperiksa sebelum dimasukkan ke sistem.
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

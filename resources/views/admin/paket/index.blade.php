<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Paket - PKE</title>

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
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .page-heading h1 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #8a9eb7;
            font-size: 12px;
        }

        /* TOMBOL AKSI */
        .page-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-import-link {
            background: #ffffff;
            color: #0c2d50;
            border: 1px solid #cbd8e6;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-import-link:hover {
            background: #edf4fc;
            border-color: #194c7a;
            color: #0c2d50;
        }

        .btn-add {
            background: #0c2d50;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-add:hover {
            background: #194c7a;
        }

        /* TOMBOL PROSES TRANSIT */
        .btn-transit {
            display: inline-block;
            background: #0c2d50;
            color: #ffffff;
            border: none;
            padding: 8px 11px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
            cursor: pointer;
            transition: .2s;
        }

        .btn-transit:hover {
            background: #194c7a;
        }

        /* NOTIFIKASI */
        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 17px;
            font-size: 12px;
        }

        .alert-success {
            background: #e8f7ed;
            color: #216b3a;
        }

        .alert-error {
            background: #fff0f0;
            color: #a52a2a;
        }

        /* TABEL DATA PAKET */
        .card {
            background: white;
            border: 1px solid #dce5ef;
            border-radius: 14px;
            padding: 22px;
            width: 100%;
            min-width: 0;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px;
        }

        .card-header h2 {
            font-size: 17px;
        }

        .card-header p {
            color: #91a3b8;
            font-size: 11px;
            margin-top: 5px;
        }

        .count-badge {
            background: #edf4fc;
            color: #245987;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        /* FILTER TANGGAL */
        .filter-tanggal {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            padding: 15px;
            margin-bottom: 18px;
            background: #f7f9fc;
            border: 1px solid #e2eaf3;
            border-radius: 10px;
        }

        .filter-form {
            display: flex;
            align-items: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .filter-group label {
            color: #536b87;
            font-size: 11px;
            font-weight: bold;
        }

        .filter-group input {
            min-width: 190px;
            padding: 10px 12px;
            border: 1px solid #cbd8e6;
            border-radius: 7px;
            background: white;
            color: #244365;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            outline: none;
        }

        .filter-group input:focus {
            border-color: #347ebc;
        }

        .btn-filter {
            border: none;
            background: #0c2d50;
            color: white;
            padding: 11px 17px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-filter:hover {
            background: #194c7a;
        }

        .btn-today {
            display: inline-block;
            background: white;
            color: #0c2d50;
            border: 1px solid #cbd8e6;
            padding: 10px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn-today:hover {
            background: #edf4fc;
        }

        .filter-description {
            color: #8296ae;
            font-size: 10px;
            align-self: center;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1150px;
        }

        thead {
            background: #f3f6fa;
        }

        th {
            color: #71849c;
            font-size: 11px;
            font-weight: bold;
            text-align: left;
            padding: 14px 11px;
            white-space: nowrap;
        }

        td {
            padding: 15px 11px;
            border-bottom: 1px solid #edf1f5;
            font-size: 11px;
            color: #536b87;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f8fafd;
        }

        .resi {
            color: #173b67;
            font-weight: bold;
            white-space: nowrap;
        }

        .nama {
            color: #244365;
            font-weight: bold;
        }

        .date-text {
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-diterima,
        .status-transit,
        .status-dikirim,
        .status-dalam-proses {
            background: #e3f0ff;
            color: #2366a3;
        }

        .status-terkirim {
            background: #dcf7e5;
            color: #237a42;
        }

        .status-retur,
        .status-gagal-kirim {
            background: #ffe4e4;
            color: #b43c3c;
        }

        .status-menunggu-penugasan {
            background: #fff2d6;
            color: #9b6a13;
        }

        .status-default {
            background: #edf1f5;
            color: #64748b;
        }

        .layanan {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 15px;
            background: #edf4fc;
            color: #27669c;
            font-size: 9px;
        }

        .layanan-express {
            background: #fff0dc;
            color: #b96b18;
        }

        .empty-data {
            padding: 35px 15px;
            text-align: center;
            color: #8a9eb7;
            font-size: 12px;
        }

        /* PAGINATION */
        .pagination-area {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 20px;
            font-size: 11px;
            color: #8296ae;
        }

        .pagination {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .pagination a,
        .pagination span {
            text-decoration: none;
            border: 1px solid #dce5ef;
            padding: 7px 10px;
            border-radius: 6px;
            color: #244365;
            font-size: 11px;
        }

        .pagination .active {
            background: #0c2d50;
            color: white;
            border-color: #0c2d50;
        }

        .pagination .disabled {
            color: #b5c1cf;
            pointer-events: none;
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

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-actions {
                width: 100%;
            }

            .page-actions a {
                flex: 1;
                text-align: center;
            }

            .card {
                padding: 14px;
            }

            .filter-tanggal {
                align-items: stretch;
            }

            .filter-form {
                width: 100%;
            }

            .filter-group {
                width: 100%;
            }

            .filter-group input {
                width: 100%;
            }

            .filter-form .btn-filter,
            .btn-today {
                text-align: center;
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

    <div class="page-heading">
        <div>
            <h1>Paket</h1>
            <p>Beranda / Paket</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('admin.import.index') }}" class="btn-import-link">
                Import CSV
            </a>

            <a href="{{ route('admin.paket.create') }}" class="btn-add">
                + Input Paket
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            <strong>{{ session('success') }}</strong>

            @if (session('nomor_resi'))
                <br>Nomor Resi: {{ session('nomor_resi') }}
            @endif
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Data belum dapat diproses:</strong>
            <ul style="padding-left:18px;margin-top:7px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="card">

        <div class="card-header">
            <div>
                <h2>Data Paket</h2>
                <p>
                    Daftar paket berdasarkan tanggal masuk yang dipilih.
                </p>
            </div>

            <span class="count-badge">
                {{ $pakets->total() }} Paket
            </span>
        </div>

        <!-- FILTER TANGGAL -->
        <div class="filter-tanggal">

            <form
                action="{{ route('admin.paket.index') }}"
                method="GET"
                class="filter-form"
            >

                <div class="filter-group">
                    <label for="tanggal">Pilih Tanggal Paket</label>

                    <input
                        type="date"
                        name="tanggal"
                        id="tanggal"
                        value="{{ $tanggal }}"
                        required
                    >
                </div>

                <button type="submit" class="btn-filter">
                    Tampilkan
                </button>

                <a
                    href="{{ route('admin.paket.index') }}"
                    class="btn-today"
                >
                    Hari Ini
                </a>

            </form>

            <span class="filter-description">
                Menampilkan paket tanggal
                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
            </span>

        </div>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>No. Resi</th>
                        <th>Pengirim</th>
                        <th>Penerima</th>
                        <th>Telepon Penerima</th>
                        <th>Kota Tujuan</th>
                        <th>Berat</th>
                        <th>Layanan</th>
                        <th>Kurir</th>
                        <th>COD</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pakets as $index => $paket)

                        @php
                            $statusClass = strtolower(
                                str_replace(' ', '-', $paket->status)
                            );

                            $layananClass = strtolower($paket->jenis_layanan);
                        @endphp

                        <tr>
                            <td>
                                {{ $pakets->firstItem() + $index }}
                            </td>

                            <td class="date-text">
                                {{ $paket->created_at
                                    ? $paket->created_at->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td class="resi">
                                {{ $paket->nomor_resi }}
                            </td>

                            <td class="nama">
                                {{ $paket->nama_pengirim }}
                            </td>

                            <td class="nama">
                                {{ $paket->nama_penerima }}
                            </td>

                            <td>
                                {{ $paket->telepon_penerima }}
                            </td>

                            <td>
                                {{ $paket->kota_tujuan }}
                                <br>
                                <small>Zona {{ $paket->zona }}</small>
                            </td>

                            <td>
                                @if ($paket->berat !== null)
                                    {{ number_format((float) $paket->berat, 2, ',', '.') }} kg
                                @else
                                    <span style="color:#d97706;font-weight:bold;">
                                        Perlu verifikasi
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="layanan layanan-{{ $layananClass }}">
                                    {{ $paket->jenis_layanan }}
                                </span>
                            </td>

                            <td>
                                {{ $paket->kurir?->kode_kurir ?? '-' }}
                            </td>

                            <td>
                                Rp{{ number_format((float) $paket->nominal_cod, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status status-{{ $statusClass }}">
                                    {{ $paket->status }}
                                </span>
                            </td>

                            <td>
                                @if ($paket->status === 'Diterima')
                                    <form
                                        action="{{ route('admin.paket.transit', $paket->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah paket {{ $paket->nomor_resi }} akan diproses ke status Transit?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-transit">
                                            Proses ke Transit
                                        </button>
                                    </form>
                                @else
                                    <span style="color:#91a3b8;">-</span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="13" class="empty-data">
                                Belum ada paket yang masuk pada tanggal
                                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="pagination-area">

            <span>
                Menampilkan
                {{ $pakets->firstItem() ?? 0 }}
                -
                {{ $pakets->lastItem() ?? 0 }}
                dari {{ $pakets->total() }} data paket
            </span>

            <div class="pagination">

                @if ($pakets->onFirstPage())
                    <span class="disabled">‹</span>
                @else
                    <a href="{{ $pakets->previousPageUrl() }}">‹</a>
                @endif

                @foreach ($pakets->getUrlRange(
                    max(1, $pakets->currentPage() - 2),
                    min($pakets->lastPage(), $pakets->currentPage() + 2)
                ) as $page => $url)

                    @if ($page == $pakets->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif

                @endforeach

                @if ($pakets->hasMorePages())
                    <a href="{{ $pakets->nextPageUrl() }}">›</a>
                @else
                    <span class="disabled">›</span>
                @endif

            </div>
        </div>

    </section>

</main>

</body>
</html>

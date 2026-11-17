<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Manajer | PKE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3f9;
            color: #12345a;
        }

        /* NAVBAR */
        .navbar-pke {
            min-height: 88px;
            background: #0d2b50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 4%;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .brand img {
            width: 95px;
            height: 50px;
            object-fit: contain;
        }

        .brand-name {
            color: #f5a623;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .2px;
            white-space: nowrap;
        }

        .brand-sub {
            display: block;
            color: #d8e5f4;
            font-size: 9px;
            margin-top: 4px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links a {
            color: #dce7f5;
            text-decoration: none;
            font-size: 12px;
            padding: 11px 19px;
            border-radius: 8px;
            transition: .2s;
            white-space: nowrap;
        }

        .nav-links a.active,
        .nav-links a:hover {
            background: #204c78;
            color: white;
        }

        .account {
            background: #204c78;
            color: white;
            padding: 10px 18px;
            border-radius: 9px;
            text-align: center;
            font-size: 10px;
            flex-shrink: 0;
        }

        .account small {
            display: block;
            color: #c7d8eb;
            margin-top: 3px;
            font-size: 9px;
        }

        /* KONTEN */
        .main-content {
            padding: 23px 4% 35px;
        }

        .page-title {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .page-subtitle {
            font-size: 11px;
            color: #8da2bc;
            margin-bottom: 20px;
        }

        /* FILTER */
        .filter-card {
            background: white;
            border: 1px solid #dce6f2;
            border-radius: 12px;
            padding: 17px;
            margin-bottom: 15px;
        }

        .filter-title {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .filter-label {
            display: block;
            font-size: 9px;
            color: #8297b0;
            margin-bottom: 5px;
        }

        .filter-input {
            width: 100%;
            height: 36px;
            border: 1px solid #dce6f2;
            border-radius: 7px;
            padding: 7px 10px;
            color: #173b63;
            font-size: 10px;
        }

        .filter-btn {
            height: 36px;
            background: #0d2d50;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 0 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .filter-btn:hover {
            background: #204c78;
            color: white;
        }

        .reset-btn {
            height: 36px;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            background: #edf2f8;
            color: #34516f;
            border-radius: 7px;
            padding: 0 15px;
            font-size: 10px;
        }

        /* KARTU STATISTIK */
        .stat-card {
            background: white;
            border: 1px solid #dce6f2;
            border-radius: 12px;
            padding: 14px;
            min-height: 91px;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 13px;
            bottom: 13px;
            width: 4px;
            border-radius: 5px;
            background: var(--accent);
        }

        .stat-label {
            font-size: 10px;
            color: #8298b1;
        }

        .stat-value {
            font-size: 21px;
            font-weight: 800;
            color: #17375e;
            margin: 4px 0;
            overflow-wrap: anywhere;
        }

        .stat-note {
            font-size: 8px;
            color: #9aabc0;
        }

        /* PANEL */
        .report-card {
            background: white;
            border: 1px solid #dce6f2;
            border-radius: 12px;
            padding: 17px;
            height: 100%;
        }

        .section-title {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        /* GRAFIK PENDAPATAN ZONA */
        .zone-item {
            margin-bottom: 17px;
        }

        .zone-heading {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .zone-heading span:last-child {
            white-space: nowrap;
        }

        .zone-progress {
            height: 7px;
            background: #e8eff7;
            border-radius: 20px;
            overflow: hidden;
        }

        .zone-progress-bar {
            height: 100%;
            background: #3486df;
            border-radius: 20px;
        }

        /* TABEL */
        .table {
            font-size: 10px;
            color: #34516f;
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            background: #f3f7fb;
            color: #8297b0;
            font-size: 9px;
            font-weight: 700;
            border-bottom: 1px solid #e2eaf3;
            padding: 11px 9px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 11px 9px;
            border-color: #edf1f6;
        }

        .table-responsive {
            border-radius: 8px;
        }

        .badge-status {
            display: inline-block;
            background: #e8f2ff;
            color: #2873bd;
            padding: 5px 8px;
            border-radius: 5px;
            font-size: 9px;
        }

        .empty-data {
            text-align: center;
            color: #91a5bd;
            padding: 20px !important;
        }

        .alert {
            font-size: 11px;
            padding: 10px 14px;
        }

        /* RESPONSIVE */
        @media(max-width: 900px) {
            .navbar-pke {
                flex-wrap: wrap;
                gap: 12px;
            }

            .nav-links {
                order: 3;
                width: 100%;
                justify-content: center;
            }
        }

        @media(max-width: 600px) {
            .main-content {
                padding: 20px 15px;
            }

            .navbar-pke {
                padding: 12px 15px;
            }

            .brand img {
                width: 70px;
                height: 42px;
            }

            .brand-name {
                font-size: 10px;
            }

            .nav-links {
                justify-content: flex-start;
                overflow-x: auto;
            }

            .nav-links a {
                padding: 9px 13px;
            }

            .page-title {
                font-size: 21px;
            }

            .stat-value {
                font-size: 19px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar-pke">

    <div class="brand">
        <img src="{{ asset('image/logo_pke.png') }}" alt="Logo PKE">

        <div>
            <div class="brand-name">
                PRIANGAN KILAT EXPRESS
            </div>

            <div class="brand-sub">
                SISTEM INFORMASI EKSPEDISI
            </div>
        </div>
    </div>

    <div class="nav-links">
        <a href="{{ route('manajer.dashboard') }}">
            Dashboard
        </a>

        <a href="{{ route('manajer.tarif.index') }}">
            Tarif
        </a>

        <a href="{{ route('manajer.laporan.index') }}" class="active">
            Laporan
        </a>
    </div>

    <div class="account">
        MANAJER
        <small>Akun aktif</small>
    </div>

</nav>

<main class="main-content">

    <h1 class="page-title">
        Laporan Pengiriman &amp; Pendapatan
    </h1>

    <p class="page-subtitle">
        Laporan hanya dapat diakses oleh Manajer.
    </p>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- FILTER PERIODE -->
    <form method="GET"
          action="{{ route('manajer.laporan.index') }}"
          class="filter-card">

        <div class="filter-title">
            Filter periode laporan
        </div>

        <div class="row g-3 align-items-end">

            <div class="col-12 col-md-3">
                <label class="filter-label">Tanggal awal</label>

                <input
                    type="date"
                    name="mulai"
                    class="filter-input"
                    value="{{ $mulai }}"
                >
            </div>

            <div class="col-12 col-md-3">
                <label class="filter-label">Tanggal akhir</label>

                <input
                    type="date"
                    name="sampai"
                    class="filter-input"
                    value="{{ $sampai }}"
                >
            </div>

            <div class="col-12 col-md-3">
                <button type="submit" class="filter-btn">
                    Terapkan Filter
                </button>

                <a href="{{ route('manajer.laporan.index') }}"
                   class="reset-btn">
                    Reset
                </a>
            </div>

        </div>
    </form>

    <!-- KARTU STATISTIK -->
    <div class="row g-3 mb-3">

        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card" style="--accent:#3987ed">

                <div class="stat-label">
                    Total Paket Masuk
                </div>

                <div class="stat-value">
                    {{ number_format($totalPaket) }}
                </div>

                <div class="stat-note">
                    Berdasarkan tanggal masuk
                </div>

            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card" style="--accent:#159b69">

                <div class="stat-label">
                    Pendapatan Ongkir
                </div>

                <div class="stat-value">
                    Rp {{ number_format($totalOngkir, 0, ',', '.') }}
                </div>

                <div class="stat-note">
                    Total ongkir pada periode ini
                </div>

            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card" style="--accent:#e6a02c">

                <div class="stat-label">
                    Pendapatan COD
                </div>

                <div class="stat-value">
                    Rp {{ number_format($pendapatanCOD, 0, ',', '.') }}
                </div>

                <div class="stat-note">
                    Biaya layanan COD 2% (min. Rp2.000)
                </div>

            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card" style="--accent:#d94f60">

                <div class="stat-label">
                    COD Belum Disetor
                </div>

                <div class="stat-value">
                    Rp {{ number_format($codBelumDisetor, 0, ',', '.') }}
                </div>

                <div class="stat-note">
                    Total paket terkirim belum disetor
                </div>

            </div>
        </div>

    </div>

    <!-- PENDAPATAN ZONA DAN REKAP COD -->
    <div class="row g-3 mb-3">

        <div class="col-12 col-lg-6">
            <section class="report-card">

                <h5 class="section-title">
                    Pendapatan per zona
                </h5>

                @php
                    $maksPendapatan = $rekapZona->max('total_ongkir') ?: 1;
                @endphp

                @forelse($rekapZona as $zona)

                    @php
                        $persentase = ($zona->total_ongkir / $maksPendapatan) * 100;
                    @endphp

                    <div class="zone-item">

                        <div class="zone-heading">
                            <span>
                                Zona {{ $zona->zona }}
                            </span>

                            <span>
                                Rp {{ number_format($zona->total_ongkir, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="zone-progress">
                            <div
                                class="zone-progress-bar"
                                style="width: {{ $persentase }}%">
                            </div>
                        </div>

                    </div>

                @empty

                    <div class="empty-data">
                        Belum ada data pendapatan per zona.
                    </div>

                @endforelse

            </section>
        </div>

        <div class="col-12 col-lg-6">
            <section class="report-card">

                <h5 class="section-title">
                    Rekap COD per kurir
                </h5>

                <div class="table-responsive">
                    <table class="table">

                        <thead>
                            <tr>
                                <th>Kurir</th>
                                <th>Belum Disetor</th>
                                <th>Sudah Disetor</th>
                            </tr>
                        </thead>

                        <!-- TABEL REKAP COD YANG SUDAH DIPERBAIKI -->
                        <tbody>
                            @forelse($rekapCODKurir as $kurir)

                                <tr>
                                    <td>
                                        {{ $kurir->nama_kurir }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($kurir->belum_disetor, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($kurir->sudah_disetor, 0, ',', '.') }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="empty-data">
                                        Belum ada aktivitas COD pada periode ini.
                                    </td>
                                </tr>

                            @endforelse
                        </tbody>

                    </table>
                </div>

            </section>
        </div>

    </div>

    <!-- DATA PENGIRIMAN -->
    <section class="report-card mb-3">

        <h5 class="section-title">
            Data Pengiriman
        </h5>

        <div class="table-responsive">
            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>No. Resi</th>
                        <th>Penerima</th>
                        <th>Kota Tujuan</th>
                        <th>Status</th>
                        <th>Ongkir</th>
                        <th>Total Bayar</th>
                        <th>Tanggal Masuk</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($paket as $item)

                        <tr>
                            <td>{{ $item->nomor_resi }}</td>

                            <td>{{ $item->nama_penerima }}</td>

                            <td>{{ $item->kota_tujuan }}</td>

                            <td>
                                <span class="badge-status">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>
                                Rp {{ number_format($item->ongkir, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $item->created_at?->format('d-m-Y') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-data">
                                Tidak ada data paket pada periode ini.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

    </section>

    <!-- RIWAYAT SETORAN COD -->
    <section class="report-card">

        <h5 class="section-title">
            Riwayat Setoran COD
        </h5>

        <div class="table-responsive">
            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>No. Resi</th>
                        <th>Kurir</th>
                        <th>Nominal Setor</th>
                        <th>Tanggal Setor</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($setoranCOD as $setoran)

                        <tr>
                            <td>
                                {{ $setoran->paket?->nomor_resi ?? '-' }}
                            </td>

                            <td>
                                {{ $setoran->kurir?->nama_kurir ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($setoran->nominal_setor, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $setoran->tanggal_setor?->format('d-m-Y H:i') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="empty-data">
                                Belum ada setoran COD pada periode ini.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

    </section>

</main>

</body>
</html>

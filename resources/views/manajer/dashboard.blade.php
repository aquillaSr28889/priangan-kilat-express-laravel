<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Manajer | PKE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #eef3f9;
            color: #15365d;
            font-family: Arial, sans-serif;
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
            color: white;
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

        /* TOMBOL KELUAR */
        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            border: 1px solid #e46b72;
            background: transparent;
            color: white;
            border-radius: 9px;
            padding: 10px 15px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
        }

        .logout-btn:hover {
            background: #c94350;
            border-color: #c94350;
        }

        /* KONTEN UTAMA */
        .main-content {
            padding: 23px 4% 32px;
        }

        .page-title {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #8193aa;
            font-size: 12px;
            margin-bottom: 18px;
        }

        /* KARTU STATISTIK */
        .stat-card {
            background: white;
            border: 1px solid #dce6f0;
            border-radius: 14px;
            padding: 15px;
            min-height: 105px;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 15px;
            bottom: 15px;
            width: 4px;
            border-radius: 5px;
            background: var(--accent);
        }

        .stat-label {
            font-size: 12px;
            color: #8294aa;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 800;
            color: #17375e;
            margin: 7px 0;
            overflow-wrap: anywhere;
        }

        .stat-note {
            font-size: 11px;
            color: #9aabc0;
        }

        /* PANEL RINGKASAN */
        .panel {
            background: white;
            border: 1px solid #dce6f0;
            border-radius: 14px;
            padding: 18px;
            height: 100%;
        }

        .panel-title {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .panel-subtitle {
            font-size: 11px;
            color: #91a1b5;
            margin-bottom: 19px;
        }

        .status-item {
            margin-bottom: 15px;
        }

        .status-heading {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .progress {
            height: 7px;
            background: #e9eff6;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-bar {
            border-radius: 20px;
        }

        /* PANEL AKSES MANAJER */
        .access-panel {
            background: #10345d;
            color: white;
            border-radius: 14px;
            padding: 18px;
            height: 100%;
        }

        .access-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #194875;
            color: white;
            text-decoration: none;
            border: 1px solid #28567f;
            border-radius: 10px;
            padding: 14px;
            margin-top: 12px;
            transition: .2s;
        }

        .access-link:hover {
            background: #235987;
            color: white;
            transform: translateY(-2px);
        }

        .access-link strong {
            display: block;
            font-size: 12px;
        }

        .access-link small {
            display: block;
            color: #b5c9dd;
            font-size: 11px;
            margin-top: 4px;
        }

        .access-arrow {
            font-size: 20px;
            color: #f3a32b;
        }

        .footer-note {
            font-size: 10px;
            color: #a9bfd5;
            margin-top: 20px;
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

            .navbar-actions {
                margin-left: auto;
            }

            .main-content {
                padding: 20px 4%;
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
                white-space: nowrap;
            }

            .navbar-actions {
                gap: 6px;
            }

            .account {
                padding: 8px 12px;
            }

            .logout-btn {
                padding: 8px 11px;
            }

            .page-title {
                font-size: 21px;
            }

            .stat-value {
                font-size: 23px;
            }

            .panel,
            .access-panel {
                padding: 15px;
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
        <a href="{{ route('manajer.dashboard') }}" class="active">
            Dashboard
        </a>

        <a href="{{ route('manajer.tarif.index') }}">
            Tarif
        </a>

        <a href="{{ route('manajer.laporan.index') }}">
            Laporan
        </a>
    </div>

    <!-- AKUN DAN TOMBOL KELUAR -->
    <div class="navbar-actions">

        <div class="account">
            MANAJER
            <small>Akun aktif</small>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf

            <button
                type="submit"
                class="logout-btn"
                onclick="return confirm('Yakin ingin keluar dari akun Manajer?')"
            >
                Keluar
            </button>
        </form>

    </div>

</nav>

<main class="main-content">

    <h1 class="page-title">
        Dashboard Manajer
    </h1>

    <p class="subtitle">
        Pantau kinerja pengiriman, pendapatan, dan setoran COD.
    </p>

    @php
        $totalPaket = $totalPaket ?? 0;
        $paketDikirim = $paketDikirim ?? 0;
        $totalPendapatan = $totalPendapatan ?? 0;
        $codBelumDisetor = $codBelumDisetor ?? 0;
        $statusPengiriman = $statusPengiriman ?? [];
    @endphp

    <!-- KARTU STATISTIK -->
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card" style="--accent:#3987ed">
                <div class="stat-label">Paket Masuk</div>

                <div class="stat-value">
                    {{ number_format($totalPaket) }}
                </div>

                <div class="stat-note">
                    Total paket tercatat
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card" style="--accent:#e99a24">
                <div class="stat-label">Dalam Pengiriman</div>

                <div class="stat-value">
                    {{ number_format($paketDikirim) }}
                </div>

                <div class="stat-note">
                    Status transit dan dikirim
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card" style="--accent:#169b69">
                <div class="stat-label">Pendapatan Pengiriman</div>

                <div class="stat-value" style="font-size:20px">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>

                <div class="stat-note">
                    Ongkir dan biaya COD tercatat
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="stat-card" style="--accent:#dc5360">
                <div class="stat-label">COD Belum Disetor</div>

                <div class="stat-value" style="font-size:20px">
                    Rp {{ number_format($codBelumDisetor, 0, ',', '.') }}
                </div>

                <div class="stat-note">
                    Total COD yang belum disetor
                </div>
            </div>
        </div>

    </div>

    <!-- RINGKASAN DAN AKSES -->
    <div class="row g-3">

        <div class="col-12 col-lg-8">
            <section class="panel">

                <h5 class="panel-title">
                    Ringkasan Pengiriman
                </h5>

                <p class="panel-subtitle">
                    Jumlah paket berdasarkan status saat ini.
                </p>

                @php
                    $warnaStatus = [
                        'Diterima' => '#3987ed',
                        'Transit' => '#dc8c1d',
                        'Dikirim' => '#174c7c',
                        'Terkirim' => '#15946a',
                        'Gagal Kirim' => '#d34e5c',
                        'Retur' => '#8b5cf6',
                    ];
                @endphp

                @foreach($statusPengiriman as $status => $jumlah)

                    @php
                        $persentase = $totalPaket > 0
                            ? min(100, ($jumlah / $totalPaket) * 100)
                            : 0;
                    @endphp

                    <div class="status-item">

                        <div class="status-heading">
                            <span>{{ $status }}</span>
                            <span>{{ number_format($jumlah) }}</span>
                        </div>

                        <div class="progress">
                            <div
                                class="progress-bar"
                                style="
                                    width: {{ $persentase }}%;
                                    background: {{ $warnaStatus[$status] ?? '#3987ed' }};
                                ">
                            </div>
                        </div>

                    </div>

                @endforeach

            </section>
        </div>

        <div class="col-12 col-lg-4">
            <section class="access-panel">

                <h5 class="panel-title">
                    Akses Manajer
                </h5>

                <a href="{{ route('manajer.tarif.index') }}"
                   class="access-link">

                    <div>
                        <strong>Pengaturan Tarif</strong>
                        <small>Atur tarif Zona 1, 2, dan 3</small>
                    </div>

                    <span class="access-arrow">›</span>
                </a>

                <a href="{{ route('manajer.laporan.index') }}"
                   class="access-link">

                    <div>
                        <strong>Laporan Periode</strong>
                        <small>Pengiriman dan pendapatan per zona</small>
                    </div>

                    <span class="access-arrow">›</span>
                </a>

                <a href="{{ route('manajer.laporan.index') }}"
                   class="access-link">

                    <div>
                        <strong>Rekap COD Kurir</strong>
                        <small>Lihat setoran dan COD belum disetor</small>
                    </div>

                    <span class="access-arrow">›</span>
                </a>

                <p class="footer-note">
                    Data pelanggan dan kurir hanya dapat dilihat sesuai hak akses.
                </p>

            </section>
        </div>

    </div>

</main>

</body>
</html>

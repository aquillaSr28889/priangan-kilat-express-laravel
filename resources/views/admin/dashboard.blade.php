<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PKE</title>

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

        /* TOMBOL LOGOUT */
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

        /* KONTEN */
        .main-content {
            padding: 28px 32px 35px;
            max-width: 1600px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #8a9eb7;
            font-size: 12px;
        }

        /* STATISTIK */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border: 1px solid #dce5ef;
            border-radius: 13px;
            min-height: 105px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .stat-line {
            width: 4px;
            height: 65px;
            border-radius: 5px;
            flex-shrink: 0;
        }

        .blue { background: #3988e8; }
        .orange { background: #d88a19; }
        .navy { background: #174d80; }
        .red { background: #d95364; }

        .stat-info p {
            color: #8296ae;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .stat-info h2 {
            color: #102f53;
            font-size: 25px;
            margin-bottom: 5px;
        }

        .stat-info small {
            color: #9aabc0;
            font-size: 9px;
        }

        /* AREA BAWAH */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1.55fr 1fr;
            gap: 20px;
        }

        .content-card {
            background: white;
            border: 1px solid #dce5ef;
            border-radius: 14px;
            padding: 23px;
            min-width: 0;
        }

        .card-heading {
            margin-bottom: 22px;
        }

        .card-heading h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .card-heading p {
            color: #91a2b7;
            font-size: 10px;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            white-space: nowrap;
        }

        thead {
            background: #f3f6fa;
        }

        th {
            color: #8296ae;
            font-weight: bold;
            text-align: left;
            padding: 14px 12px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #e8edf3;
            color: #405c7b;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* AKSES CEPAT */
        .quick-access {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .quick-link {
            text-decoration: none;
            background: #f4f7fb;
            border: 1px solid #dce5ef;
            border-radius: 11px;
            padding: 15px 17px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.2s;
        }

        .quick-link:hover {
            background: #eaf1fa;
            border-color: #a9c4e2;
        }

        .quick-link h4 {
            color: #244365;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .quick-link p {
            color: #8b9db2;
            font-size: 9px;
        }

        .arrow {
            color: #3488e9;
            font-size: 22px;
            font-weight: bold;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .navbar {
                flex-wrap: wrap;
            }

            .nav-menu {
                order: 3;
                width: 100%;
                overflow-x: auto;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .bottom-grid {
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
                padding: 22px 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .content-card {
                padding: 17px;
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

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="brand">
            <img src="{{ asset('image/logo_pke.png') }}" alt="Logo PKE">

            <div class="brand-text">
                <h3>PRIANGAN KILAT EXPRESS</h3>
                <p>SISTEM INFORMASI EKSPEDISI</p>
            </div>
        </div>

        <nav class="nav-menu">
            <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('admin.paket.index') }}">Paket</a>
            <a href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
            <a href="{{ route('admin.kurir.index') }}">Kurir</a>
            <a href="{{ route('admin.penugasan.index') }}">Penugasan</a>
            <a href="{{ route('admin.penugasan.index') }}#setoran-cod">Setoran COD</a>
        </nav>

        <div class="navbar-account">

            <div class="profile">
                <strong>ADMIN</strong>
                <span>{{ auth()->user()->name ?? 'Administrator' }}</span>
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

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <div class="page-heading">
            <h1>Dashboard Operasional</h1>
            <p>Ringkasan aktivitas pengiriman dan pekerjaan loket hari ini</p>
        </div>

        <!-- KARTU STATISTIK -->
        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-line blue"></div>
                <div class="stat-info">
                    <p>Paket Masuk Hari Ini</p>
                    <h2>{{ number_format($paketMasukHariIni) }}</h2>
                    <small>Berdasarkan tanggal input</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-line orange"></div>
                <div class="stat-info">
                    <p>Menunggu Penugasan</p>
                    <h2>{{ number_format($menungguPenugasan) }}</h2>
                    <small>Belum memiliki kurir</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-line navy"></div>
                <div class="stat-info">
                    <p>Sedang Dibawa Kurir</p>
                    <h2>{{ number_format($sedangDibawaKurir) }}</h2>
                    <small>Status Dikirim</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-line red"></div>
                <div class="stat-info">
                    <p>Perlu Verifikasi</p>
                    <h2>{{ number_format($perluVerifikasi) }}</h2>
                    <small>Data berat perlu diverifikasi</small>
                </div>
            </div>

        </section>

        <!-- AKTIVITAS DAN AKSES CEPAT -->
        <section class="bottom-grid">

            <div class="content-card">

                <div class="card-heading">
                    <h3>Aktivitas paket terbaru</h3>
                    <p>Pantauan perubahan status paket yang baru diproses.</p>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Nomor Resi</th>
                                <th>Penerima</th>
                                <th>Tujuan</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($paketTerbaru as $paket)
                                <tr>
                                    <td>{{ $paket->nomor_resi }}</td>
                                    <td>{{ $paket->nama_penerima }}</td>
                                    <td>{{ $paket->kota_tujuan }}</td>
                                    <td>{{ $paket->status }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align:center;">
                                        Belum ada data paket.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="content-card">

                <div class="card-heading">
                    <h3>Akses cepat</h3>
                </div>

                <div class="quick-access">

                    <!-- INPUT PAKET -->
                    <a href="{{ route('admin.paket.create') }}" class="quick-link">
                        <div>
                            <h4>Input paket baru</h4>
                            <p>Catat kiriman di loket</p>
                        </div>
                        <span class="arrow">›</span>
                    </a>

                    <!-- PENUGASAN KURIR -->
                    <a href="{{ route('admin.penugasan.index') }}" class="quick-link">
                        <div>
                            <h4>Penugasan kurir</h4>
                            <p>Pilih paket yang akan ditugaskan</p>
                        </div>
                        <span class="arrow">›</span>
                    </a>

                    <!-- SETORAN COD -->
                    <a href="{{ route('admin.penugasan.index') }}#setoran-cod" class="quick-link">
                        <div>
                            <h4>Setoran COD</h4>
                            <p>Catat setoran per paket</p>
                        </div>
                        <span class="arrow">›</span>
                    </a>

                    <!-- DATA PELANGGAN DAN KURIR -->
                    <a href="{{ route('admin.pelanggan.index') }}" class="quick-link">
                        <div>
                            <h4>Data pelanggan & kurir</h4>
                            <p>Tambah atau ubah data</p>
                        </div>
                        <span class="arrow">›</span>
                    </a>

                </div>

            </div>

        </section>

    </main>

</body>
</html>

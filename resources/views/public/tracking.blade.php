<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Kiriman - Priangan Kilat Express</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #0e3156;
            color: white;
            min-height: 100vh;
        }

        .navbar {
            height: 76px;
            background: #0a2747;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 42px;
        }

        .logo {
            color: #ff9d24;
            font-size: 27px;
            font-weight: bold;
            font-style: italic;
            text-decoration: none;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .nav-links a:hover {
            color: #ffad45;
        }

        .hero {
            background: #10345b;
            text-align: center;
            padding: 52px 20px 0;
        }

        .brand {
            color: #ff9d24;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #c5d5e8;
            font-size: 16px;
        }

        .search-box {
            background: white;
            color: #102f53;
            max-width: 990px;
            margin: 38px auto -10px;
            padding: 25px 35px 22px;
            border-radius: 18px;
            position: relative;
            z-index: 2;
            text-align: left;
        }

        .search-box label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .search-form {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 17px 18px;
            border: 1px solid #dce5ef;
            border-radius: 11px;
            background: #f3f6fa;
            outline: none;
            font-size: 14px;
            color: #102f53;
        }

        .search-form input:focus {
            border-color: #3086d5;
        }

        .btn-lacak {
            background: #3086d5;
            color: white;
            border: none;
            border-radius: 11px;
            padding: 18px 48px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-lacak:hover {
            background: #216db5;
        }

        .result-section {
            padding: 50px;
            background: #0e3156;
            min-height: 190px;
        }

        .result-section h2 {
            font-size: 24px;
            margin-bottom: 9px;
        }

        .subtitle {
            color: #b5c9df;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .result-grid {
            display: grid;
            grid-template-columns: 1.7fr 1fr;
            gap: 22px;
        }

        .panel {
            border: 1px solid #285078;
            border-radius: 17px;
            padding: 23px;
            min-height: 260px;
            background: #10345b;
        }

        .panel h3 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .panel small {
            color: #b5c9df;
            font-size: 12px;
        }

        .current-status {
            background: #17436e;
            border-radius: 12px;
            padding: 20px;
            margin: 18px 4px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .current-status span {
            color: #c5d5e8;
            font-size: 11px;
        }

        .current-status h3 {
            font-size: 21px;
            margin-top: 7px;
        }

        .badge-status {
            background: #e2f4ed;
            color: #159b75;
            border-radius: 20px;
            padding: 9px 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 2px;
            border-bottom: 1px solid #285078;
            font-size: 12px;
        }

        .detail-row span {
            color: #b5c9df;
        }

        .detail-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        /* RIWAYAT PERJALANAN */
        .tracking-history {
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #285078;
        }

        .tracking-history h3 {
            font-size: 17px;
            margin-bottom: 22px;
        }

        .history-item {
            position: relative;
            margin-left: 7px;
            padding: 0 0 25px 25px;
            border-left: 2px solid #47769e;
        }

        .history-item:last-child {
            border-left-color: transparent;
            padding-bottom: 0;
        }

        .history-dot {
            position: absolute;
            left: -7px;
            top: 2px;
            width: 12px;
            height: 12px;
            background: #ff9d24;
            border: 2px solid #10345b;
            border-radius: 50%;
        }

        .history-status {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .history-date {
            color: #b5c9df;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .history-location {
            color: #ffce8a;
            font-size: 12px;
            line-height: 1.6;
        }

        .history-note {
            color: #c5d5e8;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 5px;
        }

        .empty-history {
            color: #b5c9df;
            font-size: 12px;
            padding: 12px 0;
        }

        .empty-result {
            margin-top: 20px;
            padding: 18px;
            border-radius: 10px;
            background: #17436e;
            color: #ffce8a;
            font-size: 13px;
        }

        .success-message {
            margin-top: 20px;
            padding: 15px;
            border-radius: 10px;
            background: #17436e;
            color: #b9e8d2;
            font-size: 13px;
        }

        footer {
            background: #0a2747;
            padding: 17px 40px;
            color: #b5c9df;
            font-size: 11px;
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 15px 20px;
                height: auto;
            }

            .hero h1 {
                font-size: 25px;
            }

            .hero p {
                font-size: 13px;
            }

            .search-form {
                flex-direction: column;
            }

            .search-form input,
            .btn-lacak {
                width: 100%;
            }

            .result-section {
                padding: 35px 18px;
            }

            .result-grid {
                grid-template-columns: 1fr;
            }

            .current-status {
                flex-direction: column;
                align-items: flex-start;
            }

            footer {
                padding: 15px 20px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="{{ route('tracking.index') }}" class="logo">
            PKE
        </a>

        <div class="nav-links">
            <a href="{{ route('tracking.index') }}">
                Lacak Kiriman
            </a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">

        <div class="brand">
            PRIANGAN KILAT EXPRESS
        </div>

        <h1>Kirim Paket? Lacak Sampai Tujuan.</h1>

        <p>
            Masukkan nomor resi untuk melihat posisi dan status pengiriman.
        </p>

        <!-- FORM PENCARIAN RESI -->
        <div class="search-box">

            <form
                class="search-form"
                method="GET"
                action="{{ route('tracking.search') }}"
            >

                <div style="flex: 1; min-width: 0;">

                    <label for="resi">
                        LACAK PAKET
                    </label>

                    <input
                        type="text"
                        id="resi"
                        name="resi"
                        placeholder="Contoh: PKE-261116-0002"
                        value="{{ request('resi') }}"
                        required
                    >

                </div>

                <button type="submit" class="btn-lacak">
                    Lacak Resi
                </button>

            </form>

        </div>

    </section>

    <!-- HASIL PELACAKAN -->
    <main class="result-section">

        <h2>Hasil Pelacakan</h2>

        <p class="subtitle">
            Informasi pengiriman berdasarkan nomor resi yang dimasukkan.
        </p>

        @if(isset($paket) && $paket)

            <div class="success-message">
                Nomor resi berhasil ditemukan. Berikut informasi paket kamu.
            </div>

            <div class="result-grid">

                <!-- STATUS PENGIRIMAN -->
                <section class="panel">

                    <h3>Status Pengiriman</h3>

                    <small>
                        Nomor resi • {{ $paket->nomor_resi }}
                    </small>

                    <div class="current-status">

                        <div>
                            <span>STATUS TERKINI</span>

                            <h3>
                                {{ $paket->status }}
                            </h3>
                        </div>

                        <span class="badge-status">
                            {{ strtoupper($paket->status) }}
                        </span>

                    </div>

                    <div class="detail-row">
                        <span>Nomor Resi</span>
                        <strong>{{ $paket->nomor_resi }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Jenis Layanan</span>
                        <strong>{{ $paket->jenis_layanan }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Berat Paket</span>
                        <strong>{{ $paket->berat }} kg</strong>
                    </div>

                    <div class="detail-row">
                        <span>Tanggal Masuk</span>
                        <strong>
                            {{ $paket->created_at?->format('d-m-Y H:i') ?? '-' }}
                        </strong>
                    </div>

                    <!-- RIWAYAT PERJALANAN -->
                    <div class="tracking-history">

                        <h3>Riwayat Perjalanan</h3>

                        @forelse($paket->riwayat as $riwayat)

                            <div class="history-item">

                                <span class="history-dot"></span>

                                <div class="history-status">
                                    {{ $riwayat->status }}
                                </div>

                                <div class="history-date">
                                    {{ $riwayat->created_at
                                        ? $riwayat->created_at->format('d-m-Y') . ' • ' .
                                          $riwayat->created_at->format('H:i') . ' WIB'
                                        : '-' }}
                                </div>

                                <div class="history-location">
                                    {{ $riwayat->lokasi ?: 'Lokasi belum tersedia' }}
                                </div>

                                @if($riwayat->catatan)
                                    <div class="history-note">
                                        {{ $riwayat->catatan }}
                                    </div>
                                @endif

                            </div>

                        @empty

                            <div class="empty-history">
                                Riwayat perjalanan belum tersedia untuk paket ini.
                            </div>

                        @endforelse

                    </div>

                </section>

                <!-- DETAIL PAKET -->
                <section class="panel">

                    <h3>Detail Paket</h3>

                    <small>
                        Informasi ringkas pengiriman
                    </small>

                    <div class="detail-row">
                        <span>Nama Penerima</span>
                        <strong>
                            {{ $paket->nama_penerima }}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Telepon</span>
                        <strong>
                            {{ $paket->telepon_penerima ?: '-' }}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Kota Tujuan</span>
                        <strong>
                            {{ $paket->kota_tujuan }}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Alamat Tujuan</span>
                        <strong>
                            {{ $paket->alamat_tujuan ?: '-' }}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Jenis Layanan</span>
                        <strong>
                            {{ $paket->jenis_layanan }}
                        </strong>
                    </div>

                </section>

            </div>

        @elseif(request()->filled('resi'))

            <div class="empty-result">
                Nomor resi <strong>{{ request('resi') }}</strong> tidak ditemukan.
                Periksa kembali nomor resi yang dimasukkan.
            </div>

        @else

            <p class="subtitle">
                Belum ada nomor resi yang dicari. Silakan masukkan nomor resi paket di atas.
            </p>

        @endif

    </main>

    <!-- FOOTER -->
    <footer>
        © Priangan Kilat Express • Layanan pelacakan publik
    </footer>

</body>
</html>

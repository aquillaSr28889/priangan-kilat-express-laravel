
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
            font-size: 24px;
            font-weight: bold;
            font-style: italic;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 55px;
        }

        .nav-links a {
            color: #d5e0ee;
            text-decoration: none;
            font-size: 12px;
        }

        .nav-links a.active {
            color: white;
            font-weight: bold;
        }

        .btn-masuk, .btn-lacak {
            background: #3086d5;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 13px 45px;
            font-weight: bold;
            cursor: pointer;
        }

        .hero {
            background: #10345b;
            text-align: center;
            padding: 52px 20px 0;
        }

        .brand {
            color: #ff9d24;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: 27px;
            margin-bottom: 10px;
        }

        .hero p {
            color: #c5d5e8;
            font-size: 13px;
        }

        .search-box {
            background: white;
            color: #102f53;
            max-width: 768px;
            margin: 30px auto -10px;
            padding: 22px 28px 17px;
            border-radius: 16px;
            position: relative;
            z-index: 2;
            text-align: left;
        }

        .search-box label {
            display: block;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .search-form {
            display: flex;
            gap: 14px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 13px 15px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #f3f6fa;
            outline: none;
            font-size: 12px;
        }

        .result-section {
            padding: 40px;
            background: #0e3156;
        }

        .result-section h2 {
            font-size: 19px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #b5c9df;
            font-size: 11px;
            margin-bottom: 22px;
        }

        .result-grid {
            display: grid;
            grid-template-columns: 1.7fr 1fr;
            gap: 22px;
        }

        .panel {
            border: 1px solid #285078;
            border-radius: 17px;
            padding: 20px;
            min-height: 260px;
        }

        .panel h3 {
            font-size: 14px;
            margin-bottom: 7px;
        }

        .panel small {
            color: #b5c9df;
            font-size: 10px;
        }

        .current-status {
            background: #17436e;
            border-radius: 12px;
            padding: 17px 22px;
            margin: 14px 4px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .current-status span {
            color: #c5d5e8;
            font-size: 9px;
        }

        .current-status h3 {
            font-size: 17px;
            margin-top: 5px;
        }

        .badge-status {
            background: #e2f4ed;
            color: #159b75;
            border-radius: 20px;
            padding: 7px 32px;
            font-size: 10px;
            font-weight: bold;
        }

        .timeline {
            margin-left: 28px;
            border-left: 2px solid #337fc0;
            padding-left: 22px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 12px;
        }

        .timeline-item::before {
            content: "";
            position: absolute;
            left: -30px;
            top: 4px;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: #3086d5;
        }

        .timeline-item:last-child::before {
            background: #f5a331;
        }

        .timeline-item strong {
            font-size: 11px;
            display: block;
            margin-bottom: 4px;
        }

        .timeline-item small {
            font-size: 9px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 2px;
            border-bottom: 1px solid #285078;
            font-size: 10px;
        }

        .detail-row span {
            color: #b5c9df;
        }

        .detail-row strong {
            text-align: right;
        }

        .empty-result {
            display: none;
            margin-top: 20px;
            padding: 15px;
            border-radius: 10px;
            background: #17436e;
            color: #ffce8a;
            font-size: 12px;
        }

        footer {
            background: #0a2747;
            padding: 13px 40px;
            color: #b5c9df;
            font-size: 9px;
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 15px 20px;
                height: auto;
                flex-wrap: wrap;
                gap: 15px;
            }

            .nav-links {
                gap: 15px;
                flex-wrap: wrap;
            }

            .btn-masuk {
                padding: 10px 20px;
            }

            .hero h1 {
                font-size: 22px;
            }

            .search-form {
                flex-direction: column;
            }

            .result-section {
                padding: 25px 18px;
            }

            .result-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo">PKE</div>

        <div class="nav-links">
            <a href="#">Beranda</a>
            <a href="#" class="active">Lacak Kiriman</a>
            <a href="#">Layanan</a>
            <a href="#">Tarif</a>
            <a href="#">Bantuan</a>
        </div>

        <button class="btn-masuk">Masuk</button>
    </nav>

    <section class="hero">
        <div class="brand">PRIANGAN KILAT EXPRESS</div>
        <h1>Kirim Paket? Lacak Sampai Tujuan.</h1>
        <p>Masukkan nomor resi untuk melihat posisi dan status pengiriman.</p>

        <div class="search-box">
            <form class="search-form" method="GET" action="{{ route('tracking.search') }}">
                <div style="flex:1">
                    <label for="resi">LACAK PAKET</label>
                    <input
                        type="text"
                        id="resi"
                        name="resi"
                        placeholder="Contoh: PKE-261113-0001"
                        value="{{ request('resi') }}"
                        required
                    >
                </div>
                <button type="submit" class="btn-lacak">Lacak Resi</button>
            </form>
        </div>
    </section>

    <main class="result-section">
        <h2>Hasil Pelacakan</h2>
        <p class="subtitle">Informasi pengiriman berdasarkan nomor resi yang dimasukkan.</p>

        @if(isset($paket))
            <div class="result-grid">
                <section class="panel">
                    <h3>Status Pengiriman</h3>
                    <small>Nomor resi • {{ $paket->nomor_resi }}</small>

                    <div class="current-status">
                        <div>
                            <span>STATUS TERKINI</span>
                            <h3>{{ $paket->status }}</h3>
                        </div>
                        <span class="badge-status">{{ strtoupper($paket->status) }}</span>
                    </div>

                    <div class="timeline">
                        @foreach($paket->riwayatStatus as $riwayat)
                            <div class="timeline-item">
                                <strong>{{ $riwayat->status }}</strong>
                                <small>
                                    {{ $riwayat->created_at->format('d M Y - H.i') }}
                                    @if($riwayat->catatan)
                                        • {{ $riwayat->catatan }}
                                    @endif
                                </small>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="panel">
                    <h3>Detail Paket</h3>
                    <small>Informasi ringkas pengiriman</small>

                    <div class="detail-row">
                        <span>Nama Penerima</span>
                        <strong>{{ $paket->nama_penerima }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Telepon</span>
                        <strong>{{ $paket->telepon_penerima_samaran }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Kota Tujuan</span>
                        <strong>{{ $paket->kota_tujuan }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Berat Paket</span>
                        <strong>{{ $paket->berat }} kg</strong>
                    </div>

                    <div class="detail-row">
                        <span>Jenis Layanan</span>
                        <strong>{{ $paket->layanan }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Estimasi</span>
                        <strong>Sesuai layanan</strong>
                    </div>
                </section>
            </div>
        @elseif(request()->has('resi'))
            <div class="empty-result">
                Nomor resi tidak ditemukan. Periksa kembali nomor resi yang dimasukkan.
            </div>
        @endif
    </main>

    <footer>
        © Priangan Kilat Express • Layanan pelacakan publik
    </footer>

</body>
</html>

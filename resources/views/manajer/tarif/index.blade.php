<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Tarif | PKE</title>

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

        /* NAVBAR - DISESUAIKAN DENGAN DASHBOARD */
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

        .content-grid {
            display: grid;
            grid-template-columns: 1.8fr 1fr;
            gap: 18px;
            align-items: stretch;
        }

        /* PANEL TARIF */
        .tarif-card {
            background: white;
            border: 1px solid #dce6f2;
            border-radius: 12px;
            padding: 18px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .section-subtitle {
            color: #91a5bd;
            font-size: 9px;
            margin-bottom: 17px;
        }

        .zone-row {
            display: grid;
            grid-template-columns: 1fr 180px 35px;
            align-items: center;
            gap: 13px;
            background: #f4f8fd;
            border: 1px solid #dce7f4;
            border-radius: 10px;
            padding: 13px 15px;
            margin-bottom: 12px;
        }

        .zone-name {
            font-size: 11px;
            font-weight: 800;
            color: #183a63;
        }

        .zone-desc {
            font-size: 9px;
            color: #8da2bc;
            margin-top: 5px;
        }

        .price-input {
            width: 100%;
            height: 36px;
            background: white;
            border: 1px solid #d8e3ef;
            border-radius: 7px;
            padding: 7px 11px;
            font-size: 11px;
            font-weight: 700;
            color: #173b63;
        }

        .price-input:focus {
            outline: none;
            border-color: #397eb9;
            box-shadow: 0 0 0 3px rgba(57,126,185,.12);
        }

        .unit {
            font-size: 9px;
            color: #91a5bd;
        }

        .save-btn {
            background: #0d2d50;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 10px 21px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 12px;
            transition: .2s;
        }

        .save-btn:hover {
            background: #204c78;
            color: white;
        }

        /* PANEL ATURAN */
        .rules-card {
            background: #12365e;
            border-radius: 12px;
            padding: 20px;
            color: white;
        }

        .rules-title {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .rule-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255,255,255,.12);
            font-size: 9px;
        }

        .rule-row span:first-child {
            color: #b5c9df;
        }

        .rule-row strong {
            text-align: right;
            font-size: 9px;
        }

        .note-box {
            background: #204c78;
            border-radius: 8px;
            padding: 13px;
            margin-top: 30px;
            font-size: 10px;
            font-weight: 700;
        }

        .note-box small {
            display: block;
            color: #c5d6e8;
            font-weight: 400;
            font-size: 9px;
            margin-top: 5px;
        }

        /* ALERT */
        .alert {
            font-size: 11px;
            padding: 10px 14px;
            margin-bottom: 15px;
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

            .content-grid {
                grid-template-columns: 1fr;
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

            .zone-row {
                grid-template-columns: 1fr;
                gap: 9px;
            }

            .unit {
                display: none;
            }

            .page-title {
                font-size: 21px;
            }

            .rules-card {
                padding: 18px;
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

        <a href="{{ route('manajer.tarif.index') }}" class="active">
            Tarif
        </a>

        <a href="{{ route('manajer.laporan.index') }}">
            Laporan
        </a>
    </div>

    <div class="account">
        MANAJER
        <small>Akun aktif</small>
    </div>

</nav>


<!-- KONTEN UTAMA -->
<main class="main-content">

    <h1 class="page-title">
        Pengaturan Tarif
    </h1>

    <p class="page-subtitle">
        Perubahan tarif hanya berlaku untuk paket yang dibuat setelah perubahan.
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif


    <div class="content-grid">

        <!-- FORM TARIF -->
        <section class="tarif-card">

            <h2 class="section-title">
                Tarif per zona pengiriman
            </h2>

            <p class="section-subtitle">
                Tarif dasar per kilogram sesuai ketentuan klien.
            </p>

            <form
                action="{{ route('manajer.tarif.update-all') }}"
                method="POST"
            >

                @csrf
                @method('PUT')

                @foreach($tarifs->sortBy('zona') as $tarif)

                    <div class="zone-row">

                        <div>
                            <div class="zone-name">
                                Zona {{ $tarif->zona }}
                            </div>

                            <div class="zone-desc">
                                {{ $tarif->nama_zona }}
                            </div>
                        </div>

                        <input
                            type="number"
                            class="price-input"
                            name="tarif[{{ $tarif->id }}]"
                            value="{{ old('tarif.'.$tarif->id, (int) $tarif->tarif_per_kg) }}"
                            min="1"
                            step="1"
                            required
                        >

                        <span class="unit">/ kg</span>

                    </div>

                @endforeach

                @if($tarifs->isNotEmpty())
                    <button type="submit" class="save-btn">
                        Simpan Perubahan
                    </button>
                @endif

            </form>

        </section>


        <!-- ATURAN TARIF -->
        <aside class="rules-card">

            <h2 class="rules-title">
                Aturan tarif
            </h2>

            <div class="rule-row">
                <span>Berat minimum</span>
                <strong>1 kg</strong>
            </div>

            <div class="rule-row">
                <span>Pembulatan</span>
                <strong>Ke atas per kg</strong>
            </div>

            <div class="rule-row">
                <span>Layanan Reguler</span>
                <strong>Tarif dasar</strong>
            </div>

            <div class="rule-row">
                <span>Layanan Express</span>
                <strong>+50% dari tarif</strong>
            </div>

            <div class="rule-row">
                <span>Riwayat transaksi</span>
                <strong>Harga lama tetap</strong>
            </div>

            <div class="note-box">
                Ongkir paket lama tidak ikut berubah.

                <small>
                    Tarif transaksi disimpan saat paket dibuat.
                </small>
            </div>

        </aside>

    </div>

</main>

</body>
</html>

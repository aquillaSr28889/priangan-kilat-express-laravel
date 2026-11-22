<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Paket Baru - PKE</title>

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

        /* KONTEN UTAMA */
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

        /* FORM DAN RINGKASAN */
        .content-grid {
            display: grid;
            grid-template-columns: 1.55fr 1fr;
            gap: 20px;
            align-items: start;
        }

        .content-card {
            background: white;
            border: 1px solid #dce5ef;
            border-radius: 14px;
            padding: 23px;
            min-width: 0;
        }

        .card-title {
            font-size: 17px;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 13px;
            margin: 24px 0 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 16px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .required {
            color: #d95364;
        }

        .form-control,
        .form-select {
            width: 100%;
            min-height: 46px;
            border: 1px solid #dce5ef;
            border-radius: 9px;
            padding: 10px 12px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #244365;
            background: white;
            outline: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3988e8;
            box-shadow: 0 0 0 2px rgba(57, 136, 232, .10);
        }

        .form-control[readonly] {
            background: #f3f6fa;
        }

        .form-control:disabled {
            background: #f3f6fa;
            cursor: not-allowed;
        }

        textarea.form-control {
            min-height: 85px;
            resize: vertical;
        }

        .form-divider {
            border: 0;
            border-top: 1px solid #e8edf3;
            margin: 23px 0;
        }

        .zone-label {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .badge-manual {
            background: #fff1c9;
            color: #a46b00;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 10px;
        }

        /* TOMBOL SIMPAN */
        .btn-submit {
            width: 100%;
            min-height: 46px;
            background: #0c2d50;
            color: white;
            border: none;
            border-radius: 9px;
            margin-top: 22px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-submit:hover {
            background: #194c7a;
        }

        /* RINGKASAN BIAYA NAVY */
        .summary-card {
            position: sticky;
            top: 20px;
            background: #0c2d50;
            color: white;
            border: none;
        }

        .summary-card .card-title {
            color: white;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 17px 0;
            border-bottom: 1px solid rgba(255,255,255,.15);
            font-size: 12px;
        }

        .summary-row span {
            color: #b9c9db;
        }

        .summary-row strong {
            color: white;
            text-align: right;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 23px 0;
            font-size: 13px;
            font-weight: bold;
        }

        .summary-total strong {
            color: #ffb34d;
            font-size: 21px;
            text-align: right;
        }

        .info-box {
            border-radius: 9px;
            padding: 13px;
            margin-top: 12px;
            font-size: 11px;
            line-height: 1.7;
        }

        .info-box strong {
            display: block;
            margin-bottom: 4px;
        }

        .info-cod,
        .info-tarif {
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.15);
            color: #d5e1ee;
        }

        .info-cod strong,
        .info-tarif strong {
            color: white;
        }

        .info-tarif ul {
            padding-left: 17px;
            margin: 0;
        }

        .summary-note {
            color: #b9c9db;
            font-size: 10px;
            line-height: 1.65;
            margin-top: 15px;
            padding-top: 13px;
            border-top: 1px solid rgba(255,255,255,.15);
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

            .content-grid {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .content-card {
                padding: 17px;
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

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <div class="page-heading">
            <h1>Input Paket Baru</h1>
            <p>Catat kiriman pelanggan dan hitung ongkir secara otomatis.</p>
        </div>

        <!-- NOTIFIKASI BERHASIL -->
        @if (session('success'))
            <div style="background:#e8f7ed;color:#216b3a;padding:14px 18px;border-radius:9px;margin-bottom:18px;">
                <strong>{{ session('success') }}</strong>
                <br>
                Nomor Resi: <strong>{{ session('nomor_resi') }}</strong>
            </div>
        @endif

        <!-- NOTIFIKASI VALIDASI -->
        @if ($errors->any())
            <div style="background:#fff0f0;color:#a52a2a;padding:14px 18px;border-radius:9px;margin-bottom:18px;">
                <strong>Data belum dapat diproses:</strong>
                <ul style="padding-left:20px;margin-top:8px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="content-grid">

            <!-- DATA PENGIRIMAN -->
            <section class="content-card">

                <h2 class="card-title">Data Pengiriman</h2>

                <form action="{{ route('admin.paket.store') }}" method="POST" id="formPaket">
                    @csrf

                    <div class="form-grid">

                        <div class="form-group">
                            <label class="form-label">Nomor Resi</label>
                            <input
                                type="text"
                                class="form-control"
                                value="Dibuat otomatis saat disimpan"
                                readonly
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Nama Pengirim <span class="required">*</span>
                            </label>
                            <input
                                type="text"
                                name="nama_pengirim"
                                class="form-control"
                                value="{{ old('nama_pengirim') }}"
                                placeholder="Masukkan nama pengirim"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                No. HP Pengirim <span class="required">*</span>
                            </label>
                            <input
                                type="tel"
                                name="telepon_pengirim"
                                class="form-control"
                                value="{{ old('telepon_pengirim') }}"
                                placeholder="08xxxxxxxxxx"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Nama Penerima <span class="required">*</span>
                            </label>
                            <input
                                type="text"
                                name="nama_penerima"
                                class="form-control"
                                value="{{ old('nama_penerima') }}"
                                placeholder="Masukkan nama penerima"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                No. HP Penerima <span class="required">*</span>
                            </label>
                            <input
                                type="tel"
                                name="telepon_penerima"
                                class="form-control"
                                value="{{ old('telepon_penerima') }}"
                                placeholder="08xxxxxxxxxx"
                                required
                            >
                        </div>

                    </div>

                    <hr class="form-divider">

                    <h3 class="section-title">Tujuan Pengiriman</h3>

                    <div class="form-grid">

                        <div class="form-group">
                            <label class="form-label">
                                Kota Tujuan <span class="required">*</span>
                            </label>
                            <input
                                type="text"
                                name="kota_tujuan"
                                class="form-control"
                                value="{{ old('kota_tujuan') }}"
                                placeholder="Contoh: Bandung"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label zone-label">
                                Zona <span class="badge-manual">Manual</span>
                            </label>

                            <select name="zona" id="zona" class="form-select">
                                <option value="">Pilih zona tujuan</option>

                                @foreach ($tarifs as $tarif)
                                    <option
                                        value="{{ $tarif->zona }}"
                                        {{ old('zona') == $tarif->zona ? 'selected' : '' }}
                                    >
                                        Zona {{ $tarif->zona }} - {{ $tarif->nama_zona }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">
                                Alamat Tujuan <span class="required">*</span>
                            </label>
                            <textarea
                                name="alamat_tujuan"
                                class="form-control"
                                placeholder="Masukkan alamat lengkap penerima"
                                required
                            >{{ old('alamat_tujuan') }}</textarea>
                        </div>

                    </div>

                    <hr class="form-divider">

                    <h3 class="section-title">Detail Paket</h3>

                    <div class="form-grid">

                        <div class="form-group">
                            <label class="form-label">
                                Berat (kg) <span class="required">*</span>
                            </label>
                            <input
                                type="number"
                                name="berat"
                                id="berat"
                                class="form-control"
                                min="0.1"
                                step="0.1"
                                value="{{ old('berat') }}"
                                placeholder="Contoh: 2.5"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Jenis Layanan <span class="required">*</span>
                            </label>
                            <select
                                name="jenis_layanan"
                                id="jenis_layanan"
                                class="form-select"
                                required
                            >
                                <option value="">Pilih layanan</option>
                                <option
                                    value="Reguler"
                                    {{ old('jenis_layanan') == 'Reguler' ? 'selected' : '' }}
                                >
                                    Reguler
                                </option>
                                <option
                                    value="Express"
                                    {{ old('jenis_layanan') == 'Express' ? 'selected' : '' }}
                                >
                                    Express
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Pembayaran <span class="required">*</span>
                            </label>
                            <select
                                name="jenis_pembayaran"
                                id="jenis_pembayaran"
                                class="form-select"
                                required
                            >
                                <option value="">Pilih pembayaran</option>
                                <option
                                    value="Non-COD"
                                    {{ old('jenis_pembayaran') == 'Non-COD' ? 'selected' : '' }}
                                >
                                    Non-COD
                                </option>
                                <option
                                    value="COD"
                                    {{ old('jenis_pembayaran') == 'COD' ? 'selected' : '' }}
                                >
                                    COD
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nominal COD (Rp)</label>
                            <input
                                type="number"
                                name="nominal_cod"
                                id="nominal_cod"
                                class="form-control"
                                min="1"
                                step="1"
                                value="{{ old('nominal_cod') }}"
                                placeholder="Masukkan nominal COD"
                                {{ old('jenis_pembayaran') == 'COD' ? '' : 'disabled' }}
                            >
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Catatan Paket (Opsional)</label>
                            <textarea
                                name="catatan"
                                class="form-control"
                                placeholder="Tambahkan catatan jika diperlukan"
                            >{{ old('catatan') }}</textarea>
                        </div>

                    </div>

                    <button type="submit" class="btn-submit">
                        Simpan Paket
                    </button>

                </form>

            </section>

            <!-- RINGKASAN BIAYA -->
            <aside class="content-card summary-card">

                <h2 class="card-title">Ringkasan Biaya</h2>

                <div class="summary-row">
                    <span>Ongkir</span>
                    <strong id="ringkasanOngkir">Menunggu tarif</strong>
                </div>

                <div class="summary-row">
                    <span>Biaya COD</span>
                    <strong id="ringkasanCOD">Rp0</strong>
                </div>

                <div class="summary-total">
                    <span>Total Bayar</span>
                    <strong id="ringkasanTotal">Menunggu tarif</strong>
                </div>

                <div class="info-box info-cod">
                    <strong>Informasi Pembayaran COD</strong>
                    Kurir akan menagih pembayaran COD kepada penerima.
                    Admin kemudian mencatat dan memverifikasi setoran COD.
                </div>

                <div class="info-box info-tarif">
                    <strong>Informasi Perhitungan Ongkir</strong>
                    <ul>
                        <li>Harga berdasarkan zona tujuan.</li>
                        <li>Berat dibulatkan ke atas dengan minimum 1 kg.</li>
                        <li>Layanan Express memiliki tambahan biaya 50%.</li>
                    </ul>
                </div>

                <div class="summary-note">
                    Catatan: Perhitungan biaya pada halaman ini merupakan estimasi.
                    Total pembayaran akhir akan dihitung dan divalidasi kembali oleh sistem
                    saat paket disimpan.
                </div>

            </aside>

        </div>

    </main>

    <script>
        // Tarif dari database untuk pratinjau biaya di halaman.
        const tarifZona = @json($tarifs->pluck('tarif_per_kg', 'zona'));

        const zonaInput = document.getElementById('zona');
        const beratInput = document.getElementById('berat');
        const layananInput = document.getElementById('jenis_layanan');
        const pembayaranInput = document.getElementById('jenis_pembayaran');
        const nominalCodInput = document.getElementById('nominal_cod');

        function formatRupiah(angka) {
            return 'Rp' + Math.round(angka).toLocaleString('id-ID');
        }

        function hitungBiaya() {
            const zona = zonaInput.value;
            const berat = parseFloat(beratInput.value) || 0;
            const layanan = layananInput.value;
            const pembayaran = pembayaranInput.value;
            const nominalCod = parseFloat(nominalCodInput.value) || 0;

            let ongkir = 0;
            let biayaCod = 0;

            if (zona && tarifZona[zona] && berat > 0) {
                const beratTagihan = Math.max(1, Math.ceil(berat));

                ongkir = Number(tarifZona[zona]) * beratTagihan;

                if (layanan === 'Express') {
                    ongkir *= 1.5;
                }

                ongkir = Math.round(ongkir);
            }

            if (pembayaran === 'COD' && nominalCod > 0) {
                biayaCod = Math.max(2000, nominalCod * 0.02);
                biayaCod = Math.round(biayaCod);
            }

            const total = ongkir + biayaCod;

            document.getElementById('ringkasanOngkir').textContent =
                ongkir > 0 ? formatRupiah(ongkir) : 'Menunggu tarif';

            document.getElementById('ringkasanCOD').textContent =
                formatRupiah(biayaCod);

            document.getElementById('ringkasanTotal').textContent =
                ongkir > 0 ? formatRupiah(total) : 'Menunggu tarif';
        }

        function aturPembayaran() {
            const isCOD = pembayaranInput.value === 'COD';

            nominalCodInput.disabled = !isCOD;
            nominalCodInput.required = isCOD;

            if (!isCOD) {
                nominalCodInput.value = '';
            }

            hitungBiaya();
        }

        zonaInput.addEventListener('change', hitungBiaya);
        beratInput.addEventListener('input', hitungBiaya);
        layananInput.addEventListener('change', hitungBiaya);
        pembayaranInput.addEventListener('change', aturPembayaran);
        nominalCodInput.addEventListener('input', hitungBiaya);

        aturPembayaran();
        hitungBiaya();
    </script>

</body>
</html>

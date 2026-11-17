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

        .btn-add {
            background: #0c2d50;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn-add:hover {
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

        /* LAYOUT UTAMA */
        .package-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(350px, .85fr);
            gap: 20px;
            align-items: start;
        }

        .card {
            background: white;
            border: 1px solid #dce5ef;
            border-radius: 14px;
            padding: 20px;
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
            font-size: 16px;
        }

        .card-header p {
            color: #91a3b8;
            font-size: 10px;
            margin-top: 5px;
        }

        .count-badge {
            background: #edf4fc;
            color: #245987;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            white-space: nowrap;
        }

        /* TABEL */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        thead {
            background: #f3f6fa;
        }

        th {
            color: #71849c;
            font-size: 10px;
            font-weight: bold;
            text-align: left;
            padding: 13px 11px;
            white-space: nowrap;
        }

        td {
            padding: 14px 11px;
            border-bottom: 1px solid #edf1f5;
            font-size: 10px;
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

        .btn-detail {
            color: #24649b;
            text-decoration: none;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn-detail:hover {
            text-decoration: underline;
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
            font-size: 10px;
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
            font-size: 10px;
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

        /* FORM */
        .form-section {
            margin-bottom: 15px;
        }

        .form-section-title {
            font-size: 12px;
            font-weight: bold;
            margin: 18px 0 13px;
            color: #173b67;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px 11px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .required {
            color: #d95364;
        }

        .form-control,
        .form-select {
            width: 100%;
            min-height: 39px;
            border: 1px solid #dce5ef;
            border-radius: 8px;
            padding: 9px 10px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #244365;
            background: white;
            outline: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3988e8;
            box-shadow: 0 0 0 2px rgba(57,136,232,.10);
        }

        textarea.form-control {
            min-height: 65px;
            resize: vertical;
        }

        .form-divider {
            border: 0;
            border-top: 1px solid #e8edf3;
            margin: 17px 0;
        }

        .btn-submit {
            width: 100%;
            min-height: 43px;
            background: #0c2d50;
            color: white;
            border: none;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #194c7a;
        }

        /* RINGKASAN */
        .summary-card {
            margin-top: 17px;
            background: #0c2d50;
            color: white;
            border: none;
        }

        .summary-card h2 {
            font-size: 15px;
            margin-bottom: 16px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,.13);
            font-size: 10px;
        }

        .summary-row span {
            color: #b9c9db;
        }

        .summary-row strong {
            text-align: right;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 18px 0 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .summary-total strong {
            color: #ffb34d;
            font-size: 18px;
        }

        .summary-note {
            color: #b9c9db;
            font-size: 9px;
            line-height: 1.6;
            margin-top: 12px;
        }

        .zone-manual {
            display: inline-block;
            background: #fff0cf;
            color: #966314;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: bold;
            margin-top: 13px;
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

            .package-layout {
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

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 14px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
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
        <a href="#">Setoran COD</a>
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

        <a href="#formInput" class="btn-add">+ Tambah Paket</a>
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

    <div class="package-layout">

        <!-- TABEL DATA PAKET -->
        <section class="card">

            <div class="card-header">
                <div>
                    <h2>Data Paket Terbaru</h2>
                    <p>Seluruh data paket historis CSV dan input manual.</p>
                </div>

                <span class="count-badge">
                    {{ $pakets->total() }} Paket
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
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($pakets as $index => $paket)

                            @php
                                $statusClass = strtolower(
                                    str_replace(
                                        ' ',
                                        '-',
                                        $paket->status
                                    )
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
                            </tr>

                        @empty

                            <tr>
                                <td colspan="12" class="empty-data">
                                    Belum ada data paket yang tersimpan.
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


        <!-- PANEL INPUT PAKET -->
        <div>

            <section class="card" id="formInput">

                <div class="card-header">
                    <div>
                        <h2>Input Paket Baru</h2>
                        <p>Tambahkan kiriman pelanggan.</p>
                    </div>
                </div>

                <form action="{{ route('admin.paket.store') }}"
                      method="POST"
                      id="formPaket">

                    @csrf

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Nomor Resi</label>
                            <input type="text"
                                   class="form-control"
                                   value="Dibuat otomatis"
                                   readonly>
                        </div>

                        <div class="form-group">
                            <label>Nama Pengirim <span class="required">*</span></label>
                            <input type="text"
                                   name="nama_pengirim"
                                   class="form-control"
                                   value="{{ old('nama_pengirim') }}"
                                   placeholder="Nama pengirim"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>No. HP Pengirim <span class="required">*</span></label>
                            <input type="tel"
                                   name="telepon_pengirim"
                                   class="form-control"
                                   value="{{ old('telepon_pengirim') }}"
                                   placeholder="08xxxxxxxxxx"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Nama Penerima <span class="required">*</span></label>
                            <input type="text"
                                   name="nama_penerima"
                                   class="form-control"
                                   value="{{ old('nama_penerima') }}"
                                   placeholder="Nama penerima"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>No. HP Penerima <span class="required">*</span></label>
                            <input type="tel"
                                   name="telepon_penerima"
                                   class="form-control"
                                   value="{{ old('telepon_penerima') }}"
                                   placeholder="08xxxxxxxxxx"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Kota Tujuan <span class="required">*</span></label>
                            <input type="text"
                                   name="kota_tujuan"
                                   class="form-control"
                                   value="{{ old('kota_tujuan') }}"
                                   placeholder="Contoh: Garut"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Zona Tujuan</label>
                            <select name="zona"
                                    id="zona"
                                    class="form-select">

                                <option value="">Pilih zona</option>

                                @foreach ($tarifs as $tarif)
                                    <option value="{{ $tarif->zona }}"
                                        {{ old('zona') == $tarif->zona ? 'selected' : '' }}>
                                        Zona {{ $tarif->zona }} - {{ $tarif->nama_zona }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group full">
                            <label>Alamat Tujuan <span class="required">*</span></label>
                            <textarea name="alamat_tujuan"
                                      class="form-control"
                                      placeholder="Alamat lengkap penerima"
                                      required>{{ old('alamat_tujuan') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Berat (kg) <span class="required">*</span></label>
                            <input type="number"
                                   name="berat"
                                   id="berat"
                                   class="form-control"
                                   min="0.1"
                                   step="0.1"
                                   value="{{ old('berat') }}"
                                   placeholder="1.00"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Layanan <span class="required">*</span></label>
                            <select name="jenis_layanan"
                                    id="jenis_layanan"
                                    class="form-select"
                                    required>
                                <option value="">Pilih layanan</option>
                                <option value="Reguler"
                                    {{ old('jenis_layanan') == 'Reguler' ? 'selected' : '' }}>
                                    Reguler
                                </option>
                                <option value="Express"
                                    {{ old('jenis_layanan') == 'Express' ? 'selected' : '' }}>
                                    Express
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Pembayaran <span class="required">*</span></label>
                            <select name="jenis_pembayaran"
                                    id="jenis_pembayaran"
                                    class="form-select"
                                    required>
                                <option value="">Pilih pembayaran</option>
                                <option value="Non-COD"
                                    {{ old('jenis_pembayaran') == 'Non-COD' ? 'selected' : '' }}>
                                    Non-COD
                                </option>
                                <option value="COD"
                                    {{ old('jenis_pembayaran') == 'COD' ? 'selected' : '' }}>
                                    COD
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Nominal COD (Rp)</label>
                            <input type="number"
                                   name="nominal_cod"
                                   id="nominal_cod"
                                   class="form-control"
                                   min="1"
                                   step="1"
                                   value="{{ old('nominal_cod') }}"
                                   placeholder="Nominal COD"
                                   {{ old('jenis_pembayaran') == 'COD' ? '' : 'disabled' }}>
                        </div>

                        <div class="form-group full">
                            <label>Catatan Paket</label>
                            <textarea name="catatan"
                                      class="form-control"
                                      placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                        </div>

                    </div>

                    <button type="submit" class="btn-submit">
                        Simpan Paket
                    </button>

                </form>

            </section>


            <!-- RINGKASAN ONGKIR -->
            <aside class="card summary-card">

                <h2>Ringkasan Ongkir</h2>

                <div class="summary-row">
                    <span>Tarif Zona</span>
                    <strong id="ringkasanTarif">Belum dipilih</strong>
                </div>

                <div class="summary-row">
                    <span>Berat Tagihan</span>
                    <strong id="ringkasanBerat">0 kg</strong>
                </div>

                <div class="summary-row">
                    <span>Layanan</span>
                    <strong id="ringkasanLayanan">-</strong>
                </div>

                <div class="summary-row">
                    <span>Ongkir</span>
                    <strong id="ringkasanOngkir">Rp0</strong>
                </div>

                <div class="summary-row">
                    <span>Biaya COD</span>
                    <strong id="ringkasanCOD">Rp0</strong>
                </div>

                <div class="summary-total">
                    <span>Total Bayar</span>
                    <strong id="ringkasanTotal">Rp0</strong>
                </div>

                <div class="summary-note">
                    Berat dibulatkan ke atas dengan minimum 1 kg.
                    Express mendapatkan tambahan biaya 50%.
                    Biaya COD sebesar 2% dengan minimum Rp2.000.
                    <br><br>
                    Perhitungan ini merupakan pratinjau.
                    Nilai akhir tetap dihitung kembali oleh server.
                </div>

                <span class="zone-manual">ZONA DIPILIH MANUAL</span>

            </aside>

        </div>

    </div>

</main>


<script>
    // Tarif zona dari database.
    const tarifZona = @json($tarifs->pluck('tarif_per_kg', 'zona'));

    const zonaInput = document.getElementById('zona');
    const beratInput = document.getElementById('berat');
    const layananInput = document.getElementById('jenis_layanan');
    const pembayaranInput = document.getElementById('jenis_pembayaran');
    const nominalCodInput = document.getElementById('nominal_cod');

    function rupiah(angka) {
        return 'Rp' + Math.round(angka).toLocaleString('id-ID');
    }

    function hitungBiaya() {

        const zona = zonaInput.value;
        const berat = parseFloat(beratInput.value) || 0;
        const layanan = layananInput.value;
        const pembayaran = pembayaranInput.value;
        const nominalCod = parseFloat(nominalCodInput.value) || 0;

        let tarif = Number(tarifZona[zona]) || 0;
        let ongkir = 0;
        let biayaCod = 0;
        let beratTagihan = 0;

        if (zona && tarif > 0 && berat > 0) {

            beratTagihan = Math.max(1, Math.ceil(berat));

            ongkir = tarif * beratTagihan;

            if (layanan === 'Express') {
                ongkir *= 1.5;
            }

            ongkir = Math.round(ongkir);
        }

        if (pembayaran === 'COD' && nominalCod > 0) {
            biayaCod = Math.round(
                Math.max(2000, nominalCod * 0.02)
            );
        }

        const total = ongkir + biayaCod;

        document.getElementById('ringkasanTarif').textContent =
            tarif > 0 ? rupiah(tarif) + ' / kg' : 'Belum dipilih';

        document.getElementById('ringkasanBerat').textContent =
            beratTagihan + ' kg';

        document.getElementById('ringkasanLayanan').textContent =
            layanan || '-';

        document.getElementById('ringkasanOngkir').textContent =
            rupiah(ongkir);

        document.getElementById('ringkasanCOD').textContent =
            rupiah(biayaCod);

        document.getElementById('ringkasanTotal').textContent =
            rupiah(total);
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

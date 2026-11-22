<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penugasan & Setoran COD | Priangan Kilat Express</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #edf3fa;
            color: #173b62;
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

        /* MAIN CONTENT */
        .container {
            padding: 27px 5.5%;
            max-width: 1600px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 27px;
        }

        .page-heading h1 {
            font-size: 24px;
            color: #153c65;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: #8a9eb5;
            font-size: 12px;
        }

        /* PANEL */
        .panel {
            background: white;
            border: 1px solid #dce6f1;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 18px;
            width: 100%;
        }

        .panel-heading {
            margin-bottom: 18px;
        }

        .panel-heading h2 {
            font-size: 15px;
            color: #173d65;
            margin-bottom: 6px;
        }

        .panel-heading p {
            color: #91a2b6;
            font-size: 10px;
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e0e8f1;
            border-radius: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        thead {
            background: #f1f5fa;
        }

        th {
            padding: 13px 11px;
            text-align: left;
            color: #8295aa;
            font-size: 9px;
            font-weight: bold;
            white-space: nowrap;
        }

        td {
            padding: 13px 11px;
            border-bottom: 1px solid #e5ebf2;
            color: #526c88;
            font-size: 9px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .resi {
            color: #193e65;
            font-weight: bold;
            white-space: nowrap;
        }

        .empty-data {
            text-align: center;
            padding: 35px 10px;
            color: #8295aa;
        }

        /* CHECKBOX */
        input[type="checkbox"] {
            width: 13px;
            height: 13px;
            accent-color: #173b62;
            cursor: pointer;
        }

        /* PILIHAN KURIR */
        .kurir-select {
            border: none;
            background: transparent;
            color: #193e65;
            font-size: 9px;
            font-weight: bold;
            outline: none;
            max-width: 150px;
            cursor: pointer;
        }

        .muatan {
            color: #526c88;
            white-space: nowrap;
        }

        /* BUTTON */
        .btn-primary {
            background: #082d54;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 10px 17px;
            font-size: 10px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 0;
        }

        .btn-primary:hover {
            background: #174a78;
        }

        .btn-primary:disabled {
            background: #9baabd;
            cursor: not-allowed;
        }

        .btn-catat {
            background: #082d54;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 7px 13px;
            font-size: 9px;
            cursor: pointer;
        }

        .btn-catat:hover {
            background: #174a78;
        }

        .btn-retur {
            background: #a52b2b;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 7px 13px;
            font-size: 9px;
            cursor: pointer;
        }

        .btn-retur:hover {
            background: #812020;
        }

        .catatan-gagal {
            max-width: 220px;
            white-space: normal;
            line-height: 1.5;
        }

        /* STATUS */
        .status-belum {
            color: #a56b19;
            background: #fff3df;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            white-space: nowrap;
        }

        .status-sudah {
            color: #217443;
            background: #e2f5e9;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
        }

        .nominal {
            color: #193e65;
            font-weight: bold;
            white-space: nowrap;
        }

        /* NOTIFICATION */
        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 17px;
            font-size: 12px;
        }

        .alert-success {
            background: #e2f5e9;
            color: #217443;
        }

        .alert-error {
            background: #ffebeb;
            color: #a52b2b;
        }

        .section-note {
            margin-top: 13px;
            color: #92a3b7;
            font-size: 9px;
        }

        /* RESPONSIVE */
        @media (max-width: 1050px) {
            .navbar {
                flex-wrap: wrap;
            }

            .nav-menu {
                order: 3;
                width: 100%;
                overflow-x: auto;
                justify-content: flex-start;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px;
            }

            .container {
                padding: 22px 15px;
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

            .page-heading h1 {
                font-size: 21px;
            }

            .panel {
                padding: 15px;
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
        <a href="{{ route('admin.paket.index') }}">Paket</a>
        <a href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
        <a href="{{ route('admin.kurir.index') }}">Kurir</a>
        <a href="{{ route('admin.penugasan.index') }}" class="active">Penugasan</a>
        <a href="{{ route('admin.penugasan.index') }}#setoran-cod">Setoran COD</a>
    </nav>

    <div class="profile">
        <strong>ADMIN</strong>
        <span>{{ auth()->user()->name ?? 'Admin' }}</span>
    </div>

</header>


<main class="container">

    <!-- JUDUL -->
    <div class="page-heading">
        <h1>Penugasan & Setoran COD</h1>
        <p>Pilih paket Transit untuk kurir dan catat setoran COD.</p>
    </div>


    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif


    <!-- PENUGASAN KURIR -->
    <section class="panel">

        <div class="panel-heading">
            <h2>Penugasan kurir</h2>
            <p>Paket berstatus Transit dapat ditugaskan ke kurir aktif.</p>
        </div>

        <form action="{{ route('admin.penugasan.store') }}"
              method="POST"
              id="formPenugasan">

            @csrf

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th style="width:65px;">Pilih</th>
                            <th>Nomor Resi</th>
                            <th>Tujuan</th>
                            <th>Kurir</th>
                            <th>Muatan Kurir</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pakets as $paket)

                            <tr>
                                <td>
                                    <input
                                        type="checkbox"
                                        class="paket-checkbox"
                                        name="paket_ids[]"
                                        value="{{ $paket->id }}"
                                    >
                                </td>

                                <td class="resi">
                                    {{ $paket->nomor_resi }}
                                </td>

                                <td>
                                    {{ $paket->kota_tujuan }}
                                </td>

                                <td>
                                    <select
                                        name="penugasan[{{ $paket->id }}]"
                                        class="kurir-select"
                                        data-paket="{{ $paket->id }}"
                                    >
                                        <option value="">Pilih kurir</option>

                                        @foreach($kurirs as $kurir)
                                            <option
                                                value="{{ $kurir->id }}"
                                                data-muatan="{{ $kurir->jumlah_paket_aktif }}"
                                            >
                                                {{ $kurir->kode_kurir }} - {{ $kurir->nama_kurir }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td class="muatan">
                                    <span class="muatan-text">
                                        0 / 20
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-data">
                                    Belum ada paket yang menunggu penugasan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            <div class="section-note">
                Kapasitas maksimal setiap kurir adalah 20 paket aktif.
            </div>

            <button
                type="submit"
                class="btn-primary"
                id="btnTugaskan"
                {{ $pakets->isEmpty() || $kurirs->isEmpty() ? 'disabled' : '' }}
            >
                Tugaskan Paket
            </button>

        </form>

    </section>


    <!-- PENANGANAN GAGAL KIRIM -->
    <section class="panel">

        <div class="panel-heading">
            <h2>Penanganan gagal kirim</h2>
            <p>Paket gagal kirim dapat ditugaskan ulang maksimal satu kali. Setelah gagal kirim kedua, paket harus diproses menjadi Retur.</p>
        </div>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>Nomor Resi</th>
                        <th>Tujuan</th>
                        <th>Percobaan</th>
                        <th>Catatan Gagal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($paketGagalKirim as $paket)

                        <tr>
                            <td class="resi">
                                {{ $paket->nomor_resi }}
                            </td>

                            <td>
                                {{ $paket->kota_tujuan }}
                            </td>

                            <td>
                                {{ (int) $paket->percobaan_pengiriman }} / 2
                            </td>

                            <td class="catatan-gagal">
                                {{ $paket->catatan_gagal ?: '-' }}
                            </td>

                            <td>
                                @if((int) $paket->percobaan_pengiriman < 2)

                                    <form
                                        action="{{ route('admin.penugasan.store') }}"
                                        method="POST"
                                    >
                                        @csrf

                                        <input
                                            type="hidden"
                                            name="paket_ids[]"
                                            value="{{ $paket->id }}"
                                        >

                                        <select
                                            name="penugasan[{{ $paket->id }}]"
                                            class="kurir-select"
                                            required
                                        >
                                            <option value="">Pilih kurir aktif</option>

                                            @foreach($kurirs as $kurir)
                                                <option value="{{ $kurir->id }}">
                                                    {{ $kurir->kode_kurir }} - {{ $kurir->nama_kurir }}
                                                    ({{ $kurir->jumlah_paket_aktif }}/20)
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="submit" class="btn-catat">
                                            Tugaskan Ulang
                                        </button>
                                    </form>

                                @else

                                    <form
                                        action="{{ route('admin.penugasan.retur', $paket->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Proses paket ini menjadi Retur?')"
                                    >
                                        @csrf

                                        <button type="submit" class="btn-retur">
                                            Proses Retur
                                        </button>
                                    </form>

                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-data">
                                Belum ada paket dengan status Gagal Kirim.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        <div class="section-note">
            Batas gagal kirim adalah 2 kali. Paket yang sudah mencapai percobaan kedua tidak dapat dikirim ulang dan harus diproses menjadi Retur.
        </div>

    </section>


    <!-- SETORAN COD -->
    <section class="panel" id="setoran-cod">

        <div class="panel-heading">
            <h2>Pencatatan setoran COD</h2>
            <p>Hanya paket COD berstatus Terkirim yang dapat dicatat sudah disetor.</p>
        </div>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>Nomor Resi</th>
                        <th>Kurir</th>
                        <th>Penerima</th>
                        <th>Nilai COD</th>
                        <th>Status Setoran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($setoranCODs as $item)

                        <tr>
                            <td class="resi">
                                {{ $item->nomor_resi }}
                            </td>

                            <td>
                                {{ $item->kurir?->kode_kurir ?? '-' }}
                                - {{ $item->kurir?->nama_kurir ?? '-' }}
                            </td>

                            <td>
                                {{ $item->nama_penerima }}
                            </td>

                            <td class="nominal">
                                Rp{{ number_format((float) $item->nominal_cod, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status-belum">
                                    Belum disetor
                                </span>
                            </td>

                            <td>
                                <form
                                    action="{{ route('admin.setoran-cod.store') }}"
                                    method="POST"
                                    onsubmit="return confirm('Catat setoran COD untuk paket ini?')"
                                >
                                    @csrf

                                    <input
                                        type="hidden"
                                        name="paket_id"
                                        value="{{ $item->id }}"
                                    >

                                    <button type="submit" class="btn-catat">
                                        Catat
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-data">
                                Belum ada paket COD terkirim yang menunggu setoran.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </section>

</main>


<script>
    const checkboxPaket = document.querySelectorAll('.paket-checkbox');

    // Hanya dropdown pada form penugasan awal yang memakai perhitungan muatan.
    const pilihanKurir = document.querySelectorAll(
        '#formPenugasan .kurir-select'
    );

    const formPenugasan = document.getElementById('formPenugasan');
    const btnTugaskan = document.getElementById('btnTugaskan');

    function periksaForm() {
        let valid = false;

        checkboxPaket.forEach(function(checkbox) {
            if (checkbox.checked) {
                valid = true;

                const id = checkbox.value;

                const select = document.querySelector(
                    '#formPenugasan .kurir-select[data-paket="' + id + '"]'
                );

                if (!select || !select.value) {
                    valid = false;
                }
            }
        });

        btnTugaskan.disabled = !valid;
    }

    pilihanKurir.forEach(function(select) {
        select.addEventListener('change', function() {
            const row = select.closest('tr');
            const option = select.options[select.selectedIndex];

            const jumlah = option && option.value
                ? parseInt(option.dataset.muatan || 0)
                : 0;

            row.querySelector('.muatan-text').textContent =
                jumlah + ' / 20';

            periksaForm();
        });
    });

    checkboxPaket.forEach(function(checkbox) {
        checkbox.addEventListener('change', periksaForm);
    });

    formPenugasan.addEventListener('submit', function(event) {
        let adaPaket = false;
        let valid = true;

        checkboxPaket.forEach(function(checkbox) {
            if (checkbox.checked) {
                adaPaket = true;

                const select = document.querySelector(
                    '#formPenugasan .kurir-select[data-paket="' + checkbox.value + '"]'
                );

                if (!select || !select.value) {
                    valid = false;
                }
            }
        });

        if (!adaPaket || !valid) {
            event.preventDefault();
            alert('Pilih paket dan kurir terlebih dahulu.');
            return;
        }

        pilihanKurir.forEach(function(select) {
            const checkbox = document.querySelector(
                '.paket-checkbox[value="' + select.dataset.paket + '"]'
            );

            if (!checkbox || !checkbox.checked) {
                select.disabled = true;
            }
        });
    });

    periksaForm();
</script>

</body>
</html>

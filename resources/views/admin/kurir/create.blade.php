
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Kurir | Priangan Kilat Express</title>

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
            min-height: 98px;
            background: #0c2d50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 4%;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 300px;
            text-decoration: none;
        }

        .brand img {
            width: 95px;
            height: 55px;
            object-fit: contain;
        }

        .brand-text h3 {
            color: #ff9b24;
            font-size: 15px;
            margin-bottom: 7px;
        }

        .brand-text p {
            color: #d2dfec;
            font-size: 11px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            flex: 1;
        }

        .nav-menu a {
            text-decoration: none;
            color: #ffffff;
            font-size: 14px;
            padding: 15px 17px;
            border-radius: 10px;
            white-space: nowrap;
            transition: .2s;
        }

        .nav-menu a.active,
        .nav-menu a:hover {
            background: #194c7a;
            font-weight: bold;
        }

        .profile {
            background: #19436c;
            border-radius: 10px;
            padding: 13px 22px;
            min-width: 130px;
            color: white;
            text-align: center;
        }

        .profile strong {
            display: block;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .profile span {
            font-size: 11px;
            color: #d2dfec;
        }

        /* CONTENT */
        .container {
            padding: 35px 5.5%;
            max-width: 1600px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 32px;
        }

        .page-heading h1 {
            font-size: 29px;
            color: #153c65;
            margin-bottom: 9px;
        }

        .page-heading p {
            color: #849bb5;
            font-size: 15px;
        }

        /* FORM CARD */
        .form-card {
            background: #ffffff;
            border: 1px solid #dce6f1;
            border-radius: 15px;
            padding: 30px;
            max-width: 950px;
        }

        .form-heading {
            margin-bottom: 27px;
        }

        .form-heading h2 {
            font-size: 20px;
            color: #173d65;
            margin-bottom: 8px;
        }

        .form-heading p {
            color: #91a2b6;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            color: #355675;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .form-group input {
            width: 100%;
            height: 48px;
            border: 1px solid #d8e3ef;
            border-radius: 9px;
            padding: 0 15px;
            font-size: 13px;
            color: #173b62;
            outline: none;
            background: #ffffff;
        }

        .form-group input:focus {
            border-color: #235582;
            box-shadow: 0 0 0 3px #23558215;
        }

        .form-group input[readonly] {
            background: #f1f5fa;
            color: #8295aa;
            cursor: not-allowed;
        }

        .form-hint {
            color: #91a2b6;
            font-size: 11px;
            margin-top: 8px;
        }

        .error-text {
            color: #c0392b;
            font-size: 11px;
            margin-top: 7px;
        }

        .alert-error {
            background: #ffebeb;
            color: #a52b2b;
            padding: 15px 18px;
            border-radius: 9px;
            margin-bottom: 22px;
            font-size: 12px;
        }

        .alert-error ul {
            padding-left: 20px;
            margin-top: 8px;
        }

        /* BUTTON */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            padding-top: 23px;
            border-top: 1px solid #e5ebf2;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 45px;
            padding: 0 24px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary {
            background: #082d54;
            color: white;
        }

        .btn-primary:hover {
            background: #174a78;
        }

        .btn-secondary {
            background: #edf3fa;
            color: #355675;
            border: 1px solid #d8e3ef;
        }

        .btn-secondary:hover {
            background: #dce7f3;
        }

        @media (max-width: 1100px) {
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
                padding: 25px 15px;
            }

            .brand {
                min-width: 0;
            }

            .brand img {
                width: 65px;
            }

            .nav-menu a {
                padding: 11px;
                font-size: 11px;
            }

            .form-card {
                padding: 19px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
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

       <a href="{{ route('admin.paket.index') }}">Paket</a>

        <a href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>

        <a href="{{ route('admin.kurir.index') }}" class="active">Kurir</a>

        <a href="{{ route('admin.penugasan.index') }}">Penugasan</a>

        <a href="{{ route('admin.penugasan.index') }}#setoran-cod">
            Setoran COD
        </a>
    </nav>

    <div class="profile">
        <strong>ADMIN</strong>
        <span>{{ auth()->user()->name ?? 'Administrator' }}</span>
    </div>

</header>

<main class="container">

    <div class="page-heading">
        <h1>Tambah Data Kurir</h1>
        <p>Tambahkan informasi kurir baru ke dalam sistem Priangan Kilat Express.</p>
    </div>

    <section class="form-card">

        <div class="form-heading">
            <h2>Formulir Data Kurir</h2>
            <p>Lengkapi informasi berikut untuk mendaftarkan kurir baru.</p>
        </div>

        @if($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data yang dimasukkan:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div style="background:#e8f7ed;color:#237443;padding:13px 16px;border-radius:8px;margin-bottom:20px;font-size:12px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.kurir.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="kode_kurir">Kode Kurir</label>

                <input
                    type="text"
                    id="kode_kurir"
                    value="Dibuat otomatis oleh sistem"
                    readonly
                >

                <p class="form-hint">
                    Kode kurir dibuat otomatis, misalnya KUR-001, KUR-002, dan seterusnya.
                </p>
            </div>

            <div class="form-group">
                <label for="nama_kurir">Nama Lengkap Kurir</label>

                <input
                    type="text"
                    id="nama_kurir"
                    name="nama_kurir"
                    value="{{ old('nama_kurir') }}"
                    placeholder="Masukkan nama lengkap kurir"
                    maxlength="100"
                    required
                >

                @error('nama_kurir')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="telepon">Nomor Telepon</label>

                <input
                    type="tel"
                    id="telepon"
                    name="telepon"
                    value="{{ old('telepon') }}"
                    placeholder="Contoh: 081234567890"
                    maxlength="20"
                    required
                >

                @error('telepon')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password minimal 8 karakter"
                    minlength="8"
                    required
                >

                <p class="form-hint">
                    Password awal digunakan kurir untuk masuk ke sistem.
                </p>

                @error('password')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Masukkan ulang password"
                    minlength="8"
                    required
                >
            </div>

            <div class="form-actions">

                <button type="submit" class="btn btn-primary">
                    Simpan Data Kurir
                </button>

                <a href="{{ route('admin.kurir.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </div>

        </form>

    </section>

</main>

</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Priangan Kilat Express</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            background: #f2f5fa;
            color: #102f53;
        }

        .login-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* PANEL KIRI */
        .brand-panel {
            width: 53.5%;
            background: #10345d;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 55px 12%;
        }

        .brand-content {
            width: 100%;
            max-width: 470px;
        }

        .brand-logo {
            width: 190px;
            height: 105px;
            object-fit: contain;
            object-position: left center;
            margin-bottom: 15px;
        }

        .brand-label {
            color: #ff9b24;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 17px;
        }

        .brand-title {
            font-size: 34px;
            line-height: 1.25;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .brand-description {
            color: #c1d0e2;
            font-size: 14px;
            line-height: 1.7;
        }

        .brand-divider {
            width: 100%;
            height: 1px;
            background: rgba(255,255,255,0.15);
            margin: 48px 0 25px;
        }

        .brand-small-label {
            color: #ff9b24;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .brand-access {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 13px;
        }

        .brand-note {
            color: #c1d0e2;
            font-size: 11px;
            line-height: 1.6;
        }

        /* PANEL KANAN */
        .form-panel {
            width: 46.5%;
            background: #f2f5fa;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border: 1px solid #dce5ef;
            border-radius: 20px;
            padding: 42px 38px 30px;
        }

        .login-title {
            font-size: 25px;
            color: #102f53;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: #8a9db4;
            font-size: 12px;
            margin-bottom: 38px;
        }

        .form-label {
            display: block;
            font-size: 11px;
            color: #6d829c;
            margin-bottom: 10px;
        }

        /* PILIHAN ROLE */
        .role-selector {
            display: flex;
            padding: 5px;
            background: #f3f6fb;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            margin-bottom: 28px;
            gap: 5px;
        }

        .role-option {
            flex: 1;
            position: relative;
            cursor: pointer;
        }

        .role-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .role-option span {
            display: block;
            text-align: center;
            padding: 10px;
            font-size: 11px;
            font-weight: bold;
            color: #71849c;
            border-radius: 7px;
            transition: 0.2s;
        }

        .role-option input:checked + span {
            background: #102f53;
            color: white;
        }

        /* INPUT */
        .form-group {
            margin-bottom: 25px;
        }

        .form-control {
            width: 100%;
            height: 45px;
            border: 1px solid #d9e3ef;
            border-radius: 10px;
            padding: 0 15px;
            outline: none;
            color: #102f53;
            font-size: 12px;
            background: white;
        }

        .form-control::placeholder {
            color: #a9b8ca;
        }

        .form-control:focus {
            border-color: #244f7b;
        }

        /* TOMBOL */
        .login-button {
            width: 100%;
            height: 47px;
            background: #102f53;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #194875;
        }

        .login-error {
            color: #dc3545;
            font-size: 12px;
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .validation-error {
            color: #dc3545;
            font-size: 11px;
            margin-top: 7px;
        }

        .forgot-password {
            text-align: center;
            color: #8a9db4;
            font-size: 11px;
            margin-top: 30px;
        }

        .copyright {
            text-align: center;
            color: #8a9db4;
            font-size: 10px;
            margin-top: 18px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .brand-panel,
            .form-panel {
                width: 100%;
            }

            .brand-panel {
                padding: 35px 30px;
            }

            .brand-logo {
                width: 150px;
                height: 80px;
            }

            .brand-title {
                font-size: 27px;
            }

            .brand-divider {
                margin: 25px 0 20px;
            }

            .form-panel {
                padding: 35px 20px;
            }

            .login-card {
                max-width: 440px;
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- PANEL BRANDING KIRI -->
    <section class="brand-panel">
        <div class="brand-content">

            <img
                src="{{ asset('image/logo_pke.png') }}"
                alt="Logo Priangan Kilat Express"
                class="brand-logo"
            >

            <p class="brand-label">PRIANGAN KILAT</p>

            <h1 class="brand-title">
                Pengiriman lebih<br>
                teratur dan terpantau.
            </h1>

            <p class="brand-description">
                Kelola operasional ekspedisi dalam satu sistem.
            </p>

            <div class="brand-divider"></div>

            <p class="brand-small-label">
                AKSES SISTEM INTERNAL
            </p>

            <p class="brand-access">
                Admin • Manajer
            </p>

            <p class="brand-note">
                Halaman cek resi tersedia untuk pelanggan tanpa login.
            </p>

        </div>
    </section>

    <!-- PANEL FORM KANAN -->
    <section class="form-panel">

        <div class="login-card">

            <h2 class="login-title">
                Selamat datang kembali
            </h2>

            <p class="login-subtitle">
                Masuk untuk melanjutkan pekerjaan Anda.
            </p>

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                @if ($errors->has('login'))
                    <div class="login-error">
                        {{ $errors->first('login') }}
                    </div>
                @endif

                <label class="form-label">Masuk sebagai</label>

                <div class="role-selector">

                    <label class="role-option">
                        <input
                            type="radio"
                            name="role"
                            value="Admin"
                            {{ old('role', 'Admin') === 'Admin' ? 'checked' : '' }}
                        >
                        <span>Admin</span>
                    </label>

                    <label class="role-option">
                        <input
                            type="radio"
                            name="role"
                            value="Manajer"
                            {{ old('role') === 'Manajer' ? 'checked' : '' }}
                        >
                        <span>Manajer</span>
                    </label>

                </div>

                @error('role')
                    <p class="validation-error">{{ $message }}</p>
                @enderror

                <div class="form-group">
                    <label for="username" class="form-label">
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        required
                        autocomplete="username"
                    >

                    @error('username')
                        <p class="validation-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >

                    @error('password')
                        <p class="validation-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="login-button">
                    Masuk ke Dashboard
                </button>

            </form>

            <p class="forgot-password">
                Lupa password? Hubungi administrator.
            </p>

            <p class="copyright">
                © Priangan Kilat Express
            </p>

        </div>

    </section>

</div>

</body>
</html>

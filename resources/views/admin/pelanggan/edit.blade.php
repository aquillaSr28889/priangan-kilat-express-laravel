<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan - Priangan Kilat Express</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f3f6fb; color: #1d3b60; }
        .sidebar {
            width: 230px; height: 100vh; position: fixed; top: 0; left: 0;
            background: #1b3b60; color: white; padding: 25px 14px;
            display: flex; flex-direction: column;
        }
        .brand { height: 60px; padding: 0 14px 15px; border-bottom: 1px solid #ffffff25; margin-bottom: 15px; }
        .brand strong { display: block; font-size: 17px; }
        .brand small { font-size: 11px; color: #b8c9df; }
        .nav-menu { display: flex; flex-direction: column; gap: 8px; }
        .nav-menu a { color: #c5d2e2; text-decoration: none; padding: 13px 17px; border-radius: 9px; font-size: 14px; }
        .nav-menu a.active { background: #315477; color: white; font-weight: bold; }
        .footer { margin-top: auto; padding: 10px 14px; font-size: 11px; color: #b8c9df; }
        .main { margin-left: 230px; min-height: 100vh; }
        .topbar {
            height: 74px; background: white; padding: 15px 36px;
            display: flex; justify-content: space-between; align-items: flex-start;
            border-bottom: 1px solid #e8edf4;
        }
        .topbar h2 { font-size: 20px; margin-bottom: 6px; }
        .breadcrumb { color: #8192aa; font-size: 11px; }
        .admin-name { font-size: 13px; font-weight: bold; padding-top: 5px; }
        .content { padding: 30px 36px; }
        .description { color: #8192aa; font-size: 13px; margin-bottom: 20px; }
        .form-card {
            background: white; border: 1px solid #e1e8f0;
            border-radius: 11px; padding: 25px; max-width: 850px;
        }
        .form-card h3 { font-size: 15px; margin-bottom: 22px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 12px; font-weight: bold; margin-bottom: 9px; }
        input, textarea {
            width: 100%; padding: 12px 13px; border: 1px solid #dce4ee;
            border-radius: 7px; font-size: 13px; outline: none; font-family: Arial, sans-serif;
        }
        input:focus, textarea:focus { border-color: #315477; }
        textarea { min-height: 110px; resize: vertical; }
        .error { color: #bd3333; font-size: 11px; margin-top: 6px; }
        .actions { display: flex; gap: 10px; margin-top: 25px; flex-wrap: wrap; }
        .btn {
            display: inline-block; padding: 12px 25px; border-radius: 7px;
            text-decoration: none; border: 0; cursor: pointer; font-size: 12px; font-weight: bold;
        }
        .btn-primary { background: #1b3b60; color: white; }
        .btn-secondary { background: #edf1f6; color: #52677f; }
        .btn-danger { background: #c94343; color: white; }
        @media(max-width: 800px) {
            .sidebar { width: 180px; }
            .main { margin-left: 180px; }
            .content { padding: 20px 15px; }
            .topbar { padding: 15px; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">
        <strong>PRIANGAN KILAT</strong>
        <small>EXPRESS</small>
    </div>
    <nav class="nav-menu">
        <a href="{{ route('admin.dashboard') }}">▦ &nbsp; Dashboard</a>
        <a href="{{ route('admin.pelanggan.index') }}" class="active">◯ &nbsp; Data Pelanggan</a>
        <a href="#">♙ &nbsp; Data Kurir</a>
        <a href="{{ route('admin.paket.index') }}">□ &nbsp; Data Paket</a>
        <a href="#">⇄ &nbsp; Penugasan Kurir</a>
        <a href="#">⌁ &nbsp; Tarif Pengiriman</a>
        <a href="#">◇ &nbsp; Setoran COD</a>
        <a href="#">▤ &nbsp; Laporan</a>
    </nav>
    <div class="footer">Priangan Kilat Express</div>
</aside>

<main class="main">
    <header class="topbar">
        <div>
            <h2>Edit Data Pelanggan</h2>
            <div class="breadcrumb">Beranda / Data Pelanggan / Edit Data</div>
        </div>
        <div class="admin-name">Admin</div>
    </header>

    <section class="content">
        <p class="description">Perbarui informasi pelanggan yang tersimpan dalam sistem.</p>

        <div class="form-card">
            <h3>Informasi Pelanggan</h3>

            <form action="{{ route('admin.pelanggan.update', $pelanggan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_pelanggan">Nama Pelanggan</label>
                    <input type="text" id="nama_pelanggan" name="nama_pelanggan"
                           value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" required>
                    @error('nama_pelanggan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="telepon">Nomor Telepon</label>
                    <input type="text" id="telepon" name="telepon"
                           value="{{ old('telepon', $pelanggan->telepon) }}" required>
                    @error('telepon')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                    @error('alamat')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>

            <form action="{{ route('admin.pelanggan.destroy', $pelanggan->id) }}"
                  method="POST" style="margin-top:15px;"
                  onsubmit="return confirm('Yakin ingin menghapus data pelanggan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus Pelanggan</button>
            </form>
        </div>
    </section>
</main>

</body>
</html>

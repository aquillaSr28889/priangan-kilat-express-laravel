# PRIANGAN KILAT EXPRESS (PKE)

**Priangan Kilat Express (PKE)** merupakan aplikasi web Sistem Informasi Manajemen Ekspedisi berbasis Laravel yang digunakan untuk mengelola kegiatan operasional pengiriman barang.

Aplikasi ini menyediakan pengelolaan data paket, pelanggan, kurir, penugasan pengiriman, setoran COD, tarif pengiriman, laporan, serta pelacakan paket berdasarkan nomor resi.

## Teknologi yang Digunakan

- **PHP:** 8.2 atau lebih baru
- **Framework:** Laravel 12
- **Database:** MySQL / MariaDB
- **Frontend:** Blade, Vite, Tailwind CSS, dan JavaScript
- **ORM:** Laravel Eloquent
- **Autentikasi:** Session Authentication

## Fitur Aplikasi

### 1. Fitur Umum

- Login dan logout pengguna.
- Halaman pelacakan paket untuk publik.
- Pencarian status pengiriman menggunakan nomor resi.

### 2. Hak Akses Admin

- Dashboard Admin.
- Input dan pengelolaan data paket.
- Pengelolaan data pelanggan.
- Pengelolaan data kurir, termasuk status aktif dan nonaktif.
- Penugasan paket kepada kurir.
- Pencatatan setoran COD.
- Import data kurir, pelanggan, dan paket melalui file CSV.

### 3. Hak Akses Manajer

- Dashboard Manajer.
- Melihat dan memperbarui tarif pengiriman.
- Melihat laporan pengiriman.
- Melihat rekap setoran COD.

**Catatan:** Hak akses setiap halaman mengikuti pemeriksaan role pada aplikasi. Menyembunyikan menu saja tidak cukup untuk mengamankan suatu fitur.

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

1. PHP versi 8.2 atau lebih baru.
2. Composer.
3. MySQL atau MariaDB.
4. Node.js dan NPM.
5. Git untuk pengelolaan versi (opsional).

Laragon dapat digunakan sebagai lingkungan pengembangan lokal pada Windows.

## Instalasi dan Konfigurasi

### 1. Menyiapkan Project

Letakkan folder project di direktori web Laragon, misalnya:

```text
C:\laragon\www\pke-laravel
```

Buka terminal pada direktori project tersebut.

### 2. Menginstal Dependency PHP

Jalankan perintah:

```bash
composer install
```

### 3. Menyiapkan File Environment

Jika file `.env` belum tersedia, salin file `.env.example` menjadi `.env` menggunakan perintah:

```bash
copy .env.example .env
```

Kemudian buat application key:

```bash
php artisan key:generate
```

### 4. Membuat Database

Buat database MySQL baru melalui phpMyAdmin atau HeidiSQL.

Contoh nama database:

```text
pke_laravel
```

Selanjutnya, sesuaikan konfigurasi database pada file `.env`:

```env
APP_NAME="Priangan Kilat Express"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://pke-laravel.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pke_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `APP_URL`, nama database, username, dan password berdasarkan konfigurasi Laragon masing-masing.

### 5. Menjalankan Migration dan Seeder

Jalankan:

```bash
php artisan migrate --seed
```

Perintah tersebut akan membuat tabel berdasarkan file migration dan menjalankan data awal yang terdaftar pada `DatabaseSeeder`, termasuk role serta akun awal Admin dan Manajer apabila seeder terkait telah didaftarkan.

**Informasi akun:**

Akun awal dibuat melalui `AdminManajerSeeder`. Informasi password tidak dicantumkan dalam dokumentasi ini. Periksa konfigurasi seeder pada lingkungan lokal atau gunakan mekanisme reset password yang tersedia.

Ganti password awal sebelum aplikasi digunakan pada lingkungan nyata.

### 6. Menginstal Dependency Frontend

Jalankan:

```bash
npm install
```

Untuk membuat aset frontend:

```bash
npm run build
```

Selama proses pengembangan tampilan, gunakan:

```bash
npm run dev
```

### 7. Menjalankan Aplikasi

Jalankan aplikasi menggunakan perintah:

```bash
php artisan serve
```

Buka alamat berikut melalui browser:

[http://127.0.0.1:8000](http://127.0.0.1:8000)

Jika menggunakan virtual host Laragon, buka alamat sesuai konfigurasi `APP_URL`.

## Perintah yang Sering Digunakan

| Perintah | Fungsi |
|---|---|
| `php artisan route:list` | Melihat daftar route |
| `php artisan migrate:status` | Melihat status migration |
| `php artisan migrate` | Menjalankan migration |
| `php artisan optimize:clear` | Membersihkan cache aplikasi |
| `php artisan test` | Menjalankan pengujian aplikasi |

## Struktur Folder Penting

```text
pke-laravel/
│
├── app/
│   ├── Http/
│   │   └── Controllers/     # Controller aplikasi
│   ├── Models/              # Model Eloquent
│   └── Services/            # Logika layanan aplikasi
│
├── database/
│   ├── migrations/          # Struktur tabel database
│   └── seeders/             # Data awal aplikasi
│
├── resources/
│   └── views/
│       ├── admin/           # Halaman Admin
│       ├── manajer/         # Halaman Manajer
│       └── public/           # Halaman publik dan tracking
│
├── routes/
│   └── web.php              # Route aplikasi web
│
├── .env.example
├── composer.json
├── package.json
└── README.md
```

## Konfigurasi Integrasi Layanan Wilayah

Apabila fitur layanan API wilayah digunakan, alamat layanan dan API key disimpan pada file `.env` lokal menggunakan variabel konfigurasi yang dibaca oleh aplikasi.

Contoh:

```env
LAYANAN_URL=
LAYANAN_API_KEY=
```

Isi nilai konfigurasi sesuai dokumentasi dan kredensial layanan yang digunakan.

**Penting:** Jangan menuliskan API key asli, password, atau kredensial database ke dalam README, source code yang dipublikasikan, maupun repository Git.

## Catatan Keamanan dan Git

- Jangan mengunggah file `.env` ke repository.
- Jangan menyimpan password dan API key asli di dalam source code.
- Pastikan `.env` tercantum dalam `.gitignore`.
- Gunakan `.env.example` untuk memberikan contoh konfigurasi tanpa informasi rahasia.
- Periksa perubahan sebelum melakukan commit menggunakan `git status` dan `git diff`.
- Jangan menggunakan `git add .env` atau memaksa file rahasia masuk ke repository.

## Status Integrasi Android

Aplikasi web Laravel PKE direncanakan menjadi backend dan sumber data untuk aplikasi Android Kurir PKE.

Integrasi Android dengan Laravel direncanakan menggunakan REST API agar aplikasi Android dapat mengambil dan memperbarui data melalui backend.

Beberapa data yang direncanakan untuk diintegrasikan meliputi:

- Autentikasi akun kurir.
- Identitas dan profil kurir.
- Daftar dan detail paket.
- Status pengiriman.
- Riwayat pengantaran.
- Data setoran COD.

Integrasi tersebut perlu diuji setelah endpoint API dan mekanisme autentikasi Android tersedia.

**Catatan:** Route pada `routes/web.php` merupakan route web dan tidak otomatis menjadi REST API untuk aplikasi Android.

## Informasi Proyek

| Keterangan | Informasi |
|---|---|
| Nama Proyek | Priangan Kilat Express (PKE) |
| Jenis Aplikasi | Sistem Informasi Manajemen Ekspedisi |
| Platform | Web |
| Framework | Laravel 12 |
| Bahasa Pemrograman | PHP |
| Database | MySQL / MariaDB |
| Frontend | Blade, Tailwind CSS, JavaScript |

---

**Priangan Kilat Express (PKE)**
*Sistem Informasi Manajemen Ekspedisi Berbasis Web*

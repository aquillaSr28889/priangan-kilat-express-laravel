# PRIANGAN KILAT EXPRESS (PKE)

**Priangan Kilat Express (PKE)** merupakan Sistem Informasi Manajemen Ekspedisi yang dikembangkan untuk membantu pengelolaan kegiatan operasional pengiriman barang secara terintegrasi.

Sistem ini terdiri dari aplikasi web dan aplikasi Android Kurir. Aplikasi web digunakan oleh Admin dan Manajer untuk mengelola data serta memantau kegiatan operasional ekspedisi, sedangkan aplikasi Android digunakan oleh Kurir untuk menerima informasi paket dan memperbarui status pengiriman.

Kedua aplikasi terhubung melalui REST API dengan Laravel sebagai backend utama dan MySQL sebagai database penyimpanan data.

## Teknologi yang Digunakan

### 1. Aplikasi Web

- **Bahasa Pemrograman:** PHP 8.2 atau lebih baru.
- **Framework:** Laravel 12.
- **Database:** MySQL.
- **Frontend:** HTML, CSS, Bootstrap 5, JavaScript, dan Blade Template.
- **ORM:** Laravel Eloquent.
- **Autentikasi Web:** Laravel Session Authentication.
- **Autentikasi API:** Laravel Sanctum.

### 2. Aplikasi Android Kurir

- **Bahasa Pemrograman:** Kotlin.
- **Layout:** XML.
- **Komunikasi API:** Retrofit.
- **Format Pertukaran Data:** JSON.
- **Backend:** Laravel REST API.

### 3. Perangkat Pengembangan

- Visual Studio Code.
- Android Studio.
- Laragon.
- Composer.
- Node.js dan NPM.
- MySQL.
- Postman.

## Fitur Aplikasi

### 1. Fitur Umum

- Login dan logout pengguna.
- Pelacakan paket secara publik menggunakan nomor resi.
- Pencarian informasi dan status pengiriman paket.
- Pengelolaan data pengiriman secara terpusat.

### 2. Hak Akses Admin

Admin bertanggung jawab terhadap pengelolaan operasional utama ekspedisi.

Fitur yang tersedia:

- Dashboard Admin untuk melihat ringkasan operasional.
- Input dan pengelolaan data paket.
- Pengelolaan data pelanggan.
- Pengelolaan data kurir.
- Mengaktifkan dan menonaktifkan akun kurir.
- Penugasan paket kepada kurir.
- Pencatatan dan pengelolaan setoran COD.
- Import data kurir, pelanggan, dan paket melalui file CSV.
- Pemantauan informasi dan status paket.

### 3. Hak Akses Manajer

Manajer bertanggung jawab terhadap pemantauan dan evaluasi kegiatan operasional ekspedisi.

Fitur yang tersedia:

- Dashboard Manajer.
- Melihat ringkasan jumlah paket dan pendapatan.
- Melihat status pengiriman paket.
- Melihat dan memperbarui tarif pengiriman.
- Melihat laporan pengiriman berdasarkan periode.
- Melihat rekap pendapatan pengiriman.
- Melihat rekap setoran COD.
- Memantau jumlah COD yang belum disetorkan.

### 4. Hak Akses Kurir (Aplikasi Android)

Kurir menggunakan aplikasi Android untuk menjalankan kegiatan pengantaran paket.

Fitur yang tersedia:

- Login menggunakan kode kurir dan password.
- Mengganti password akun kurir.
- Melihat daftar paket yang ditugaskan.
- Melihat detail informasi paket.
- Memperbarui status pengiriman.
- Melihat riwayat pengantaran.
- Melihat data COD.

### 5. Integrasi Web dan Android

Aplikasi web dan Android terhubung menggunakan REST API dengan Laravel sebagai backend utama.

Proses integrasi meliputi:

1. Admin melakukan penugasan paket kepada kurir melalui aplikasi web.
2. Data paket yang ditugaskan tersimpan pada database Laravel.
3. Kurir login melalui aplikasi Android menggunakan akun yang telah terdaftar.
4. Aplikasi Android mengambil data paket melalui REST API.
5. Kurir memperbarui status pengiriman melalui aplikasi Android.
6. Perubahan status dikirim ke backend Laravel dan disimpan ke database.
7. Admin dan Manajer dapat memantau perubahan data melalui aplikasi web.

Autentikasi API menggunakan Laravel Sanctum dengan token untuk membatasi akses berdasarkan akun kurir.

**Catatan:** Setiap pengguna memiliki hak akses sesuai dengan perannya. Pemeriksaan hak akses dilakukan pada backend, bukan hanya dengan menyembunyikan menu pada tampilan aplikasi.

## Alur Status Pengiriman

Status pengiriman digunakan untuk memantau proses perjalanan paket.

Status yang digunakan dalam sistem meliputi:

- Diterima.
- Menunggu Penugasan.
- Transit.
- Dikirim.
- Terkirim.
- Diterima.
- Gagal Kirim.
- Retur.

Perubahan status mengikuti proses operasional dan aturan yang diterapkan pada aplikasi.

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

1. PHP versi 8.2 atau lebih baru.
2. Composer.
3. MySQL.
4. Node.js dan NPM.
5. Laragon atau lingkungan server PHP lainnya.
6. Android Studio untuk menjalankan dan mengembangkan aplikasi Android.
7. Visual Studio Code atau editor kode lainnya.

Laragon digunakan sebagai lingkungan pengembangan lokal pada Windows.

## Instalasi dan Konfigurasi Aplikasi Web

### 1. Menyiapkan Project

Letakkan folder proyek Laravel pada direktori web Laragon.

Contoh lokasi:

```text
C:\laragon\www\pke-laravel
```

Buka terminal pada direktori proyek tersebut.

### 2. Menginstal Dependency PHP

Jalankan perintah:

```bash
composer install
```

### 3. Menyiapkan File Environment

Jika file `.env` belum tersedia, salin file `.env.example` menjadi `.env`.

Pada Windows, gunakan:

```bash
copy .env.example .env
```

Kemudian buat application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Buat database MySQL dengan nama:

```text
db_pke_laravel
```

Selanjutnya, sesuaikan konfigurasi pada file `.env`:

```env
APP_NAME="Priangan Kilat Express"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_pke_laravel
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username, password, dan alamat aplikasi berdasarkan konfigurasi lingkungan pengembangan masing-masing.

**Penting:** Jika menggunakan database proyek yang sudah berisi data operasional PKE, gunakan database tersebut dan jangan membuat database kosong atau menjalankan perintah yang menghapus maupun mengatur ulang seluruh data.

### 5. Migration dan Seeder

Untuk instalasi baru, jalankan:

```bash
php artisan migrate --seed
```

Perintah tersebut menjalankan migration dan seeder yang telah didaftarkan pada aplikasi.

Data awal, seperti role dan akun Admin maupun Manajer, mengikuti konfigurasi seeder yang tersedia di dalam proyek.

**Perhatian:** Jangan menjalankan `migrate:fresh`, `migrate:refresh`, atau perintah penghapusan database pada database operasional yang sudah berisi data proyek.

Jika database sudah tersedia dan telah memiliki tabel serta data, periksa terlebih dahulu status migration:

```bash
php artisan migrate:status
```

### 6. Menginstal Dependency Frontend

Jalankan:

```bash
npm install
```

Untuk menjalankan proses pengembangan frontend:

```bash
npm run dev
```

Untuk membuat aset frontend:

```bash
npm run build
```

### 7. Menjalankan Aplikasi Web

Jalankan Laravel menggunakan:

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

Jika menggunakan virtual host Laragon, akses alamat sesuai konfigurasi server lokal.

## Instalasi dan Konfigurasi Aplikasi Android Kurir

### 1. Menyiapkan Project Android

Buka Android Studio dan pilih **Open**.

Pilih folder proyek Android Kurir:

```text
PrianganKilatExpress
```

Tunggu hingga proses Gradle Sync selesai.

### 2. Konfigurasi API

Aplikasi Android menggunakan Retrofit untuk berkomunikasi dengan backend Laravel.

Konfigurasi alamat server berada pada file:

```text
app/src/main/java/com/pke/kurir/network/ApiClient.kt
```

Sesuaikan `BASE_URL` dengan alamat server Laravel.

Contoh:

```kotlin
private const val BASE_URL = "http://192.168.1.8:8000/api/"
```

Alamat IP tersebut hanya contoh. Gunakan alamat IP komputer yang menjalankan Laravel jika aplikasi diuji melalui perangkat Android fisik dalam jaringan Wi-Fi yang sama.

Pastikan server Laravel dapat diakses oleh perangkat Android.

### 3. Menjalankan Server untuk Pengujian Android

Jika menggunakan perangkat Android fisik, jalankan Laravel dengan perintah:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Pastikan komputer dan perangkat Android terhubung ke jaringan yang sama serta firewall mengizinkan koneksi yang diperlukan.

### 4. Menjalankan Aplikasi Android

1. Hubungkan perangkat Android atau emulator.
2. Pastikan konfigurasi alamat API sudah benar.
3. Jalankan proses Gradle Sync.
4. Klik tombol Run pada Android Studio.
5. Login menggunakan akun kurir yang telah dibuat oleh Admin.

## Struktur Folder Penting

### Struktur Aplikasi Web Laravel

```text
pke-laravel/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AdminController.php
│   │       ├── KurirController.php
│   │       ├── ManajerController.php
│   │       ├── AuthKurirController.php
│   │       └── ApiKurirPaketController.php
│   │
│   └── Models/
│       ├── User.php
│       ├── Kurir.php
│       ├── Paket.php
│       ├── Pelanggan.php
│       └── SetoranCOD.php
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── resources/
│   └── views/
│       ├── admin/
│       ├── manajer/
│       └── public/
│
├── routes/
│   ├── web.php
│   └── api.php
│
├── .env.example
├── composer.json
├── package.json
└── README.md
```

### Struktur Aplikasi Android

```text
PrianganKilatExpress/
│
└── app/
    └── src/
        └── main/
            ├── java/
            │   └── com/
            │       └── pke/
            │           └── kurir/
            │               ├── network/
            │               └── ...
            │
            ├── res/
            │   ├── layout/
            │   ├── drawable/
            │   └── values/
            │
            └── AndroidManifest.xml
```

Struktur folder dapat berkembang mengikuti penambahan fitur dan kebutuhan pengembangan aplikasi.

## API Aplikasi Kurir

Aplikasi Android berkomunikasi dengan backend Laravel melalui endpoint API.

Endpoint yang digunakan meliputi:

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/tes` | Menguji koneksi API |
| POST | `/api/kurir/login` | Login kurir |
| POST | `/api/kurir/ganti-password` | Mengganti password |
| POST | `/api/kurir/logout` | Logout kurir |
| GET | `/api/kurir/paket` | Melihat daftar paket |
| GET | `/api/kurir/paket/{id}` | Melihat detail paket |
| PATCH | `/api/kurir/paket/{id}/status` | Memperbarui status paket |
| GET | `/api/kurir/riwayat` | Melihat riwayat pengantaran |
| GET | `/api/kurir/cod` | Melihat data COD |

Endpoint yang memerlukan autentikasi menggunakan middleware `auth:sanctum` dan token akses kurir.

## Perintah yang Sering Digunakan

| Perintah | Fungsi |
|---|---|
| `php artisan route:list` | Melihat daftar route |
| `php artisan migrate:status` | Melihat status migration |
| `php artisan migrate` | Menjalankan migration yang belum diterapkan |
| `php artisan optimize:clear` | Membersihkan cache aplikasi |
| `php artisan test` | Menjalankan pengujian aplikasi |
| `composer install` | Menginstal dependency PHP |
| `npm install` | Menginstal dependency frontend |
| `npm run dev` | Menjalankan pengembangan frontend |
| `npm run build` | Membuat aset frontend untuk produksi |

## Konfigurasi Layanan Eksternal

Jika aplikasi menggunakan layanan API wilayah atau layanan eksternal lainnya, alamat layanan dan API key disimpan melalui konfigurasi environment pada file `.env`.

Contoh:

```env
LAYANAN_URL=
LAYANAN_API_KEY=
```

Nama variabel harus disesuaikan dengan konfigurasi yang benar-benar digunakan oleh aplikasi.

**Penting:** Jangan mencantumkan API key asli, password, token autentikasi, atau kredensial database pada README maupun repository publik.

## Catatan Keamanan dan Git

- Jangan mengunggah file `.env` ke repository.
- Jangan menyimpan password dan API key asli di dalam source code.
- Pastikan file `.env` tercantum dalam `.gitignore`.
- Gunakan `.env.example` untuk memberikan contoh konfigurasi tanpa informasi rahasia.
- Jangan membagikan token autentikasi kurir.
- Gunakan pemeriksaan hak akses pada backend untuk setiap fitur yang membutuhkan pembatasan role.
- Periksa perubahan sebelum melakukan commit menggunakan `git status` dan `git diff`.
- Jangan memaksa file rahasia masuk ke repository Git.

## Informasi Proyek

| Keterangan | Informasi |
|---|---|
| Nama Proyek | Priangan Kilat Express (PKE) |
| Jenis Aplikasi | Sistem Informasi Manajemen Ekspedisi |
| Platform | Web dan Android |
| Backend | Laravel 12 |
| Bahasa Pemrograman Web | PHP |
| Bahasa Pemrograman Android | Kotlin |
| Database | MySQL |
| Frontend Web | Blade, Bootstrap 5, JavaScript |
| Komunikasi API | REST API |
| Autentikasi API | Laravel Sanctum |
| HTTP Client Android | Retrofit |
| Lingkungan Pengembangan | Laragon dan Android Studio |

---

**Priangan Kilat Express (PKE)**

*Sistem Informasi Manajemen Ekspedisi Terintegrasi*

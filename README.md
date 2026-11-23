# PRIANGAN KILAT EXPRESS (PKE)

**Sistem Informasi Manajemen Ekspedisi Berbasis Web dan Android**

Repository: https://github.com/aquillaSr28889/priangan-kilat-express-laravel

---

# 1. Ringkasan

Priangan Kilat Express (PKE) merupakan sistem informasi manajemen ekspedisi yang dikembangkan untuk membantu proses operasional pengiriman paket, mulai dari pencatatan paket masuk, perhitungan ongkos kirim, pengelolaan pelanggan dan kurir, penugasan pengiriman, hingga pencatatan setoran COD.

Sistem ini terdiri dari website berbasis Laravel yang digunakan oleh Admin dan Manajer, serta aplikasi Android yang digunakan oleh Kurir. Kedua aplikasi terhubung melalui REST API dan menggunakan database MySQL yang sama.

Sistem ini dibuat untuk membantu menggantikan pencatatan manual agar pengelolaan pengiriman lebih terstruktur, mengurangi kesalahan nomor resi, mengotomatisasi perhitungan ongkos kirim, membatasi jumlah paket yang dibawa kurir, serta mempermudah pemantauan status pengiriman dan pencatatan setoran COD.

Terdapat tiga jenis pengguna utama:

1. **Admin:** Mengelola data pelanggan, kurir, paket, penugasan, import CSV, dan pencatatan setoran COD.
2. **Manajer:** Mengelola tarif pengiriman berdasarkan zona serta melihat laporan pengiriman, pendapatan, dan rekap COD.
3. **Kurir:** Mengakses paket yang ditugaskan melalui aplikasi Android, memperbarui status pengiriman, melihat riwayat pengantaran, dan memantau COD.

Pelanggan juga dapat melakukan pengecekan status pengiriman menggunakan nomor resi melalui halaman tracking publik tanpa harus login.

# 2. Teknologi

Teknologi yang digunakan dalam pengembangan sistem Priangan Kilat Express:

- **Bahasa Pemrograman Backend:** PHP 8.2.12.
- **Framework Backend:** Laravel 12.72.0.
- **Database:** MySQL.
- **ORM:** Laravel Eloquent.
- **Frontend Web:** Blade Template, HTML, CSS, dan JavaScript.
- **REST API:** Penghubung website Laravel dengan aplikasi Android.
- **Autentikasi API:** Laravel Sanctum menggunakan bearer token.
- **Aplikasi Android:** Kotlin dan XML.
- **Komunikasi Android:** Retrofit.
- **Lingkungan Pengembangan:** Laragon, Visual Studio Code, dan Android Studio.
- **Pengujian API:** Postman.

# 3. Cara Menjalankan Server

Berikut langkah-langkah untuk menjalankan website Priangan Kilat Express di komputer lokal.

### 1. Persiapan database

- Buka aplikasi Laragon.
- Klik **Start All** untuk menjalankan layanan yang diperlukan.
- Buka phpMyAdmin atau pengelola database MySQL.
- Buat database baru untuk proyek PKE.
- Sesuaikan nama database dengan konfigurasi pada file `.env`.

### 2. Clone repository

Buka terminal atau Command Prompt, kemudian jalankan:

```bash
git clone https://github.com/aquillaSr28889/priangan-kilat-express-laravel.git
```

Masuk ke folder proyek:

```bash
cd priangan-kilat-express-laravel
```

### 3. Instal dependensi Laravel

Jalankan:

```bash
composer install
```

Buat file `.env` berdasarkan file contoh:

```bash
copy .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi database

Buka file `.env`, kemudian sesuaikan konfigurasi database dengan MySQL lokal:

```env
APP_NAME="Priangan Kilat Express"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_pke
DB_USERNAME=root
DB_PASSWORD=
```

Ganti `nama_database_pke` sesuai nama database yang telah dibuat.

Sesuaikan juga konfigurasi API eksternal yang digunakan oleh sistem apabila diperlukan. Jangan memasukkan API key, APP_KEY, atau password asli ke repository publik.

### 5. Jalankan migrasi database

Pastikan database yang digunakan sudah benar, kemudian jalankan:

```bash
php artisan migrate
```

Jika proyek menyediakan seeder untuk akun atau data awal, jalankan sesuai kebutuhan:

```bash
php artisan db:seed
```

### 6. Jalankan server Laravel

Agar website dapat diakses melalui komputer dan aplikasi Android dalam jaringan yang sama, jalankan:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Alamat akses lokal:

- **Tracking Publik:** `http://127.0.0.1:8000`
- **Login Website:** `http://127.0.0.1:8000/login`
- **Dashboard Admin:** `http://127.0.0.1:8000/admin/dashboard`
- **Dashboard Manajer:** `http://127.0.0.1:8000/manajer/dashboard`

# 4. Cara Memasang dan Menghubungkan APK Android

Aplikasi Android PKE digunakan oleh kurir untuk menjalankan aktivitas pengantaran paket dan berkomunikasi dengan server Laravel melalui REST API.

### 1. Persiapan jaringan

- Jalankan server Laravel pada laptop.
- Pastikan HP Android dan laptop terhubung melalui jaringan hotspot atau Wi-Fi yang sama.
- Cari alamat IPv4 laptop melalui Command Prompt menggunakan perintah:

```bash
ipconfig
```

### 2. Konfigurasi alamat server API

Buka project Android melalui Android Studio.

Cari file `ApiClient.kt`, kemudian sesuaikan alamat server dengan IP laptop.

Konfigurasi IP laptop saat ini:

```kotlin
private const val BASE_URL = "http://10.23.5.102:8000/api/"
```

Alamat tersebut merupakan IP yang terlihat pada konfigurasi jaringan laptop saat dokumentasi ini dibuat. Jika IP berubah, sesuaikan kembali alamatnya.

Jangan menggunakan `localhost` atau `127.0.0.1` sebagai alamat server ketika aplikasi dijalankan melalui HP fisik.

### 3. Jalankan aplikasi Android

- Buka project Android melalui Android Studio.
- Pastikan konfigurasi alamat API sudah sesuai.
- Hubungkan HP Android atau gunakan emulator.
- Jalankan aplikasi melalui Android Studio atau instal APK yang telah dibangun.

### 4. Proses login kurir

Kurir melakukan login menggunakan kode kurir dan password yang telah dibuat oleh Admin.

Setelah login berhasil, aplikasi menerima token autentikasi Sanctum yang digunakan untuk mengakses endpoint API yang dilindungi.

Aplikasi menyediakan fitur:

- Login kurir.
- Ganti password.
- Daftar paket yang ditugaskan.
- Detail paket.
- Perubahan status pengiriman.
- Riwayat pengantaran.
- Informasi COD.

# 5. Akun Uji

Berikut akun yang dapat digunakan penguji untuk mencoba sistem Priangan Kilat Express.

### 1. Admin (Website)

- **Username:** `admin`
- **Password:** `Admin12345`
- **Keterangan:** Mengelola data pelanggan, kurir, paket, penugasan, import CSV, dan setoran COD.

### 2. Manajer (Website)

- **Username:** `manajer`
- **Password:** `Manajer12345`
- **Keterangan:** Mengelola tarif zona dan melihat laporan pengiriman, pendapatan, serta rekap COD.

### 3. Kurir (Aplikasi Android)

- **Kode Kurir:** `KUR-001`
- **Password:** Sesuai password yang telah diatur oleh Admin.
- **Keterangan:** Digunakan untuk menguji login, daftar paket, perubahan status pengiriman, riwayat, dan fitur COD.

Akun kurir menggunakan kode kurir sebagai username. Password awal atau password baru ditentukan melalui fitur reset password oleh Admin pada aplikasi web. Kurir kemudian menggunakan password tersebut untuk login melalui aplikasi Android.

### 4. Kurir Pengujian Batas 20 Paket (Aplikasi Android)

- **Kode Kurir:** `KUR-04`
- **Nama:** Dewi Saputra
- **Password:** Sesuai password akun kurir.
- **Keterangan:** Digunakan untuk menguji kapasitas maksimal 20 paket berstatus Dikirim dan penolakan penugasan paket ke-21.

**Catatan:** Pastikan akun kurir dan password yang dicantumkan benar-benar tersedia dan dapat digunakan pada database yang dipakai saat pengujian.

# 6. Letak Berkas

Berikut lokasi beberapa bagian penting pada project Laravel.

### 1. Routing

- `routes/web.php` — Mengatur halaman website dan proses navigasi Admin serta Manajer.
- `routes/api.php` — Mengatur endpoint REST API untuk aplikasi Android kurir.

### 2. Controller

Lokasi:

```text
app/Http/Controllers/
```

Beberapa controller utama:

- `AuthController.php`
- `AdminController.php`
- `PaketController.php`
- `PelangganController.php`
- `KurirController.php`
- `PenugasanController.php`
- `ManajerController.php`
- `TrackingController.php`
- `AuthKurirController.php`
- `ApiKurirPaketController.php`

### 3. Model

Lokasi:

```text
app/Models/
```

Digunakan untuk mengelola data dan relasi database, seperti Paket, Kurir, Pelanggan, Tarif, dan Setoran COD.

### 4. Tampilan Website

Lokasi:

```text
resources/views/
```

Berisi tampilan halaman Admin, Manajer, Login, dan Tracking Publik.

### 5. Database

Lokasi:

```text
database/migrations/
database/seeders/
```

Migration digunakan untuk membuat struktur tabel database, sedangkan seeder digunakan untuk memasukkan data awal apabila tersedia.

### 6. Konfigurasi API

Lokasi:

```text
config/sanctum.php
```

Digunakan untuk konfigurasi autentikasi API menggunakan Laravel Sanctum.

### 7. Aplikasi Android

Source code aplikasi kurir dikelola melalui project Android Studio.

Bagian penting meliputi:

- Konfigurasi API Client.
- Retrofit API Service.
- Model data.
- Login dan autentikasi.
- Daftar paket.
- Detail paket.
- Riwayat pengantaran.
- Informasi COD.
- Ganti password.

### 8. Dokumentasi dan APK

Dokumentasi dan file pendukung proyek ditempatkan pada folder berikut apabila sudah tersedia di repository:

- `docs/erd/` — Diagram ERD.
- `docs/uml/` — State Diagram dan dokumentasi UML.
- `apk/` — File APK aplikasi kurir.

# 7. Keputusan dan Aturan Sistem

### 1. Pembuatan Nomor Resi

Nomor resi dibuat secara otomatis menggunakan format:

```text
PKE-YYMMDD-0001
```

Nomor resi menggunakan tanggal pembuatan paket dan nomor urut. Sistem memastikan nomor resi yang diterbitkan tidak sama dengan nomor resi paket lainnya.

### 2. Perhitungan Ongkos Kirim

Berat paket dibulatkan ke atas dengan ketentuan minimal 1 kg.

Rumus:

```text
Berat Tagihan = Pembulatan ke Atas Berat Aktual
Minimal Berat Tagihan = 1 kg

Ongkir Reguler = Berat Tagihan x Tarif Zona

Ongkir Express = Ongkir Reguler x 150%
```

Layanan Express mendapatkan tambahan biaya sebesar 50% dari tarif dasar.

### 3. Penyimpanan Tarif Paket Lama

Ketika paket dibuat, hasil perhitungan ongkir disimpan sebagai bagian dari data transaksi paket.

Jika Manajer mengubah tarif zona, perubahan tersebut hanya berlaku untuk paket baru. Ongkir paket yang sudah dibuat sebelumnya tidak dihitung ulang.

### 4. Biaya COD

Biaya layanan COD dihitung sebesar 2% dari nominal COD dengan biaya minimum Rp2.000.

```text
Biaya COD = 2% x Nominal COD

Jika hasil kurang dari Rp2.000,
maka biaya COD = Rp2.000
```

Pencatatan setoran COD dilakukan oleh Admin untuk paket COD yang sudah berstatus Terkirim.

### 5. Alur Status Paket

Alur status pengiriman:

```text
Diterima
   |
   v
Transit
   |
   v
Dikirim
   |
   +------> Terkirim
   |
   +------> Gagal Kirim
                |
                v
          Penugasan Ulang
                |
                v
             Dikirim
                |
                v
            Gagal Kirim
                |
                v
              Retur
```

Perubahan status harus mengikuti tahapan yang telah ditentukan. Sistem menolak perubahan status yang melompati tahapan.

Status Terkirim dan Retur merupakan status akhir.

### 6. Pembatasan Kapasitas Kurir

Setiap kurir hanya boleh membawa maksimal 20 paket dengan status Dikirim secara bersamaan.

Sistem menolak penugasan apabila kapasitas kurir sudah mencapai 20 paket. Kurir yang tidak aktif juga tidak dapat menerima penugasan baru.

### 7. Pembatasan Gagal Kirim

Paket hanya dapat mengalami maksimal dua kali gagal kirim.

- Gagal pertama: paket dapat ditugaskan ulang.
- Gagal kedua: penugasan ulang ditolak.
- Setelah gagal kedua: paket hanya dapat diproses menjadi Retur oleh Admin.

Setiap laporan gagal kirim dari kurir wajib disertai catatan alasan.

### 8. Keamanan Tracking Publik

Pelanggan dapat melakukan pengecekan paket tanpa login menggunakan nomor resi.

Informasi pribadi penerima dibatasi. Nomor telepon ditampilkan dalam bentuk tersamarkan dan informasi sensitif seperti alamat lengkap serta nominal COD tidak ditampilkan kepada publik.

### 9. Hak Akses Pengguna

- Admin memiliki hak pengelolaan operasional ekspedisi.
- Manajer memiliki hak pengelolaan tarif dan laporan.
- Kurir hanya dapat mengakses paket yang ditugaskan kepada akun kurir tersebut.

Autentikasi API kurir menggunakan Laravel Sanctum.

# 8. Lembar Self-Check

Daftar pemeriksaan penerimaan berdasarkan 14 butir wajib UKK RPL 2026/2027 Soal 2 Varian B (Ekspedisi).

| No. | Butir Penilaian | Langkah Pengujian |
| 1 | Input paket baru, nomor resi otomatis unik, dan validasi nomor telepon. | Login Admin, input paket baru, periksa nomor resi yang dihasilkan, lalu uji validasi nomor telepon. |
| 2 | Perhitungan ongkir berdasarkan zona dan berat, pembulatan minimal 1 kg, Express +50%, biaya COD 2% minimal Rp2.000, serta snapshot tarif. | Input paket Reguler dan Express, periksa perhitungan ongkir dan COD, ubah tarif zona melalui Manajer, lalu pastikan ongkir paket lama tidak berubah. |
| 3 | Perubahan status paket sesuai tahapan, tidak dapat melompati proses, serta Terkirim dan Retur sebagai status akhir. | Uji perubahan status paket dari Diterima, Transit, Dikirim, hingga Terkirim atau Gagal Kirim dan Retur. |
| 4 | Riwayat perubahan status paket mencatat waktu dan pelaku perubahan. | Ubah status paket melalui Admin dan aplikasi Android, kemudian periksa riwayat perubahan paket. |
| 5 | Gagal kirim maksimal dua kali, penugasan ulang setelah kegagalan pertama, dan proses Retur setelah kegagalan kedua. | Uji gagal kirim pertama, lakukan penugasan ulang, lalu uji gagal kirim kedua dan pastikan paket hanya dapat diproses menjadi Retur. |
| 6 | Pembatasan kapasitas kurir maksimal 20 paket berstatus Dikirim dan larangan penugasan kepada kurir nonaktif. | Tugaskan 20 paket kepada KUR-04, kemudian coba tugaskan paket ke-21 dan periksa penolakan sistem. Uji juga penugasan kepada kurir nonaktif. |
| 7 | Tracking publik tanpa login dengan penyamaran nomor telepon penerima dan pembatasan informasi pribadi. | Buka halaman tracking tanpa login, masukkan nomor resi, lalu periksa informasi yang ditampilkan kepada pelanggan. |
| 8 | Perhitungan biaya COD, pencatatan setoran per paket, pencegahan setoran ganda, dan rekap COD. | Buat paket COD, proses hingga Terkirim, catat setoran melalui Admin, lalu uji apakah setoran yang sama dapat dicatat kembali. |
| 9 | Laporan pengiriman, pendapatan per zona, dan rekap COD berdasarkan periode dengan hak akses khusus Manajer. | Login Manajer, buka halaman laporan, gunakan filter tanggal, lalu uji pembatasan akses terhadap fitur khusus Manajer. |
| 10 | Import CSV data kurir, pelanggan, dan paket historis serta penanganan data yang perlu diverifikasi. | Lakukan import CSV melalui Admin, kemudian periksa data yang berhasil diimpor dan data yang memerlukan verifikasi. |
| 11 | Integrasi API Pusat Wilayah dan mekanisme fallback zona manual apabila API tidak tersedia atau kota tidak dikenal. | Uji pencarian kota melalui API dan periksa pilihan zona manual ketika API tidak tersedia atau kota tidak ditemukan. |
| 12 | Autentikasi REST API kurir menggunakan Sanctum, validasi password minimal 8 karakter, kewajiban ganti password, dan logout. | Login melalui aplikasi Android, uji pergantian password, akses API menggunakan token, kemudian lakukan logout. |
| 13 | Aplikasi Android menampilkan paket Dikirim milik kurir dan memungkinkan perubahan status menjadi Terkirim atau Gagal Kirim dengan catatan. | Login sebagai kurir, periksa daftar paket miliknya, kemudian uji perubahan status dan pengisian catatan gagal kirim. |
| 14 | Aplikasi Android menampilkan daftar paket COD Terkirim dan total nominal COD yang belum disetor. | Buka menu COD pada aplikasi Android, kemudian cocokkan daftar paket dan total nominal COD dengan data pada server. |

### Bukti Pengujian yang Telah Dilakukan

- Pengujian kapasitas 20 paket aktif dan penolakan penugasan paket ke-21.
- Pengujian gagal kirim pertama dan penugasan ulang.
- Pengujian gagal kirim kedua dan penolakan penugasan ulang.
- Pengujian proses Retur oleh Admin.
- Pengujian sinkronisasi perubahan status dari Android ke website.
- Pengujian pembatasan akses Manajer terhadap fitur khusus Admin.
- Pengujian tampilan laporan pengiriman dan pendapatan Manajer.
### Catatan Pengujian

Langkah pengujian yang dapat digunakan sebagai persiapan demonstrasi:

1. Login Admin dan input paket baru, kemudian periksa nomor resi serta validasi nomor telepon.
2. Input paket Reguler dan Express, bandingkan perhitungan ongkir, ubah tarif zona, lalu periksa apakah ongkir paket lama tetap.
3. Uji perubahan status paket dan pastikan sistem menolak perubahan status yang melompati tahapan.
4. Ubah status paket melalui Admin dan Android, kemudian periksa riwayat perubahan.
5. Uji dua kali gagal kirim, penugasan ulang setelah kegagalan pertama, dan proses Retur setelah kegagalan kedua.
6. Uji penugasan 20 paket kepada kurir dan coba menugaskan paket ke-21. Uji juga kurir nonaktif.
7. Buka halaman tracking tanpa login dan periksa informasi penerima yang ditampilkan.
8. Buat paket COD, proses hingga Terkirim, catat setoran, lalu coba mencatat setoran yang sama kembali.
9. Login Manajer, buka laporan dan gunakan filter tanggal. Periksa pembatasan hak akses.
10. Impor CSV melalui Admin dan periksa hasil data yang berhasil diproses.
11. Uji pencarian kota melalui API Pusat Wilayah dan periksa mekanisme fallback zona manual jika tersedia.
12. Login melalui Android, uji pergantian password, autentikasi token, dan logout.
13. Login sebagai kurir, periksa paket miliknya, lalu uji perubahan status Terkirim dan Gagal Kirim.
14. Buka menu COD pada Android dan cocokkan daftar serta total COD dengan data server.

### Bukti Pengujian yang Telah Dilakukan

- Pengujian kapasitas 20 paket aktif dan penolakan paket ke-21.
- Pengujian gagal kirim pertama dan penugasan ulang.
- Pengujian gagal kirim kedua dan penolakan penugasan ulang.
- Pengujian proses Retur oleh Admin.
- Pengujian sinkronisasi perubahan status dari Android ke website.
- Pengujian pembatasan akses Manajer terhadap fitur khusus Admin.
- Pengujian tampilan laporan pengiriman dan pendapatan Manajer.

# 9. Belum Selesai / Keterbatasan

Pengembangan sistem difokuskan untuk memenuhi 14 butir penerimaan utama pada soal UKK.

Fitur opsional yang belum menjadi prioritas pengembangan:

- Berat volumetrik.
- Asuransi pengiriman opsional.
- Laporan performa kurir.
- Penanda otomatis paket yang tertahan lebih dari tiga hari di Transit.
- Reset password melalui email.

Penggunaan aplikasi pada lingkungan lokal memerlukan server Laravel dan database MySQL yang aktif. Aplikasi Android harus menggunakan alamat IP server laptop yang dapat dijangkau melalui jaringan yang sama.

Untuk penggunaan pada server publik, konfigurasi environment, HTTPS, autentikasi, dan keamanan server perlu disesuaikan dengan lingkungan produksi.

# 10. Referensi dan Bantuan

### 1. Dokumentasi Resmi

- Laravel: https://laravel.com/docs
- Laravel Sanctum: https://laravel.com/docs/sanctum
- PHP: https://www.php.net/docs.php
- MySQL: https://dev.mysql.com/doc/
- Android Developers: https://developer.android.com/
- Kotlin: https://kotlinlang.org/docs/home.html
- Retrofit: https://square.github.io/retrofit/

### 2. Bantuan AI

Selama proses pengerjaan proyek PKE, saya menggunakan AI sebagai teman diskusi untuk membantu memahami konsep pemrograman, mencari referensi kode, memperbaiki error, dan merapikan dokumentasi. AI juga membantu dalam beberapa bagian pengembangan Laravel, aplikasi Android, serta integrasi API menggunakan Retrofit.

Namun, aturan bisnis seperti perhitungan ongkir, snapshot tarif, batas maksimal 20 paket kurir, dan hak akses setiap pengguna tetap saya sesuaikan dengan kebutuhan proyek. Saya juga melakukan pengujian secara langsung untuk memastikan fitur website dan aplikasi Android berjalan sesuai ketentuan UKK.

---

**PRIANGAN KILAT EXPRESS**

*Sistem Informasi Manajemen Ekspedisi Berbasis Web dan Android*

Repository: https://github.com/aquillaSr28889/priangan-kilat-express-laravel

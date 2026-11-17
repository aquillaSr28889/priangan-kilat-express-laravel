<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use App\Models\Pelanggan;
use App\Models\Paket;
use App\Models\Tarif;
use App\Services\RiwayatPaketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class ImportController extends Controller
{
    private function pastikanAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role?->nama_role === 'Admin',
            403,
            'Akses hanya untuk Admin.'
        );
    }

    public function index()
    {
        $this->pastikanAdmin();

        return view('admin.import.index');
    }

    private function bacaCSV($file): array
    {
        $handle = fopen($file->getRealPath(), 'r');

        if (!$handle) {
            throw new \RuntimeException('File CSV tidak dapat dibaca.');
        }

        $header = fgetcsv($handle, 0, ',');

        if (!$header) {
            fclose($handle);

            throw new \RuntimeException('Header CSV tidak ditemukan.');
        }

        // Menghapus BOM UTF-8 jika terdapat pada header pertama.
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

        $header = array_map(
            fn ($item) => strtolower(trim($item)),
            $header
        );

        $rows = [];

        while (($data = fgetcsv($handle, 0, ',')) !== false) {
            if (count($data) !== count($header)) {
                continue;
            }

            $rows[] = array_combine($header, $data);
        }

        fclose($handle);

        return $rows;
    }

    private function normalisasiTelepon(?string $telepon): string
    {
        $telepon = preg_replace('/\D/', '', $telepon ?? '');

        if (str_starts_with($telepon, '62')) {
            $telepon = '0' . substr($telepon, 2);
        }

        return $telepon;
    }

    private function cariPelanggan(string $nama): ?Pelanggan
    {
        return Pelanggan::whereRaw(
            'LOWER(TRIM(nama_pelanggan)) = ?',
            [strtolower(trim($nama))]
        )->first();
    }

    private function ambilZona(string $kota): ?int
    {
        $pemetaanZona = [
            1 => ['Bandung', 'Cimahi', 'Soreang'],

            2 => [
                'Bekasi',
                'Bogor',
                'Cirebon',
                'Garut',
                'Sukabumi',
                'Tasikmalaya',
            ],

            3 => [
                'Jakarta',
                'Medan',
                'Semarang',
                'Surabaya',
                'Tangerang',
                'Yogyakarta',
            ],
        ];

        $kota = strtolower(trim($kota));

        foreach ($pemetaanZona as $zona => $daftarKota) {
            $daftarKota = array_map('strtolower', $daftarKota);

            if (in_array($kota, $daftarKota, true)) {
                return $zona;
            }
        }

        return null;
    }

    private function hasilImport(
        string $judul,
        int $berhasil,
        int $duplikat,
        array $gagal
    ) {
        return redirect()
            ->route('admin.import.index')
            ->with('import_result', [
                'judul' => $judul,
                'berhasil' => $berhasil,
                'duplikat' => $duplikat,
                'gagal' => $gagal,
            ]);
    }

    public function importKurir(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $berhasil = 0;
        $duplikat = 0;
        $gagal = [];

        try {
            $rows = $this->bacaCSV($request->file('file'));

            foreach ($rows as $index => $row) {
                $baris = $index + 2;

                $kode = trim($row['kode'] ?? '');
                $nama = trim($row['nama'] ?? '');
                $telepon = $this->normalisasiTelepon($row['telepon'] ?? '');

                if (!$kode || !$nama || strlen($telepon) < 10) {
                    $gagal[] = "Baris {$baris}: data kurir tidak lengkap atau telepon tidak valid.";
                    continue;
                }

                if (Kurir::where('kode_kurir', $kode)->exists()) {
                    $duplikat++;
                    continue;
                }

                try {
                    Kurir::create([
                        'kode_kurir' => $kode,
                        'nama_kurir' => $nama,
                        'telepon' => $telepon,
                        'password' => Str::random(16),
                        'aktif' => true,
                        'wajib_ganti_password' => true,
                    ]);

                    $berhasil++;
                } catch (Throwable $e) {
                    Log::warning('Import kurir gagal.', [
                        'baris' => $baris,
                        'error' => $e->getMessage(),
                    ]);

                    $gagal[] = "Baris {$baris}: gagal menyimpan kurir.";
                }
            }
        } catch (Throwable $e) {
            Log::error('Import kurir gagal.', [
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'file' => 'Gagal membaca CSV kurir. Periksa format file.',
            ]);
        }

        return $this->hasilImport(
            'Import Data Kurir',
            $berhasil,
            $duplikat,
            $gagal
        );
    }

    public function importPelanggan(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $berhasil = 0;
        $duplikat = 0;
        $gagal = [];

        try {
            $rows = $this->bacaCSV($request->file('file'));

            foreach ($rows as $index => $row) {
                $baris = $index + 2;

                $nama = trim($row['nama'] ?? '');
                $telepon = $this->normalisasiTelepon($row['telepon'] ?? '');
                $alamat = trim($row['alamat'] ?? '');
                $kota = trim($row['kota'] ?? '');

                if (!$nama || !$alamat || strlen($telepon) < 10) {
                    $gagal[] = "Baris {$baris}: data pelanggan tidak lengkap atau telepon tidak valid.";
                    continue;
                }

                if (Pelanggan::where('telepon', $telepon)->exists()) {
                    $duplikat++;
                    continue;
                }

                try {
                    Pelanggan::create([
                        'nama_pelanggan' => $nama,
                        'telepon' => $telepon,
                        'alamat' => $alamat,
                        'kota' => $kota ?: null,
                    ]);

                    $berhasil++;
                } catch (Throwable $e) {
                    Log::warning('Import pelanggan gagal.', [
                        'baris' => $baris,
                        'error' => $e->getMessage(),
                    ]);

                    $gagal[] = "Baris {$baris}: gagal menyimpan pelanggan.";
                }
            }
        } catch (Throwable $e) {
            Log::error('Import pelanggan gagal.', [
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'file' => 'Gagal membaca CSV pelanggan. Periksa format file.',
            ]);
        }

        return $this->hasilImport(
            'Import Data Pelanggan',
            $berhasil,
            $duplikat,
            $gagal
        );
    }

    public function importPaket(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $berhasil = 0;
        $duplikat = 0;
        $gagal = [];

        try {
            $rows = $this->bacaCSV($request->file('file'));

            foreach ($rows as $index => $row) {
                $baris = $index + 2;

                $resi = trim($row['no_resi'] ?? '');
                $namaPengirim = trim($row['pengirim'] ?? '');
                $namaPenerima = trim($row['penerima'] ?? '');

                $teleponPenerima = $this->normalisasiTelepon(
                    $row['telepon_penerima'] ?? ''
                );

                $kota = trim($row['kota_tujuan'] ?? '');
                $beratInput = trim($row['berat_kg'] ?? '');
                $layanan = trim($row['layanan'] ?? '');
                $status = trim($row['status'] ?? '');
                $kodeKurir = trim($row['kode_kurir'] ?? '');
                $nominalCod = (float) ($row['nilai_cod'] ?? 0);
                $tanggal = trim($row['tanggal_terima'] ?? '');

                if (!$resi || !$namaPengirim || !$namaPenerima || !$kota) {
                    $gagal[] = "Baris {$baris}: data paket tidak lengkap.";
                    continue;
                }

                if (Paket::where('nomor_resi', $resi)->exists()) {
                    $duplikat++;
                    continue;
                }

                if (!in_array($layanan, ['Reguler', 'Express'], true)) {
                    $gagal[] = "Baris {$baris} ({$resi}): jenis layanan tidak valid.";
                    continue;
                }

                if (!in_array($status, [
                    'Terkirim',
                    'Dikirim',
                    'Diterima',
                    'Transit',
                    'Retur',
                ], true)) {
                    $gagal[] = "Baris {$baris} ({$resi}): status tidak dikenal.";
                    continue;
                }

                if ($nominalCod < 0) {
                    $gagal[] = "Baris {$baris} ({$resi}): nilai COD tidak valid.";
                    continue;
                }

                $pengirim = $this->cariPelanggan($namaPengirim);
                $penerima = $this->cariPelanggan($namaPenerima);

                if (!$pengirim || !$penerima) {
                    $gagal[] = "Baris {$baris} ({$resi}): data pengirim atau penerima tidak ditemukan. Import pelanggan terlebih dahulu.";
                    continue;
                }

                $teleponPengirim = $this->normalisasiTelepon(
                    $pengirim->telepon
                );

                $teleponPenerima = $teleponPenerima ?: $this->normalisasiTelepon(
                    $penerima->telepon
                );

                if (
                    strlen($teleponPengirim) < 10 ||
                    strlen($teleponPenerima) < 10
                ) {
                    $gagal[] = "Baris {$baris} ({$resi}): nomor telepon tidak valid.";
                    continue;
                }

                $zona = $this->ambilZona($kota);

                if (!$zona) {
                    $gagal[] = "Baris {$baris} ({$resi}): zona kota {$kota} tidak ditemukan.";
                    continue;
                }

                $tarif = Tarif::where('zona', $zona)
                    ->where('aktif', true)
                    ->first();

                if (!$tarif) {
                    $gagal[] = "Baris {$baris} ({$resi}): tarif zona {$zona} belum tersedia.";
                    continue;
                }

                $perluVerifikasi = (
                    $beratInput === '' ||
                    !is_numeric($beratInput) ||
                    (float) $beratInput <= 0
                );

                $berat = $perluVerifikasi ? null : (float) $beratInput;

                // Berat kosong tetap diimpor dan ditandai untuk verifikasi.
                $beratTagihan = $perluVerifikasi
                    ? 1
                    : max(1, (int) ceil($berat));

                $ongkir = (float) $tarif->tarif_per_kg * $beratTagihan;

                if ($layanan === 'Express') {
                    $ongkir *= 1.5;
                }

                $jenisPembayaran = $nominalCod > 0 ? 'COD' : 'Non-COD';

                $biayaCod = $jenisPembayaran === 'COD'
                    ? max(2000, $nominalCod * 0.02)
                    : 0;

                $ongkir = (int) round($ongkir);
                $biayaCod = (int) round($biayaCod);

                $kurir = $kodeKurir
                    ? Kurir::where('kode_kurir', $kodeKurir)->first()
                    : null;

                if ($kodeKurir && !$kurir) {
                    $gagal[] = "Baris {$baris} ({$resi}): kode kurir {$kodeKurir} tidak ditemukan.";
                    continue;
                }

                try {
                    DB::transaction(function () use (
                        $resi,
                        $namaPengirim,
                        $teleponPengirim,
                        $namaPenerima,
                        $teleponPenerima,
                        $kota,
                        $zona,
                        $penerima,
                        $berat,
                        $perluVerifikasi,
                        $layanan,
                        $jenisPembayaran,
                        $nominalCod,
                        $biayaCod,
                        $ongkir,
                        $status,
                        $kurir,
                        $tanggal
                    ) {
                        // Menyimpan data paket dari CSV.
                        $paket = Paket::create([
                            'nomor_resi' => $resi,
                            'nama_pengirim' => $namaPengirim,
                            'telepon_pengirim' => $teleponPengirim,
                            'nama_penerima' => $namaPenerima,
                            'telepon_penerima' => $teleponPenerima,
                            'kota_tujuan' => $kota,
                            'zona' => $zona,
                            'alamat_tujuan' => $penerima->alamat,
                            'berat' => $berat,
                            'perlu_verifikasi' => $perluVerifikasi,
                            'jenis_layanan' => $layanan,
                            'jenis_pembayaran' => $jenisPembayaran,
                            'nominal_cod' => $nominalCod,
                            'catatan' => null,
                            'ongkir' => $ongkir,
                            'biaya_cod' => $biayaCod,
                            'total_bayar' => $ongkir + $biayaCod,
                            'status' => $status,
                            'kurir_id' => $kurir?->id,
                            'created_at' => $tanggal ?: now(),
                            'updated_at' => now(),
                        ]);

                        // Membuat riwayat otomatis untuk paket hasil import.
                        app(RiwayatPaketService::class)->buatRiwayat(
                            $paket,
                            Auth::id()
                        );
                    });

                    $berhasil++;

                    if ($perluVerifikasi) {
                        $gagal[] = "Baris {$baris} ({$resi}): berhasil diimpor, tetapi berat perlu diverifikasi.";
                    }
                } catch (Throwable $e) {
                    Log::warning('Import paket historis gagal.', [
                        'resi' => $resi,
                        'error' => $e->getMessage(),
                    ]);

                    $gagal[] = "Baris {$baris} ({$resi}): gagal disimpan ke database.";
                }
            }
        } catch (Throwable $e) {
            Log::error('Import paket historis gagal.', [
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'file' => 'Gagal membaca CSV paket historis. Periksa format file.',
            ]);
        }

        return $this->hasilImport(
            'Import Paket Historis',
            $berhasil,
            $duplikat,
            $gagal
        );
    }
}

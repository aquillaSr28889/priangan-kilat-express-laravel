<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Tarif;
use App\Services\RiwayatPaketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class PaketController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mengakses fitur paket.
     */
    private function pastikanAdmin(): void
    {
        abort_unless(
            Auth::check() &&
            Auth::user()->role?->nama_role === 'Admin',
            403,
            'Akses ditolak. Halaman ini hanya untuk Admin.'
        );
    }

    /**
     * Menampilkan data paket berdasarkan tanggal.
     * Default: hanya paket yang masuk hari ini.
     */
    public function index(Request $request)
    {
        $this->pastikanAdmin();

        // Validasi tanggal filter.
        $request->validate([
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);

        // Jika tanggal tidak dipilih, gunakan tanggal hari ini.
        $tanggal = $request->input('tanggal') ?: now()->toDateString();

        // Mengambil paket berdasarkan tanggal masuk.
        $pakets = Paket::with('kurir')
            ->whereDate('created_at', $tanggal)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $tarifs = Tarif::where('aktif', true)
            ->orderBy('zona')
            ->get();

        return view('admin.paket.index', compact(
            'pakets',
            'tarifs',
            'tanggal'
        ));
    }

    /**
     * Menampilkan halaman Input Paket Admin.
     */
    public function create()
    {
        $this->pastikanAdmin();

        $tarifs = Tarif::where('aktif', true)
            ->orderBy('zona')
            ->get();

        return view('admin.paket.create', compact('tarifs'));
    }

    /**
     * Menyimpan paket baru.
     */
    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'nama_pengirim' => ['required', 'string', 'max:150'],
            'telepon_pengirim' => [
                'required',
                'regex:/^[0-9]{10,20}$/',
            ],
            'nama_penerima' => ['required', 'string', 'max:150'],
            'telepon_penerima' => [
                'required',
                'regex:/^[0-9]{10,20}$/',
            ],
            'kota_tujuan' => ['required', 'string', 'max:100'],
            'zona' => ['nullable', 'integer', 'between:1,3'],
            'alamat_tujuan' => ['required', 'string', 'max:1000'],
            'berat' => ['required', 'numeric', 'gt:0'],
            'jenis_layanan' => [
                'required',
                Rule::in(['Reguler', 'Express']),
            ],
            'jenis_pembayaran' => [
                'required',
                Rule::in(['Non-COD', 'COD']),
            ],
            'nominal_cod' => [
                'required_if:jenis_pembayaran,COD',
                'nullable',
                'numeric',
                'min:1',
            ],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'telepon_pengirim.required' => 'Nomor HP pengirim wajib diisi.',
            'telepon_pengirim.regex' => 'Nomor HP pengirim harus berupa angka dan minimal 10 digit.',
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'telepon_penerima.required' => 'Nomor HP penerima wajib diisi.',
            'telepon_penerima.regex' => 'Nomor HP penerima harus berupa angka dan minimal 10 digit.',
            'kota_tujuan.required' => 'Kota tujuan wajib diisi.',
            'zona.between' => 'Zona tujuan harus antara 1 sampai 3.',
            'alamat_tujuan.required' => 'Alamat tujuan wajib diisi.',
            'berat.required' => 'Berat paket wajib diisi.',
            'berat.gt' => 'Berat paket harus lebih dari 0 kg.',
            'jenis_layanan.required' => 'Jenis layanan wajib dipilih.',
            'jenis_pembayaran.required' => 'Jenis pembayaran wajib dipilih.',
            'nominal_cod.required_if' => 'Nominal COD wajib diisi untuk pembayaran COD.',
            'nominal_cod.min' => 'Nominal COD harus lebih dari 0.',
        ]);

        /*
         * Mencoba mengambil zona melalui API Pusat Wilayah.
         */
        $zona = null;
        $zonaManual = false;

        try {
            $apiUrl = config('services.pusat_wilayah.url');
            $apiKey = config('services.pusat_wilayah.api_key');

            if ($apiUrl && $apiKey) {
                $response = Http::timeout(8)
                    ->withHeaders([
                        'X-API-Key' => $apiKey,
                    ])
                    ->get(rtrim($apiUrl, '/') . '/wilayah', [
                        'kota' => $validated['kota_tujuan'],
                    ]);

                if ($response->successful()) {
                    $zonaApi = $response->json('zona');

                    if (in_array((int) $zonaApi, [1, 2, 3], true)) {
                        $zona = (int) $zonaApi;
                    }
                }
            }
        } catch (Throwable $e) {
            Log::warning('API Pusat Wilayah tidak dapat diakses.', [
                'message' => $e->getMessage(),
            ]);
        }

        // Jika API tidak memberikan zona, gunakan pilihan Admin.
        if ($zona === null) {
            if (empty($validated['zona'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'zona' => 'Zona tidak berhasil dideteksi. Silakan pilih zona secara manual.',
                    ]);
            }

            $zona = (int) $validated['zona'];
            $zonaManual = true;
        }

        // Mengambil tarif aktif dari database.
        $tarif = Tarif::where('zona', $zona)
            ->where('aktif', true)
            ->first();

        if (!$tarif) {
            return back()
                ->withInput()
                ->withErrors([
                    'zona' => 'Tarif untuk zona tersebut belum tersedia atau tidak aktif.',
                ]);
        }

        // Berat dibulatkan ke atas dengan minimum 1 kg.
        $beratTagihan = max(
            1,
            (int) ceil((float) $validated['berat'])
        );

        // Menghitung ongkir berdasarkan tarif zona.
        $ongkir = (float) $tarif->tarif_per_kg * $beratTagihan;

        // Express mendapatkan tambahan biaya 50%.
        if ($validated['jenis_layanan'] === 'Express') {
            $ongkir *= 1.5;
        }

        // Menghitung biaya COD.
        $nominalCod = $validated['jenis_pembayaran'] === 'COD'
            ? (float) $validated['nominal_cod']
            : 0;

        $biayaCod = $validated['jenis_pembayaran'] === 'COD'
            ? max(2000, $nominalCod * 0.02)
            : 0;

        $ongkir = (int) round($ongkir);
        $biayaCod = (int) round($biayaCod);
        $totalBayar = $ongkir + $biayaCod;

        try {
            $paket = DB::transaction(function () use (
                $validated,
                $zona,
                $ongkir,
                $biayaCod,
                $nominalCod,
                $totalBayar
            ) {
                // Membuat nomor resi dengan urutan harian.
                $tanggal = now()->format('ymd');
                $prefix = 'PKE-' . $tanggal . '-';

                // Hanya mengambil nomor resi dengan 4 digit angka.
                // Resi historis seperti TEST01 tidak ikut dihitung.
                $paketTerakhir = Paket::where(
                    'nomor_resi',
                    'like',
                    $prefix . '%'
                )
                    ->whereRaw(
                        'nomor_resi REGEXP ?',
                        ['^' . $prefix . '[0-9]{4}$']
                    )
                    ->lockForUpdate()
                    ->orderByRaw(
                        'CAST(RIGHT(nomor_resi, 4) AS UNSIGNED) DESC'
                    )
                    ->first();

                $nomorUrut = $paketTerakhir
                    ? ((int) substr($paketTerakhir->nomor_resi, -4)) + 1
                    : 1;

                if ($nomorUrut > 9999) {
                    throw new \RuntimeException(
                        'Nomor urut resi harian telah mencapai batas.'
                    );
                }

                $nomorResi = $prefix . str_pad(
                    (string) $nomorUrut,
                    4,
                    '0',
                    STR_PAD_LEFT
                );

                // Menyimpan data paket.
                $paket = Paket::create([
                    'nomor_resi' => $nomorResi,
                    'nama_pengirim' => $validated['nama_pengirim'],
                    'telepon_pengirim' => $validated['telepon_pengirim'],
                    'nama_penerima' => $validated['nama_penerima'],
                    'telepon_penerima' => $validated['telepon_penerima'],
                    'kota_tujuan' => $validated['kota_tujuan'],
                    'zona' => $zona,
                    'alamat_tujuan' => $validated['alamat_tujuan'],
                    'berat' => $validated['berat'],
                    'jenis_layanan' => $validated['jenis_layanan'],
                    'jenis_pembayaran' => $validated['jenis_pembayaran'],
                    'nominal_cod' => $nominalCod,
                    'catatan' => $validated['catatan'] ?? null,
                    'ongkir' => $ongkir,
                    'biaya_cod' => $biayaCod,
                    'total_bayar' => $totalBayar,
                    'status' => 'Diterima',
                ]);

                // Membuat riwayat perjalanan otomatis melalui service.
                app(RiwayatPaketService::class)->buatRiwayat(
                    $paket,
                    Auth::id()
                );

                return $paket;
            });

            return redirect()
                ->route('admin.paket.index')
                ->with('success', 'Paket berhasil disimpan.')
                ->with('nomor_resi', $paket->nomor_resi)
                ->with('zona_manual', $zonaManual);

        } catch (Throwable $e) {
            Log::error('Gagal menyimpan paket.', [
                'message' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'simpan' => 'Paket gagal disimpan. Periksa struktur database dan coba kembali.',
                ]);
        }
    }

    /**
     * Mengubah status paket dari Diterima menjadi Transit.
     */
    public function ubahStatusTransit(Paket $paket)
    {
        $this->pastikanAdmin();

        try {
            DB::transaction(function () use ($paket) {

                // Mengunci data paket agar perubahan tidak bertabrakan.
                $paket = Paket::whereKey($paket->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Hanya paket Diterima yang boleh menjadi Transit.
                if ($paket->status !== 'Diterima') {
                    throw ValidationException::withMessages([
                        'status' => 'Hanya paket berstatus Diterima yang dapat diubah menjadi Transit.',
                    ]);
                }

                // Memperbarui status paket.
                $paket->update([
                    'status' => 'Transit',
                ]);

                // Mencatat perubahan status ke riwayat.
                app(RiwayatPaketService::class)->catatPerubahan(
                    $paket,
                    'Transit',
                    'Paket telah diproses dan masuk ke tahap Transit.',
                    Auth::id()
                );
            });

            return redirect()
                ->route('admin.paket.index')
                ->with('success', 'Status paket berhasil diubah menjadi Transit.');

        } catch (ValidationException $e) {
            throw $e;

        } catch (Throwable $e) {
            Log::error('Gagal mengubah status paket menjadi Transit.', [
                'paket_id' => $paket->id,
                'message' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'status' => 'Status paket gagal diubah. Silakan coba kembali.',
            ]);
        }
    }
}

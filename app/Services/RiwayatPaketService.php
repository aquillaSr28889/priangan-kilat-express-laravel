<?php

namespace App\Services;

use App\Models\Paket;
use App\Models\RiwayatPaket;
use Carbon\Carbon;

class RiwayatPaketService
{
    /**
     * Membuat riwayat estimasi otomatis berdasarkan status paket.
     * Lokasi dan waktu yang dibuat bukan hasil pemindaian GPS aktual.
     */
    public function buatRiwayat(Paket $paket, ?int $userId = null): void
    {
        // Jangan membuat riwayat awal ganda.
        if ($paket->riwayat()->exists()) {
            return;
        }

        $tujuan = trim($paket->kota_tujuan ?? '');
        $tujuan = $tujuan !== '' ? $tujuan : 'Kota tujuan';

        $rute = $this->ruteEstimasi($tujuan);
        $statusSekarang = strtolower(trim($paket->status ?? 'Diterima'));

        $urutanStatus = [
            'diterima' => 0,
            'transit' => 1,
            'dikirim' => 2,
            'terkirim' => 3,
            'diterima tujuan' => 3,
            'retur' => 4,
        ];

        $batas = $urutanStatus[$statusSekarang] ?? 0;

        $tanggalDasar = $paket->created_at
            ? Carbon::parse($paket->created_at)
            : now();

        $riwayat = [];

        $riwayat[] = [
            'status' => 'Diterima',
            'lokasi' => 'Bandung, Jawa Barat',
            'waktu' => $tanggalDasar->copy()->setTime(8, 0),
            'catatan' => 'Paket diterima di kantor pusat Priangan Kilat Express. Waktu dan lokasi merupakan estimasi.',
        ];

        if ($batas >= 1) {
            $riwayat[] = [
                'status' => 'Transit',
                'lokasi' => $rute['transit'],
                'waktu' => $tanggalDasar->copy()->addHours(5),
                'catatan' => 'Paket diperkirakan berada dalam perjalanan menuju wilayah tujuan. Lokasi merupakan estimasi rute otomatis.',
            ];
        }

        if ($batas >= 2) {
            $riwayat[] = [
                'status' => 'Dikirim',
                'lokasi' => $tujuan . ', Indonesia',
                'waktu' => $tanggalDasar->copy()->addDay()->setTime(9, 0),
                'catatan' => 'Paket diperkirakan telah sampai di wilayah tujuan dan sedang dalam proses pengantaran.',
            ];
        }

        if ($batas >= 3) {
            $riwayat[] = [
                'status' => 'Terkirim',
                'lokasi' => $tujuan . ', Indonesia',
                'waktu' => $tanggalDasar->copy()->addDay()->setTime(15, 0),
                'catatan' => 'Status paket tercatat terkirim pada data pengiriman. Waktu dan lokasi riwayat ini merupakan estimasi.',
            ];
        }

        if ($batas >= 4) {
            $riwayat[] = [
                'status' => 'Retur',
                'lokasi' => $tujuan . ', Indonesia',
                'waktu' => $tanggalDasar->copy()->addDays(2)->setTime(10, 0),
                'catatan' => 'Paket tercatat berstatus retur. Lokasi dan waktu merupakan estimasi.',
            ];
        }

        foreach ($riwayat as $item) {
            RiwayatPaket::create([
                'paket_id' => $paket->id,
                'status' => $item['status'],
                'lokasi' => $item['lokasi'],
                'catatan' => $item['catatan'],
                'user_id' => $userId,
                'created_at' => $item['waktu'],
                'updated_at' => $item['waktu'],
            ]);
        }
    }

    /**
     * Mencatat perubahan status paket secara aktual.
     */
    public function catatPerubahan(
        Paket $paket,
        string $status,
        ?string $catatan = null,
        ?int $userId = null
    ): void {
        RiwayatPaket::create([
            'paket_id' => $paket->id,
            'status' => $status,
            'lokasi' => $paket->kota_tujuan
                ? $paket->kota_tujuan . ', Indonesia'
                : null,
            'catatan' => $catatan,
            'user_id' => $userId,
        ]);
    }

    private function ruteEstimasi(string $tujuan): array
    {
        $kota = strtolower($tujuan);

        $rute = [
            'cimahi' => 'Cimahi, Jawa Barat',
            'soreang' => 'Soreang, Jawa Barat',
            'bekasi' => 'Karawang, Jawa Barat',
            'bogor' => 'Cianjur, Jawa Barat',
            'cirebon' => 'Sumedang, Jawa Barat',
            'garut' => 'Nagreg, Jawa Barat',
            'sukabumi' => 'Cianjur, Jawa Barat',
            'tasikmalaya' => 'Garut, Jawa Barat',
            'jakarta' => 'Karawang, Jawa Barat',
            'tangerang' => 'Jakarta, Indonesia',
            'semarang' => 'Cirebon, Jawa Barat',
            'yogyakarta' => 'Tasikmalaya, Jawa Barat',
            'surabaya' => 'Semarang, Jawa Tengah',
            'medan' => 'Hub transit antarpulau',
        ];

        foreach ($rute as $namaKota => $lokasiTransit) {
            if (str_contains($kota, $namaKota)) {
                return ['transit' => $lokasiTransit];
            }
        }

        return [
            'transit' => 'Dalam perjalanan menuju ' . $tujuan
        ];
    }
}

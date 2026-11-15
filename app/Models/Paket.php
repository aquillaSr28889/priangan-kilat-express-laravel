<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;

    protected $table = 'pakets';

    protected $fillable = [
        'nomor_resi',
        'nama_pengirim',
        'telepon_pengirim',
        'nama_penerima',
        'telepon_penerima',
        'kota_tujuan',
        'zona',
        'alamat_tujuan',
        'berat',
        'jenis_layanan',
        'jenis_pembayaran',
        'nominal_cod',
        'catatan',
        'ongkir',
        'biaya_cod',
        'total_bayar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'berat' => 'decimal:2',
            'nominal_cod' => 'decimal:2',
            'ongkir' => 'decimal:2',
            'biaya_cod' => 'decimal:2',
            'total_bayar' => 'decimal:2',
        ];
    }
}

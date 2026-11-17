<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        'perlu_verifikasi',
        'jenis_layanan',
        'jenis_pembayaran',
        'nominal_cod',
        'catatan',
        'ongkir',
        'biaya_cod',
        'total_bayar',
        'status',
        'kurir_id',
        'percobaan_pengiriman',
        'catatan_gagal',
    ];

    protected function casts(): array
    {
        return [
            'berat' => 'decimal:2',
            'perlu_verifikasi' => 'boolean',
            'nominal_cod' => 'decimal:2',
            'ongkir' => 'decimal:2',
            'biaya_cod' => 'decimal:2',
            'total_bayar' => 'decimal:2',
            'percobaan_pengiriman' => 'integer',
        ];
    }

    public function kurir(): BelongsTo
    {
        return $this->belongsTo(Kurir::class);
    }

    public function setoranCOD(): HasOne
    {
        return $this->hasOne(SetoranCOD::class);
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatPaket::class)
            ->orderBy('created_at', 'asc');
    }
}

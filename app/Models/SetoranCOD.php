<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SetoranCOD extends Model
{
    protected $table = 'setoran_cods';

    protected $fillable = [
        'paket_id',
        'kurir_id',
        'dicatat_oleh',
        'nominal_setor',
        'tanggal_setor',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'nominal_setor' => 'decimal:2',
            'tanggal_setor' => 'datetime',
        ];
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class);
    }

    public function kurir(): BelongsTo
    {
        return $this->belongsTo(Kurir::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }
}

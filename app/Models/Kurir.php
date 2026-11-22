<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class Kurir extends Model
{
    use HasApiTokens;

    protected $table = 'kurirs';

    protected $fillable = [
        'kode_kurir',
        'nama_kurir',
        'telepon',
        'password',
        'aktif',
        'wajib_ganti_password',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'aktif' => 'boolean',
            'wajib_ganti_password' => 'boolean',
        ];
    }

    public function pakets(): HasMany
    {
        return $this->hasMany(Paket::class);
    }

    public function setoranCODs(): HasMany
    {
        return $this->hasMany(SetoranCOD::class);
    }
}

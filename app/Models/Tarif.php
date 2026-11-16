<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    protected $table = 'tarifs';

    protected $fillable = [
        'zona',
        'nama_zona',
        'tarif_per_kg',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'zona' => 'integer',
            'tarif_per_kg' => 'decimal:2',
            'aktif' => 'boolean',
        ];
    }
}

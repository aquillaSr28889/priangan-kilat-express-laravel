<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarifs', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('zona')->unique();
            $table->string('nama_zona');
            $table->decimal('tarif_per_kg', 12, 2);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        DB::table('tarifs')->insert([
            [
                'zona' => 1,
                'nama_zona' => 'Bandung Raya',
                'tarif_per_kg' => 8000,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'zona' => 2,
                'nama_zona' => 'Wilayah Jawa Barat Lainnya',
                'tarif_per_kg' => 12000,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'zona' => 3,
                'nama_zona' => 'Luar Jawa Barat',
                'tarif_per_kg' => 20000,
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('tarifs');
    }
};

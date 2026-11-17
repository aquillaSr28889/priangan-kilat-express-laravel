<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setoran_cods', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paket_id')
                ->unique()
                ->constrained('pakets')
                ->cascadeOnDelete();

            $table->foreignId('kurir_id')
                ->constrained('kurirs')
                ->restrictOnDelete();

            $table->foreignId('dicatat_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('nominal_setor', 12, 2);

            $table->dateTime('tanggal_setor');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setoran_cods');
    }
};

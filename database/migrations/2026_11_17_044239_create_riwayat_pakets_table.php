<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pakets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('paket_id')
                ->constrained('pakets')
                ->cascadeOnDelete();

            $table->string('status', 50);
            $table->string('lokasi', 255)->nullable();
            $table->text('catatan')->nullable();

            // Petugas yang memperbarui status.
            // Tidak ditampilkan kepada pelanggan.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pakets');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pakets', function (Blueprint $table) {
            $table->id();

            // Identitas paket
            $table->string('nomor_resi', 30)->unique();

            // Data pengirim
            $table->string('nama_pengirim', 100);
            $table->string('telepon_pengirim', 20);

            // Data penerima
            $table->string('nama_penerima', 100);
            $table->string('telepon_penerima', 20);

            // Tujuan pengiriman
            $table->string('kota_tujuan', 100);
            $table->unsignedInteger('zona');
            $table->text('alamat_tujuan');

            // Detail paket
            $table->decimal('berat', 8, 2);
            $table->enum('jenis_layanan', ['Reguler', 'Express']);
            $table->enum('jenis_pembayaran', ['Non-COD', 'COD']);
            $table->decimal('nominal_cod', 12, 2)->default(0);
            $table->text('catatan')->nullable();

            // Rincian biaya
            $table->decimal('ongkir', 12, 2)->default(0);
            $table->decimal('biaya_cod', 12, 2)->default(0);
            $table->decimal('total_bayar', 12, 2)->default(0);

            // Status operasional
            $table->string('status', 50)->default('Menunggu Penugasan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pakets');
    }
};


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kurirs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kurir', 20)->unique();
            $table->string('nama_kurir', 100);
            $table->string('telepon', 20);
            $table->string('password');
            $table->boolean('aktif')->default(true);
            $table->boolean('wajib_ganti_password')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kurirs');
    }
};

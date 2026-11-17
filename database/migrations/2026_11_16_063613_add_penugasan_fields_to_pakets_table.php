<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pakets', function (Blueprint $table) {
            $table->foreignId('kurir_id')
                ->nullable()
                ->after('status')
                ->constrained('kurirs')
                ->nullOnDelete();

            $table->unsignedTinyInteger('percobaan_pengiriman')
                ->default(0)
                ->after('kurir_id');

            $table->text('catatan_gagal')
                ->nullable()
                ->after('percobaan_pengiriman');
        });
    }

    public function down(): void
    {
        Schema::table('pakets', function (Blueprint $table) {
            $table->dropForeign(['kurir_id']);
            $table->dropColumn([
                'kurir_id',
                'percobaan_pengiriman',
                'catatan_gagal',
            ]);
        });
    }
};

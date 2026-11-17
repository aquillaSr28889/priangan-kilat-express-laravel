<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pelanggans', function (Blueprint $table) {
            $table->string('kota')->nullable();
        });

        Schema::table('pakets', function (Blueprint $table) {
            $table->decimal('berat', 8, 2)->nullable()->change();
            $table->boolean('perlu_verifikasi')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('pakets', function (Blueprint $table) {
            $table->dropColumn('perlu_verifikasi');
            $table->decimal('berat', 8, 2)->nullable(false)->change();
        });

        Schema::table('pelanggans', function (Blueprint $table) {
            $table->dropColumn('kota');
        });
    }
};

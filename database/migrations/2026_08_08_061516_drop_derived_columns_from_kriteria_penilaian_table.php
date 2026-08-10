<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kriteria_penilaian', function (Blueprint $table) {
            $table->dropColumn(['jumlah_penduduk', 'kepadatan_penduduk', 'jumlah_tenaga_medis']);
        });
    }

    public function down(): void
    {
        Schema::table('kriteria_penilaian', function (Blueprint $table) {
            $table->bigInteger('jumlah_penduduk')->nullable();
            $table->decimal('kepadatan_penduduk', 10, 2)->nullable();
            $table->integer('jumlah_tenaga_medis')->nullable();
        });
    }
};

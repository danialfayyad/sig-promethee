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
        Schema::create('kriteria_penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kecamatan_id')->constrained('kecamatan')->onDelete('cascade');
            $table->integer('jumlah_penduduk');
            $table->decimal('kepadatan_penduduk', 12, 2);
            $table->integer('jumlah_faskes');
            $table->integer('jumlah_tenaga_medis');
            $table->decimal('aksesibilitas', 8, 2); // rata-rata jarak Euclidean (km)
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kriteria_penilaian');
    }
};

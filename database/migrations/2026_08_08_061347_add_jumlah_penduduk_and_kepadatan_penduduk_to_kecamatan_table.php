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
        Schema::table('kecamatan', function (Blueprint $table) {
            $table->bigInteger('jumlah_penduduk')->nullable()->after('geom');
            $table->decimal('kepadatan_penduduk', 10, 2)->nullable()->after('jumlah_penduduk');
        });
    }

    public function down(): void
    {
        Schema::table('kecamatan', function (Blueprint $table) {
            $table->dropColumn(['jumlah_penduduk', 'kepadatan_penduduk']);
        });
    }
};

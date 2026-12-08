<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('fasilitas_kesehatan', 'ikut_puskesmas_induk')) {
            Schema::table('fasilitas_kesehatan', function (Blueprint $table) {
                $table->boolean('ikut_puskesmas_induk')->default(false)->after('jumlah_tenaga_medis');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('fasilitas_kesehatan', 'ikut_puskesmas_induk')) {
            Schema::table('fasilitas_kesehatan', function (Blueprint $table) {
                $table->dropColumn('ikut_puskesmas_induk');
            });
        }
    }
};

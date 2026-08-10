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
        Schema::table('fasilitas_kesehatan', function (Blueprint $table) {
            $table->integer('jumlah_tenaga_medis')->nullable()->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('fasilitas_kesehatan', function (Blueprint $table) {
            $table->dropColumn('jumlah_tenaga_medis');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kecamatan', function (Blueprint $table) {
            $table->id();
            $table->string('WADMKC')->nullable();
            $table->string('NAMOBJ')->nullable();
            $table->string('nama_kecamatan')->nullable();
            $table->string('kode_wilayah')->nullable();
            if (DB::getDriverName() !== 'pgsql') {
                $table->text('geom')->nullable();
            }
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE kecamatan ADD COLUMN geom geometry(MultiPolygon, 4326)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kecamatan');
    }
};

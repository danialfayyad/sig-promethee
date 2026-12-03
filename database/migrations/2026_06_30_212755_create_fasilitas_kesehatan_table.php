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
        Schema::create('fasilitas_kesehatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kecamatan_id')->constrained('kecamatan')->onDelete('cascade');
            $table->string('nama_faskes');
            $table->string('jenis')->nullable(); // puskesmas, klinik, pustu
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            if (DB::getDriverName() !== 'pgsql') {
                $table->text('geom')->nullable();
            }
            $table->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE fasilitas_kesehatan ADD COLUMN geom geometry(Point, 4326)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fasilitas_kesehatan');
    }
};

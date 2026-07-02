<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    // Tambahkan ini agar Laravel tahu tabel ini tidak menggunakan 'id' auto-increment standar
    protected $table = 'kecamatan'; 
    protected $primaryKey = 'id'; // Sesuaikan jika di pgAdmin kolomnya bernama lain
    public $timestamps = false;    // Biasanya data spasial dari QGIS tidak punya created_at/updated_at

    public function fasilitasKesehatan() {
        return $this->hasMany(FasilitasKesehatan::class, 'kecamatan_id', 'id');
    }
    
    public function kriteria() {
        return $this->hasOne(KriteriaPenilaian::class, 'kecamatan_id', 'id');
    }
    
    public function hasilPromethee() {
        return $this->hasOne(HasilPromethee::class, 'kecamatan_id', 'id');
    }
}
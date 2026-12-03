<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    protected $table = 'kecamatan';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'WADMKC',
        'NAMOBJ',
        'kode_wilayah',
        'jumlah_penduduk',
        'kepadatan_penduduk',
        'geom',
    ];

    public function fasilitasKesehatan()
    {
        return $this->hasMany(FasilitasKesehatan::class, 'kecamatan_id', 'id');
    }

    public function kriteriaPenilaian()
    {
        return $this->hasOne(KriteriaPenilaian::class, 'kecamatan_id', 'id');
    }

    public function hasilPromethee()
    {
        return $this->hasOne(HasilPromethee::class, 'kecamatan_id', 'id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KriteriaPenilaian extends Model
{
    protected $table = 'kriteria_penilaian';

    protected $fillable = [
        'kecamatan_id',
        'jumlah_penduduk',
        'kepadatan_penduduk',
        'jumlah_faskes',
        'jumlah_tenaga_medis',
        'aksesibilitas',
    ];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }
}
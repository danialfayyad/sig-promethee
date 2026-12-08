<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FasilitasKesehatan extends Model
{
    use HasFactory;

    protected $table = 'fasilitas_kesehatan';

    protected $fillable = [
        'nama_faskes',
        'jenis',
        'kecamatan_id',
        'latitude',
        'longitude',
        'geom',
        'jumlah_tenaga_medis',
        'ikut_puskesmas_induk',
    ];

    protected function casts(): array
    {
        return [
            'ikut_puskesmas_induk' => 'boolean',
        ];
    }

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class);
    }
}

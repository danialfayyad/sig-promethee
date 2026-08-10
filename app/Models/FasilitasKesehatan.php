<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FasilitasKesehatan extends Model
{
    use HasFactory;

    // 1. Tambahkan baris ini untuk mendefinisikan nama tabel yang benar
    protected $table = 'fasilitas_kesehatan'; 
    
    // (Catatan: Jika nama tabel Anda di database adalah 'faskes', 
    // ubah menjadi: protected $table = 'faskes';)

    protected $fillable = [
        'nama_faskes',
        'jenis',
        'kecamatan_id',
        'latitude',
        'longitude',
        'geom',
        'jumlah_tenaga_medis'
    ];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPromethee extends Model
{
    protected $table = 'hasil_promethee';

    protected $fillable = [
        'kecamatan_id',
        'leaving_flow',
        'entering_flow',
        'net_flow',
        'peringkat',
    ];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }
}

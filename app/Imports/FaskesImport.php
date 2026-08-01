<?php

namespace App\Imports;

use App\Models\FasilitasKesehatan;
use Maatwebsite\Excel\Concerns\ToModel;

class FaskesImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new FasilitasKesehatan([

            'nama_faskes'=>$row[0],

            'jenis'=>$row[1],

            'kecamatan_id'=>$row[2],

            'latitude'=>$row[3],

            'longitude'=>$row[4],

        ]);
    }
}

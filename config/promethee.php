<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Bobot Kriteria PROMETHEE II
    |--------------------------------------------------------------------------
    | Urutan: jumlah_penduduk, kepadatan_penduduk, jumlah_faskes,
    |         jumlah_tenaga_medis, aksesibilitas
    | Total harus 1.0. Admin bisa ubah via .env atau langsung di sini
    | untuk sidang TA.
    */
    'weights' => [
        'jumlah_penduduk'     => (float) env('PROMETHEE_W_PENDUDUK', 0.20),
        'kepadatan_penduduk'  => (float) env('PROMETHEE_W_KEPADATAN', 0.15),
        'jumlah_faskes'       => (float) env('PROMETHEE_W_FASKES', 0.25),
        'jumlah_tenaga_medis' => (float) env('PROMETHEE_W_NAKES', 0.20),
        'aksesibilitas'       => (float) env('PROMETHEE_W_AKSES', 0.20),
    ],

    /*
    |--------------------------------------------------------------------------
    | Arah Kriteria
    |--------------------------------------------------------------------------
    | benefit = semakin besar semakin prioritas
    | cost    = semakin kecil semakin prioritas
    |
    | - penduduk/kepadatan/akses : benefit (padat/jauh = butuh faskes)
    | - faskes/nakes            : cost    (sedikit = butuh faskes)
    */
    'directions' => [
        'jumlah_penduduk'     => 'benefit',
        'kepadatan_penduduk'  => 'benefit',
        'jumlah_faskes'       => 'cost',
        'jumlah_tenaga_medis' => 'cost',
        'aksesibilitas'       => 'benefit',
    ],

    /*
    |--------------------------------------------------------------------------
    | Fungsi Preferensi
    |--------------------------------------------------------------------------
    | Saat ini pakai Tipe I (Usual): P(a,b)=1 jika a lebih baik dari b.
    | Opsi lain: 'vshape' dengan threshold = range kriteria.
    */
    'preference' => env('PROMETHEE_PREFERENCE', 'usual'),
];

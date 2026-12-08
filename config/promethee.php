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
        'jumlah_penduduk' => (float) env('PROMETHEE_W_PENDUDUK', 0.20),
        'kepadatan_penduduk' => (float) env('PROMETHEE_W_KEPADATAN', 0.15),
        'jumlah_faskes' => (float) env('PROMETHEE_W_FASKES', 0.25),
        'jumlah_tenaga_medis' => (float) env('PROMETHEE_W_NAKES', 0.20),
        'aksesibilitas' => (float) env('PROMETHEE_W_AKSES', 0.20),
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
        'jumlah_penduduk' => 'benefit',
        'kepadatan_penduduk' => 'benefit',
        'jumlah_faskes' => 'cost',
        'jumlah_tenaga_medis' => 'cost',
        'aksesibilitas' => 'benefit',
    ],

    /*
    |--------------------------------------------------------------------------
    | Fungsi Preferensi
    |--------------------------------------------------------------------------
    | Mode yang didukung:
    | - 'proposal' : kombinasi per-kriteria sesuai Tabel 2.3 & 3.4 Proposal
    |                (Tipe III V-Shape, Tipe IV Level, Tipe V Linear+Indifference)
    | - 'usual'    : Tipe I (Usual) untuk seluruh kriteria
    | - 'vshape'   : Tipe III (V-Shape) global berbasis range kriteria
    */
    'preference' => env('PROMETHEE_PREFERENCE', 'proposal'),

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Fungsi Preferensi per Kriteria (Mode 'proposal')
    |--------------------------------------------------------------------------
    | Menurunkan parameter p dari std(X) atau range(X) dan q = q_ratio * p
    | sesuai Persamaan (3.1) dan Tabel 2.3 / Tabel 3.4 Proposal Skripsi.
    */
    'criteria_preferences' => [
        'jumlah_penduduk' => [
            'type' => 'vshape',
            'basis' => 'range',
            'q_ratio' => 0.0,
            'label' => 'V-Shape (Tipe III)',
        ],
        'kepadatan_penduduk' => [
            'type' => 'linear_indifference',
            'basis' => 'std',
            'q_ratio' => 0.2,
            'label' => 'Linear + Indifference (Tipe V)',
        ],
        'jumlah_faskes' => [
            'type' => 'level',
            'basis' => 'range',
            'q_ratio' => 0.2,
            'label' => 'Level Criterion (Tipe IV)',
        ],
        'jumlah_tenaga_medis' => [
            'type' => 'vshape',
            'basis' => 'range',
            'q_ratio' => 0.0,
            'label' => 'V-Shape (Tipe III)',
        ],
        'aksesibilitas' => [
            'type' => 'linear_indifference',
            'basis' => 'std',
            'q_ratio' => 0.2,
            'label' => 'Linear + Indifference (Tipe V)',
        ],
    ],
];

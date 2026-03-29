<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $data = [
        'appName' => 'Inventaris Alat Lab',
        'items' => [
            [
                'nama' => 'Mikroskop Binokuler',
                'kategori' => 'Alat Optik',
                'deskripsi' => 'Mikroskop dengan dua lensa okuler untuk pengamatan rinci sampel mikroskopis.',
                'stok' => 15,
                'kondisi' => 'Baik'
            ],
            [
                'nama' => 'Centrifuge Digital',
                'kategori' => 'Peralatan Ekstraksi',
                'deskripsi' => 'Alat putar berkecepatan tinggi untuk pemisahan cairan berdasarkan kerapatan.',
                'stok' => 4,
                'kondisi' => 'Baik'
            ],
            [
                'nama' => 'Tabung Reaksi Kaca',
                'kategori' => 'Alat Gelas',
                'deskripsi' => 'Tabung kaca borosilikat tahan panas untuk mencukupi bahan kimia lab.',
                'stok' => 120,
                'kondisi' => 'Baik'
            ],
            [
                'nama' => 'Inkubator Bakteri',
                'kategori' => 'Mesin Lab',
                'deskripsi' => 'Perangkat pemanas tertutup untuk memelihara pertumbuhan budaya mikrobiologis.',
                'stok' => 0,
                'kondisi' => 'Perbaikan'
            ],
            [
                'nama' => 'Neraca Analitik',
                'kategori' => 'Alat Ukur Elektronik',
                'deskripsi' => 'Timbangan presisi tinggi hingga sub-miligram, untuk kalibrasi riset yang akurat.',
                'stok' => 5,
                'kondisi' => 'Baik'
            ],
            [
                'nama' => 'Mesin Autoclave',
                'kategori' => 'Mesin Sterilisasi',
                'deskripsi' => 'Pemanas bertekanan tinggi untuk melakukan sterilisasi peralatan operasi dan lab.',
                'stok' => 2,
                'kondisi' => 'Perbaikan'
            ]
        ]
    ];

    return view('home', $data);
});

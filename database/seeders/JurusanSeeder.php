<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['nama' => 'TEKNIK INSTALASI TENAGA LISTRIK', 'singkatan' => 'TITL', 'warna' => 'yellow', 'icon' => '⚡', 'is_default' => true, 'deskripsi' => 'Mempelajari pemasangan, pengoperasian, dan perbaikan instalasi listrik...'],
            ['nama' => 'REKAYASA PERANGKAT LUNAK', 'singkatan' => 'RPL', 'warna' => 'blue', 'icon' => 'code', 'is_default' => true, 'deskripsi' => 'Mendalami dunia pemrograman, pembuatan aplikasi web/mobile...'],
            ['nama' => 'TEKNIK KENDARAAN RINGAN', 'singkatan' => 'TKR', 'warna' => 'red', 'icon' => 'settings', 'is_default' => true, 'deskripsi' => 'Fokus pada perawatan dan perbaikan mesin otomotif...'],
            ['nama' => 'TEKNIK PEMESINAN', 'singkatan' => 'TPM', 'warna' => 'gray', 'icon' => 'home', 'is_default' => true, 'deskripsi' => 'Mempelajari teknik manufaktur, pengoperasian mesin bubut...'],
        ];

        foreach($data as $j) { \App\Models\Jurusan::create($j); }
    }
}

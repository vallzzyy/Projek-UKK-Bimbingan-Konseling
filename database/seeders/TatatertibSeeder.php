<?php

namespace Database\Seeders;

use App\Models\Tatatertib;
use Illuminate\Database\Seeder;

class TatatertibSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Data Kehadiran
        Tatatertib::create([
            'kategori'   => 'Kehadiran Siswa',
            'tipe_warna' => 'biru',
            'aturan'     => "Siswa wajib hadir di sekolah paling lambat pukul 06.45 WIB.\nSiswa yang terlambat wajib melapor ke Guru Piket/BK.\nKetidakhadiran harus disertai surat izin orang tua/surat dokter."
        ]);

        // 2. Data Seragam
        Tatatertib::create([
            'kategori'   => 'Seragam Sekolah',
            'tipe_warna' => 'hijau',
            'aturan'     => "Memakai seragam sesuai jadwal dengan atribut lengkap.\nRambut laki-laki tidak boleh melebihi kerah baju & telinga.\nTidak diperbolehkan memakai perhiasan berlebihan/tato."
        ]);

        // 3. Data Larangan
        Tatatertib::create([
            'kategori'   => 'Larangan Keras',
            'tipe_warna' => 'merah',
            'aturan'     => "Dilarang membawa rokok, miras, & narkoba di lingkungan sekolah.\nDilarang bullying atau kekerasan fisik/mental.\nDilarang membawa senjata tajam/barang berbahaya."
        ]);
    }
}
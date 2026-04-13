<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Guru BK & Wali Kelas
        User::create([
            'name' => 'Guru BK',
            'email' => 'bk@rpl.com',
            'password' => Hash::make('password'),
            'role' => 'guru_bk',
        ]);

        User::create([
            'name' => 'Wali Kelas XII-RPL',
            'email' => 'walikelas@rpl.com',
            'password' => Hash::make('password'),
            'role' => 'wali_kelas',
        ]);

        // 2. Daftar 43 Siswa XII-RPL
        $daftar_siswa = [
            "ACHMAD DEVANI RIZQY PRATAMA SETIYAWAN", "AFRIZAL DANI FERDIANSYAH", "AHMAD ZAKY FAZA", 
            "ANDHI LUKMAN SYAH TJAHJONO", "BRYAN ANDRIY SHEVCENKO", "CATHERINE ABIGAIL APRILLIA CANDYSE", 
            "CHELSEA NAYLIXA AZKA", "DAFFA MAULANA WIJAYA", "DENICO TUESDY OESMANA", "DILAN ALAUDIN AMRU", 
            "DIMAS SATRYA IRAWAN", "FADHIL SURYA BUANA", "FAIS FAISHAL HAKIM", "FARDAN HABIBI", 
            "FAREL DWI NUGROHO", "FATCHUR ROCHMAN", "GALANG ARIVIANTO", "HANIFA MAULITA ZAHRA SAFFUDIN", 
            "KENZA EREND PUTRA TAMA", "KHOFIFI AKBAR INDRATAMA", "LUBNA AQIILA SALSABIL", "M. AZRIEL ANHAR", 
            "MARCHELIN EKA FRIANTISA", "MAULANA RIDHO RAMADHAN", "MOCH. DICKY KURNIAWAN", 
            "MOCHAMMAD ALIF RIZKY FADHILAH", "MOCHAMMAD FAJRI HARIANTO", "MOCHAMMAD VALLEN NUR RIZKI PRADANA", 
            "MOH. WIJAYA ANDIKA SAPUTRA", "MUHAMAD FATHUL HADI", "MUHAMMAD FAIRUZ ZAIDAN", "MUHAMMAD IDRIS", 
            "MUHAMMAD MIKAIL KAROMATULLAH", "NASRULLAH AL AMIN", "NOVAN WAHYU HIDAYAT", "NUR AVIVAH MAULUD DIAH", 
            "QODAMA MAULANA YUSUF", "RASSYA RAJA ISLAMI NOVEANSYAH", "RAYHAN ALIF PRATAMA", 
            "RENDI SATRIA NUGROHO WICAKSANA", "RESTU CANDRA NOVIANTO", "RONI KURNIASANDY", "SATRYA PRAMUDYA ANANDITA"
        ];

        // Looping untuk membuat email dari 2 kata pertama nama siswa
        foreach ($daftar_siswa as $nama) {
            $nama_kecil = strtolower($nama); // Ubah jadi huruf kecil
            $pecah_nama = explode(' ', $nama_kecil); // Pisahkan berdasarkan spasi
            
            // Ambil kata pertama
            $email_prefix = $pecah_nama[0];
            
            // Jika ada kata kedua, gabungkan dengan titik
            if (isset($pecah_nama[1])) {
                $email_prefix .= '.' . $pecah_nama[1];
            }
            
            User::create([
                'name' => $nama,
                'email' => $email_prefix . '@rpl.com', // Hasil: nama.depan@rpl.com
                'password' => Hash::make('password'),
                'role' => 'murid',
            ]);
        }
    }
}
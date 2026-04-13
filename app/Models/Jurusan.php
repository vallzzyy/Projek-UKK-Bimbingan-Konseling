<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    // Opsi A: Tentukan kolom yang BOLEH diisi
    protected $fillable = [
        'nama', 
        'singkatan', 
        'deskripsi', 
        'warna', 
        'icon', 
        'is_default'
    ];

    // ATAU Opsi B: Izinkan semua kolom kecuali yang dilarang (kosongkan saja)
    // protected $guarded = []; 
}
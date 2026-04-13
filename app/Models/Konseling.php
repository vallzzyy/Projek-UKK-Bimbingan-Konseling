<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konseling extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk diisi secara massal.
     * Termasuk kolom jam_konseling yang baru kita tambahkan.
     */
    protected $fillable = [
        'user_id',
        'tujuan',
        'topik_masalah',
        'tanggal_pengajuan',
        'jam_konseling', // Kolom baru untuk jam
        'status',
    ];

    /**
     * Relasi: Satu data Konseling dimiliki oleh satu User (Murid).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
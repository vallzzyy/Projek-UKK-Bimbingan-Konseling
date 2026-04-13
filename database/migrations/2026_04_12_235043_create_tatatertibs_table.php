<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tatatertibs', function (Blueprint $table) {
            $table->id();
            $table->string('kategori'); // Contoh: 'Kehadiran Siswa', 'Seragam', 'Larangan'
            $table->text('aturan'); // Isi dari peraturannya
            $table->string('tipe_warna')->default('biru'); // Untuk membedakan warna card (biru/hijau/merah)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tatatertibs');
    }
};

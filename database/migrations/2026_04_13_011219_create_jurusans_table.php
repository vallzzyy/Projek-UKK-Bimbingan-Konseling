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
        Schema::create('jurusans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('singkatan');
            $table->text('deskripsi');
            $table->string('warna')->default('indigo'); // Untuk warna kartu (yellow, blue, red, gray)
            $table->string('icon')->default('🎓'); // Untuk emoji/icon
            $table->boolean('is_default')->default(false); // Kunci agar tidak bisa dihapus
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jurusans');
    }
};

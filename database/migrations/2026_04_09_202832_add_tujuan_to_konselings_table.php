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
        Schema::table('konselings', function (Blueprint $table) {
            // Menambahkan kolom 'tujuan' (Guru BK / Wali Kelas)
            // nullable() digunakan agar data lama tidak error saat migrasi ini dijalankan
            $table->string('tujuan')->nullable()->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('konselings', function (Blueprint $table) {
            // Menghapus kembali kolom 'tujuan' jika migrasi di-rollback
            $table->dropColumn('tujuan');
        });
    }
};
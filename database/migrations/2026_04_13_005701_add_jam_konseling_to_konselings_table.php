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
            // Menambahkan kolom jam setelah kolom tanggal
            $table->time('jam_konseling')->after('tanggal_pengajuan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('konselings', function (Blueprint $table) {
            $table->dropColumn('jam_konseling');
        });
    }
};

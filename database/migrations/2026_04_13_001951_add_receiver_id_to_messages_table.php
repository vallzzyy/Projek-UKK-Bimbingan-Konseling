<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // Kita buat nullable() agar data lama yang sudah ada tidak error 
            // karena tidak punya nilai receiver_id saat ini.
            $table->foreignId('receiver_id')->nullable()->after('sender_id')->constrained('users');
            
            // Kita ubah receiver_role menjadi nullable juga jika sebelumnya belum
            $table->string('receiver_role')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // Perintah untuk membatalkan jika migrasi di-rollback
            $table->dropForeign(['receiver_id']);
            $table->dropColumn('receiver_id');
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users'); // Pengirim (Bisa Murid/Guru)
        
            // TAMBAHKAN KOLOM INI:
            $table->foreignId('receiver_id')->nullable()->constrained('users'); // Penerima Spesifik
        
            $table->string('receiver_role')->nullable(); // Tetap butuh ini untuk awal chat murid
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};

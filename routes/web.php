<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KonselingController;
use App\Http\Controllers\Auth\OtpResetController; // Tambahkan Controller Baru
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Utama (Welcome)
Route::get('/', function () {
    return view('welcome');
});

// 2. FITUR RESET PASSWORD OTP (Diletakkan di luar Auth karena belum login)
Route::post('/forgot-password', [OtpResetController::class, 'sendOtp'])->name('password.email');
Route::get('/verify-otp', function() { return view('auth.verify-otp'); })->name('password.otp_view');
Route::post('/verify-otp', [OtpResetController::class, 'verifyOtp'])->name('password.otp_verify');

// Rute untuk Form Password Baru (Hanya bisa dibuka jika OTP sudah sukses)
Route::get('/reset-password-new', function() {
    if (!session('otp_verified')) {
        return redirect()->route('login');
    }
    return view('auth.reset-password-new');
})->name('password.reset_new');

Route::post('/reset-password-new', [OtpResetController::class, 'updatePassword'])->name('password.update_new');


// --- SEMUA FITUR DALAM AUTH & PREVENT BACK ---
Route::middleware(['auth', 'verified', 'prevent-back'])->group(function () {

    // 3. Dashboard Utama
    Route::get('/dashboard', [KonselingController::class, 'index'])->name('dashboard');

    // 4. Informasi Dinamis (Dapat diakses Murid & Guru)
    Route::get('/tata-tertib', [KonselingController::class, 'tatatertib'])->name('murid.tatatertib');
    Route::get('/poin', [KonselingController::class, 'poin'])->name('murid.poin');
    Route::get('/jurusan', [KonselingController::class, 'jurusan'])->name('murid.jurusan');

    // 5. Fitur Jadwal & Konseling (Sisi Murid)
    Route::get('/jadwal-konseling', [KonselingController::class, 'jadwal'])->name('murid.jadwal');
    Route::post('/jadwal-konseling/simpan', [KonselingController::class, 'store'])->name('murid.konseling.store');
    Route::get('/konseling', [KonselingController::class, 'pengajuan'])->name('konseling.index');

    // 6. MANAJEMEN GURU BK & WALI KELAS
    
    // Rute Daftar Pengajuan Jadwal
    Route::get('/konseling/daftar', [KonselingController::class, 'pengajuan'])->name('guru.konseling.index');

    // Kontrol Status & Hapus Jadwal
    Route::get('/proses-perubahan-status/{id}/{status}', [KonselingController::class, 'updateStatus'])->name('konseling.update_status');
    Route::get('/hapus-jadwal-konseling/{id}', [KonselingController::class, 'destroy'])->name('konseling.destroy');
    
    // Manajemen Poin Siswa
    Route::post('/update-poin-murid/{id}', [KonselingController::class, 'updatePoin'])->name('guru.poin.update');
    Route::post('/kurangi-poin-murid/{id}', [KonselingController::class, 'kurangiPoin'])->name('guru.poin.kurangi');
    Route::post('/tambah-murid-baru', [KonselingController::class, 'storeMurid'])->name('guru.murid.store');

    // Manajemen Tata Tertib
    Route::post('/tata-tertib/simpan', [KonselingController::class, 'storeTatatertib'])->name('guru.tatatertib.store');
    Route::post('/tata-tertib/update/{id}', [KonselingController::class, 'updateTatatertib'])->name('guru.tatatertib.update');
    Route::get('/tata-tertib/hapus/{id}', [KonselingController::class, 'destroyTatatertib'])->name('guru.tatatertib.destroy');

    // Manajemen Jurusan
    Route::post('/jurusan/simpan', [KonselingController::class, 'storeJurusan'])->name('guru.jurusan.store');
    Route::post('/jurusan/update/{id}', [KonselingController::class, 'updateJurusan'])->name('guru.jurusan.update');
    Route::get('/jurusan/hapus/{id}', [KonselingController::class, 'destroyJurusan'])->name('guru.jurusan.destroy');

    // 7. FITUR CHAT PERSONAL (WHATSAPP STYLE)

    // Sisi Murid
    Route::post('/konseling/chat/send', [KonselingController::class, 'sendChat'])->name('murid.konseling.send');
    Route::get('/konseling/chat/{role}', [KonselingController::class, 'chatRoom'])->name('murid.konseling.chat');

    // Sisi Guru BK
    Route::get('/guru/chat', [KonselingController::class, 'chatGuru'])->name('guru.chat.index');
    Route::get('/guru/chat/{id}', [KonselingController::class, 'chatDetail'])->name('guru.chat.detail');
    Route::post('/guru/chat/balas', [KonselingController::class, 'balasChat'])->name('guru.chat.balas');

    // Edit & Hapus Pesan
    Route::post('/chat/edit/{id}', [KonselingController::class, 'editMessage'])->name('chat.edit');
    Route::get('/chat/delete/{id}', [KonselingController::class, 'deleteMessage'])->name('chat.delete');

    // 8. Fitur Curhat AI (Groq)
    Route::get('/curhat-ai', [KonselingController::class, 'curhatAi'])->name('murid.curhatai');
    Route::post('/curhat-ai/chat', [KonselingController::class, 'chatAi'])->name('murid.chat_ai');

    // 9. Pengaturan Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';
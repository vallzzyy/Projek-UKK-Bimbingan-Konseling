<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class OtpResetController extends Controller
{
    /**
     * 1. KIRIM OTP KE GMAIL
     */
    public function sendOtp(Request $request) 
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'Alamat email ini tidak terdaftar di sistem kami.'
        ]);
        
        $otp = rand(100000, 999999);
        $user = User::where('email', $request->email)->first();
        
        // Simpan OTP ke database
        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();

        try {
            Mail::raw("Halo, ini adalah kode OTP Reset Password kamu: $otp. Kode ini berlaku selama 5 menit. Mohon tidak membagikan kode ini kepada siapa pun demi keamanan akun kamu.", function ($message) use ($user) {
                $message->to($user->email)->subject('Kode OTP Reset Password - E-Konseling');
            });
            
            // Simpan email di session agar tetap terbaca di langkah berikutnya
            session(['reset_email' => $user->email]);

            return redirect()->route('password.otp_view')->with('status', 'Kode OTP telah dikirim! Silakan cek Inbox atau Spam Gmail kamu.');
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email. Periksa koneksi internet atau konfigurasi SMTP di file .env kamu.']);
        }
    }

    /**
     * 2. VERIFIKASI OTP
     */
    public function verifyOtp(Request $request) 
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $email = session('reset_email');

        if (!$email) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi verifikasi habis. Silakan masukkan email kembali.']);
        }

        $user = User::where('email', $email)
                    ->where('otp', $request->otp)
                    ->where('otp_expires_at', '>', now())
                    ->first();

        if (!$user) {
            return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kedaluwarsa.']);
        }

        // Tandai verifikasi berhasil di session
        session(['otp_verified' => true]);

        return redirect()->route('password.reset_new');
    }

    /**
     * 3. UPDATE PASSWORD BARU (DENGAN PENGECEKAN EKSTRA)
     */
    public function updatePassword(Request $request) 
    {
        $request->validate([
            'password' => 'required|confirmed|min:8',
        ], [
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.'
        ]);

        // Proteksi berlapis: Pastikan session email dan status verifikasi masih ada
        $email = session('reset_email');
        $isVerified = session('otp_verified');

        if (!$email || !$isVerified) {
            return redirect()->route('login')->withErrors(['email' => 'Akses tidak sah. Silakan ulangi proses reset password.']);
        }

        // Cari user dan update password
        $user = User::where('email', $email)->first();
        
        if ($user) {
            // Kita gunakan save() agar model event terpicu dengan benar
            $user->password = Hash::make($request->password);
            $user->otp = null; // Hapus OTP setelah sukses
            $user->otp_expires_at = null;
            $user->save();

            // Hapus semua data reset dari session agar benar-benar bersih
            session()->forget(['reset_email', 'otp_verified']);

            return redirect()->route('login')->with('status', 'Selamat! Password kamu berhasil diperbarui. Silakan login.');
        }

        return redirect()->route('login')->withErrors(['email' => 'Terjadi kesalahan sistem. Akun tidak ditemukan.']);
    }
}
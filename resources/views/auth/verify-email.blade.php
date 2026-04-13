<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP | E-Konseling SMK Antartika 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800,900" rel="stylesheet" />
    <style>
        body { font-family: 'Figtree', sans-serif; }
        .hero-pattern {
            background-color: #0f4c81;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cg fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7z' /%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="h-full m-0 p-0 overflow-hidden bg-white">

    <div class="flex flex-col md:flex-row h-screen w-full overflow-hidden">
        
        <div class="hero-pattern md:w-5/12 lg:w-1/2 flex flex-col justify-center p-12 lg:p-20 text-white relative">
            <div class="relative z-10">
                <div class="w-20 h-20 bg-white/20 backdrop-blur-lg rounded-[2.5rem] flex items-center justify-center border border-white/30 shadow-2xl mb-10 transform rotate-12 transition-transform hover:rotate-0 duration-500">
                    <span class="text-4xl">📧</span>
                </div>
                <h1 class="text-5xl lg:text-7xl font-black leading-tight mb-6 tracking-tighter">
                    Verifikasi <br> Kode OTP.
                </h1>
                <p class="text-blue-100 text-lg lg:text-xl font-medium max-w-md opacity-80 leading-relaxed">
                    Kami telah mengirimkan 6 digit kode rahasia ke Gmail kamu. Masukkan kode tersebut untuk melanjutkan reset password.
                </p>
                <div class="mt-12 flex items-center gap-4">
                    <div class="h-1 w-12 bg-white/50 rounded-full"></div>
                    <p class="text-[10px] font-black uppercase tracking-[0.4em] text-blue-200">SMK Antartika 1 Sidoarjo</p>
                </div>
            </div>
            <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-white/5 rounded-full blur-3xl"></div>
        </div>

        <div class="w-full md:w-7/12 lg:w-1/2 bg-white flex flex-col justify-center px-8 md:px-16 lg:px-24 py-12 relative overflow-y-auto">
            
            <div class="max-w-md mx-auto w-full py-8">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-gray-300 hover:text-[#0f4c81] font-black text-[10px] uppercase tracking-widest mb-12 transition-all group">
                    <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Batal & Kembali
                </a>

                <div class="mb-10">
                    <h2 class="text-4xl font-black text-gray-800 tracking-tighter">Masukkan Kode</h2>
                    <p class="text-gray-400 font-bold mt-2 leading-relaxed">
                        Periksa folder Inbox atau Spam di Gmail kamu.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-6 p-4 bg-emerald-50 text-emerald-600 rounded-2xl font-bold text-sm border border-emerald-100 text-center">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.otp_verify') }}" class="space-y-8">
                    @csrf
                    
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-3 tracking-widest text-center">6-Digit Kode Keamanan</label>
                        <input type="text" name="otp" maxlength="6" required autofocus 
                            class="w-full bg-gray-50 border border-gray-100 rounded-3xl p-6 text-5xl text-center font-black tracking-[0.3em] focus:ring-4 focus:ring-[#0f4c81]/10 focus:bg-white transition-all outline-none shadow-inner" 
                            placeholder="000000">
                        @error('otp') <p class="text-xs text-red-500 mt-4 font-bold text-center">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full bg-[#0f4c81] hover:bg-blue-900 text-white py-5 rounded-2xl font-black uppercase text-xs tracking-[0.2em] shadow-xl shadow-blue-100 transition-all transform active:scale-95">
                        Verifikasi Sekarang
                    </button>
                </form>

                <div class="mt-12 text-center">
                    <p class="text-[10px] text-gray-300 font-black uppercase tracking-[0.3em]">&copy; {{ date('Y') }} SMK Antartika 1 Sidoarjo</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
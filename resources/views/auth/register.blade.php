<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Siswa | E-Konseling SMK Antartika 1</title>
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
                <div class="w-20 h-20 bg-white/20 backdrop-blur-lg rounded-[2.5rem] flex items-center justify-center border border-white/30 shadow-2xl mb-10 transform -rotate-12 transition-transform hover:rotate-0 duration-500">
                    <span class="text-4xl">📚</span>
                </div>
                <h1 class="text-5xl lg:text-7xl font-black leading-tight mb-6 tracking-tighter">
                    Mulai <br> Perubahanmu.
                </h1>
                <p class="text-blue-100 text-lg lg:text-xl font-medium max-w-md opacity-80 leading-relaxed">
                    Daftarkan akunmu untuk mengakses layanan bimbingan konseling dan pantau poin kedisiplinan secara mandiri.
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
                <a href="/" class="inline-flex items-center gap-2 text-gray-300 hover:text-[#0f4c81] font-black text-[10px] uppercase tracking-widest mb-10 transition-all group">
                    <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Beranda
                </a>

                <div class="mb-8">
                    <h2 class="text-4xl font-black text-gray-800 tracking-tighter">Registrasi Siswa</h2>
                    <p class="text-gray-400 font-bold mt-2">Sudah punya akun? <a href="{{ route('login') }}" class="text-[#0f4c81] hover:underline">Masuk di sini</a></p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest ml-1">Nama Lengkap</label>
                        <input type="text" name="name" :value="old('name')" required autofocus 
                            class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-[#0f4c81] focus:bg-white transition-all outline-none" 
                            placeholder="Contoh: Ahmad Subarjo">
                        @error('name') <p class="text-xs text-red-500 mt-2 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest ml-1">Alamat Email</label>
                        <input type="email" name="email" :value="old('email')" required 
                            class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 text-sm font-bold focus:ring-2 focus:ring-[#0f4c81] focus:bg-white transition-all outline-none" 
                            placeholder="nama@siswa.com">
                        @error('email') <p class="text-xs text-red-500 mt-2 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest ml-1">Kata Sandi</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required 
                                class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 pr-12 text-sm font-bold focus:ring-2 focus:ring-[#0f4c81] focus:bg-white transition-all outline-none" 
                                placeholder="Minimal 8 Karakter">
                            
                            <button type="button" onclick="togglePassword('password', 'eye-1')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#0f4c81] transition-colors">
                                <svg id="eye-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.644C3.67 8.5 7.652 6 12 6c4.348 0 8.33 2.5 9.964 5.678a1.012 1.012 0 010 .644C20.33 15.5 16.348 18 12 18c-4.348 0-8.33-2.5-9.964-5.678z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                        @error('password') <p class="text-xs text-red-500 mt-2 font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest ml-1">Konfirmasi Kata Sandi</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation" required 
                                class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-4 pr-12 text-sm font-bold focus:ring-2 focus:ring-[#0f4c81] focus:bg-white transition-all outline-none" 
                                placeholder="Ulangi Kata Sandi">
                            
                            <button type="button" onclick="togglePassword('password_confirmation', 'eye-2')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#0f4c81] transition-colors">
                                <svg id="eye-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.644C3.67 8.5 7.652 6 12 6c4.348 0 8.33 2.5 9.964 5.678a1.012 1.012 0 010 .644C20.33 15.5 16.348 18 12 18c-4.348 0-8.33-2.5-9.964-5.678z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#0f4c81] hover:bg-blue-900 text-white py-5 rounded-2xl font-black uppercase text-xs tracking-[0.2em] shadow-xl shadow-blue-100 transition-all transform active:scale-95 mt-4">
                        Daftar Akun Baru
                    </button>
                </form>

                <div class="mt-12 text-center">
                    <p class="text-[10px] text-gray-300 font-black uppercase tracking-[0.3em]">&copy; {{ date('Y') }} SMK Antartika 1 Sidoarjo</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = document.getElementById(iconId);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Ganti ke ikon Mata Dicoret
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.822 7.822L21 21m-2.228-2.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                `;
            } else {
                passwordInput.type = 'password';
                // Ganti ke ikon Mata Terbuka
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.644C3.67 8.5 7.652 6 12 6c4.348 0 8.33 2.5 9.964 5.678a1.012 1.012 0 010 .644C20.33 15.5 16.348 18 12 18c-4.348 0-8.33-2.5-9.964-5.678z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                `;
            }
        }
    </script>

</body>
</html>
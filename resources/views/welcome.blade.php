<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Konseling | SMK Antartika 1 Sidoarjo</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800,900&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Figtree', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
        .hero-pattern {
            background-color: #f3f4f6;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cg fill-rule='evenodd'%3E%3Cg fill='%230f4c81' fill-opacity='0.05'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z' /%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="antialiased hero-pattern min-h-screen">
    
    <nav class="fixed w-full z-50 px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center glass rounded-3xl px-8 py-4 shadow-xl border border-white/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#0f4c81] rounded-xl flex items-center justify-center shadow-lg">
                    <span class="text-white text-xl">📚</span>
                </div>
                <div>
                    <h1 class="text-lg font-black text-gray-800 leading-none">E-Konseling</h1>
                    <p class="text-[10px] text-[#0f4c81] font-bold uppercase tracking-widest">SMK Antartika 1 Sidoarjo</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-[#0f4c81] text-white text-xs font-black uppercase rounded-full shadow-lg hover:bg-blue-900 transition-all">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-2.5 text-[#0f4c81] text-xs font-black uppercase rounded-full hover:bg-gray-100 transition-all">
                            Masuk
                        </a>
                        
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-8 py-2.5 bg-[#0f4c81] text-white text-xs font-black uppercase rounded-full shadow-lg hover:bg-blue-900 transition-all active:scale-95 shadow-blue-200">
                                Daftar Akun
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <section class="pt-40 pb-20 px-6">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-8 text-center lg:text-left">
                <div class="inline-block px-4 py-2 bg-blue-100 text-[#0f4c81] rounded-full text-[10px] font-black uppercase tracking-[0.2em] shadow-sm">
                    ✨ Ruang Aman Untuk Setiap Siswa
                </div>
                <h2 class="text-5xl lg:text-7xl font-black text-gray-800 leading-[1.1]">
                    Jadikan Masalahmu <br> <span class="text-[#0f4c81]">Awal Solusimu.</span>
                </h2>
                <p class="text-gray-500 text-lg font-medium leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Platform bimbingan konseling digital SMK Antartika 1 Sidoarjo. Curhat jadi lebih mudah, privasi terjaga, dan solusi selalu ada di genggamanmu.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('login') }}" class="px-10 py-5 bg-[#0f4c81] text-white font-black uppercase text-sm rounded-2xl shadow-2xl hover:bg-blue-900 transition-all hover:-translate-y-1">
                        Mulai Bimbingan Sekarang
                    </a>
                </div>
            </div>

            <div class="relative grid grid-cols-2 gap-4">
                <div class="space-y-4 pt-12">
                    <a href="{{ route('murid.curhatai') }}" class="block p-6 bg-white rounded-[2rem] shadow-xl border border-gray-50 transform hover:-translate-y-2 hover:-rotate-2 transition-all group">
                        <span class="text-3xl">🤖</span>
                        <h4 class="mt-4 font-black text-gray-800 text-sm group-hover:text-[#0f4c81]">Curhat AI</h4>
                        <p class="text-[10px] text-gray-400 mt-2 font-bold uppercase tracking-widest">Respon Kilat 24/7</p>
                    </a>
                    
                    <a href="{{ route('murid.konseling.chat', 'guru_bk') }}" class="block p-6 bg-[#0f4c81] rounded-[2rem] shadow-xl text-white transform hover:-translate-y-2 hover:rotate-2 transition-all">
                        <span class="text-3xl">💬</span>
                        <h4 class="mt-4 font-black text-sm">Chat Personal</h4>
                        <p class="text-[10px] text-blue-200 mt-2 font-bold uppercase tracking-widest">Privasi Terjamin</p>
                    </a>
                </div>

                <div class="space-y-4">
                    <a href="{{ route('murid.jadwal') }}" class="block p-6 bg-emerald-500 rounded-[2rem] shadow-xl text-white transform hover:-translate-y-2 hover:rotate-2 transition-all">
                        <span class="text-3xl">📅</span>
                        <h4 class="mt-4 font-black text-sm">Jadwal Offline</h4>
                        <p class="text-[10px] text-emerald-100 mt-2 font-bold uppercase tracking-widest">Atur Janji Temu</p>
                    </a>

                    <a href="{{ route('murid.poin') }}" class="block p-6 bg-white rounded-[2rem] shadow-xl border border-gray-100 transform hover:-translate-y-2 hover:-rotate-2 transition-all group">
                        <span class="text-3xl">🏆</span>
                        <h4 class="mt-4 font-black text-gray-800 text-sm group-hover:text-[#0f4c81]">Point & Tata Tertib</h4>
                        <p class="text-[10px] text-gray-400 mt-2 font-bold uppercase tracking-widest">Monitor Kedisiplinan</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-10 px-6">
        <div class="max-w-5xl mx-auto glass rounded-[3rem] p-10 border border-white/50 shadow-2xl flex flex-col gap-10">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8 border-b border-gray-100 pb-10">
                <div class="flex items-center gap-6 text-center md:text-left">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-3xl">⏰</div>
                    <div>
                        <h3 class="font-black text-gray-800 text-lg">Jam Operasional BK</h3>
                        <p class="text-gray-500 text-sm font-medium leading-tight">Konselor kami siap membantu <br> pada jam produktif sekolah.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="px-6 py-4 bg-[#0f4c81]/5 rounded-2xl border border-[#0f4c81]/10 text-center">
                        <p class="text-[9px] font-black text-[#0f4c81] uppercase tracking-widest">Senin - Kamis</p>
                        <p class="text-sm font-black text-gray-800">07:00 - 15:00</p>
                    </div>
                    <div class="px-6 py-4 bg-emerald-50 rounded-2xl border border-emerald-100 text-center">
                        <p class="text-[9px] font-black text-emerald-600 uppercase tracking-widest">Jumat</p>
                        <p class="text-sm font-black text-gray-800">07:00 - 11:30</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center gap-6">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">Mari Terhubung Bersama Kami</p>
                <div class="flex gap-6">
                    <a href="https://www.instagram.com/smkantartika1sda/" target="_blank" class="w-12 h-12 bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg transform hover:-translate-y-2 transition-all">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://www.tiktok.com/@smkantartika1sda" target="_blank" class="w-12 h-12 bg-black rounded-2xl flex items-center justify-center shadow-lg transform hover:-translate-y-2 transition-all border border-gray-800">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.17-2.86-.6-4.12-1.31a6.417 6.417 0 01-1.31-1.07V18a6.5 6.5 0 01-6.5 6.5 6.5 6.5 0 01-6.5-6.5 6.5 6.5 0 016.5-6.5c.42 0 .84.04 1.25.12v4.27a2.23 2.23 0 00-1.25-.37 2.25 2.25 0 00-2.25 2.25 2.25 2.25 0 002.25 2.25 2.25 2.25 0 002.25-2.25V0h.02z"/></svg>
                    </a>
                    <a href="https://www.youtube.com/@smkantartika1sidoarjo726" target="_blank" class="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center shadow-lg transform hover:-translate-y-2 transition-all">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-10 text-center">
        <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.4em]">
            &copy; {{ date('Y') }} SMK Antartika 1 Sidoarjo - Tim Bimbingan Konseling
        </p>
    </footer>

</body>
</html>
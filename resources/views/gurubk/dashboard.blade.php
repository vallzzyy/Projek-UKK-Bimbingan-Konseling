<x-app-layout>
    <style>
        /* Sembunyikan Navigasi & Header bawaan Breeze agar konsisten */
        nav, header { display: none !important; }
        body { background-color: #f3f4f6; } /* BG abu-abu seperti dashboard murid */
    </style>

    <div class="max-w-7xl mx-auto bg-white min-h-screen shadow-2xl relative flex flex-col overflow-hidden">
        
        <div class="flex-grow p-8 md:p-12 overflow-y-auto">
            <div class="mb-12 flex justify-between items-start">
                <div>
                    <h2 class="text-3xl font-black text-gray-800">Halo, Bu Prapti! 👋</h2>
                    <p class="text-gray-500 font-medium mt-2 max-w-xl">Selamat datang di Panel Guru BK. Pantau perkembangan dan bimbing siswa SMK Antartika 1 Sidoarjo hari ini.</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit" class="text-xs font-black text-indigo-600 hover:text-indigo-800 uppercase tracking-widest gap-2">Logout</button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                
                <div class="md:col-span-2 relative bg-indigo-700 p-10 rounded-[2.5rem] shadow-xl text-white overflow-hidden group">
                     <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-indigo-600 rounded-full group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center text-3xl mb-8 rotate-[-5deg]">💬</div>
                        <h3 class="text-xl font-black text-white">Chat Masuk (Curhat Siswa)</h3>
                        <p class="mt-3 text-sm text-indigo-100 font-medium leading-relaxed max-w-sm">Dengarkan, pahami, dan bantu bimbing siswa secara pribadi melalui chat berbalas pesan.</p>
                         <a href="{{ route('guru.chat.index') }}" class="mt-8 inline-flex items-center text-xs font-black text-white bg-white/10 hover:bg-white/20 px-6 py-3 rounded-full transition-all uppercase tracking-widest gap-2">
                            Buka Pesan 
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                         </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    
                    <a href="{{ route('guru.konseling.index') }}" class="group relative bg-white p-6 rounded-[2rem] shadow-lg border border-gray-100 hover:border-indigo-600 transition-all transform hover:-translate-y-2 overflow-hidden">
                         <div class="absolute -right-4 -top-4 w-20 h-20 bg-indigo-50 rounded-full group-hover:bg-indigo-600 transition-colors duration-500"></div>
                         <div class="relative w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-3xl mb-5 rotate-[5deg] group-hover:scale-110 transition-transform">📅</div>
                         <h3 class="text-sm font-black text-gray-800 leading-tight">Jadwal Masuk</h3>
                         <p class="text-[10px] text-gray-400 mt-1 font-bold uppercase tracking-widest">Pengajuan Siswa</p>
                    </a>

                    <a href="/poin" class="group relative bg-white p-6 rounded-[2rem] shadow-lg border border-gray-100 hover:border-indigo-600 transition-all transform hover:-translate-y-2 overflow-hidden">
                         <div class="absolute -right-4 -top-4 w-20 h-20 bg-indigo-50 rounded-full group-hover:bg-indigo-600 transition-colors duration-500"></div>
                         <div class="relative w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-3xl mb-5 rotate-[5deg] group-hover:scale-110 transition-transform">🎓</div>
                         <h3 class="text-sm font-black text-gray-800 leading-tight">Daftar Siswa</h3>
                         <p class="text-[10px] text-gray-400 mt-1 font-bold uppercase tracking-widest">Kelola Data Siswa</p>
                     </a>

                    <a href="{{ route('murid.tatatertib') }}" class="group relative bg-white p-6 rounded-[2rem] shadow-lg border border-gray-100 hover:border-indigo-600 transition-all transform hover:-translate-y-2 overflow-hidden">
                         <div class="absolute -right-4 -top-4 w-20 h-20 bg-indigo-50 rounded-full group-hover:bg-indigo-600 transition-colors duration-500"></div>
                         <div class="relative w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-3xl mb-5 rotate-[5deg] group-hover:scale-110 transition-transform">📜</div>
                         <h3 class="text-sm font-black text-gray-800 leading-tight">Tata Tertib</h3>
                         <p class="text-[10px] text-gray-400 mt-1 font-bold uppercase tracking-widest">Aturan Sekolah</p>
                     </a>

                    <a href="{{ route('murid.jurusan') }}" class="group relative bg-white p-6 rounded-[2rem] shadow-lg border border-gray-100 hover:border-indigo-600 transition-all transform hover:-translate-y-2 overflow-hidden">
                         <div class="absolute -right-4 -top-4 w-20 h-20 bg-indigo-50 rounded-full group-hover:bg-indigo-600 transition-colors duration-500"></div>
                         <div class="relative w-14 h-14 bg-indigo-100 rounded-2xl flex items-center justify-center text-3xl mb-5 rotate-[5deg] group-hover:scale-110 transition-transform">🏗️</div>
                         <h3 class="text-sm font-black text-gray-800 leading-tight">Jurusan</h3>
                         <p class="text-[10px] text-gray-400 mt-1 font-bold uppercase tracking-widest">Kelas & Jurusan</p>
                     </a>

                </div>
            </div>

        </div>

         <div class="p-8 text-center bg-gray-50 border-t border-gray-100">
            <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.3em]">Administrator Dashboard • SMK Antartika 1 Sidoarjo</p>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <style>
        /* Sembunyikan Navigasi & Header bawaan agar konsisten */
        nav, header { display: none !important; }
        body { background-color: #f3f4f6; }
    </style>

    <div class="max-w-7xl mx-auto bg-white min-h-screen shadow-2xl relative flex flex-col overflow-hidden">
        
        <div class="flex items-center justify-between px-10 py-6 bg-[#0f4c81] shadow-lg sticky top-0 z-50">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/30">
                    <span class="text-2xl">💬</span>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-white leading-none tracking-wide">Curhat Guru</h1>
                    <p class="text-xs text-blue-200 font-semibold uppercase tracking-widest mt-1">Konsultasi Pribadi Siswa</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="group flex items-center px-5 py-2.5 bg-white/10 hover:bg-white/20 border border-white/30 rounded-full text-xs font-bold text-white transition-all backdrop-blur-sm">
                <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        <div class="flex-grow flex flex-col items-center justify-center p-6 md:p-10 bg-gray-50">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-black text-gray-800 mb-3">Mau curhat dengan siapa hari ini?</h2>
                <p class="text-gray-500 font-medium max-w-lg mx-auto">Pilih konselor kamu di bawah ini. Percakapanmu bersifat rahasia dan aman.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full max-w-4xl">
                
                <a href="{{ route('murid.konseling.chat', 'guru_bk') }}" class="group bg-white p-10 rounded-[3rem] shadow-xl border-2 border-transparent hover:border-blue-500 transition-all transform hover:-translate-y-2 text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <span class="text-8xl">🧕</span>
                    </div>
                    <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center text-5xl mx-auto mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        🧕
                    </div>
                    <h3 class="text-2xl font-black text-gray-800">Bu Prapti</h3>
                    <p class="text-sm text-blue-600 font-black uppercase tracking-widest mt-1">Guru BK</p>
                    <p class="mt-4 text-sm text-gray-500 leading-relaxed font-medium">Bicarakan masalah pribadi, sosial, karir, atau kesulitan belajar kamu secara mendalam.</p>
                    <div class="mt-8 inline-flex items-center text-blue-600 font-black text-xs uppercase tracking-tighter group-hover:translate-x-2 transition-transform">
                        Mulai Chat 
                        <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </div>
                </a>

                <a href="{{ route('murid.konseling.chat', 'walikelas') }}" class="group bg-white p-10 rounded-[3rem] shadow-xl border-2 border-transparent hover:border-green-500 transition-all transform hover:-translate-y-2 text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <span class="text-8xl">👨‍🏫</span>
                    </div>
                    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center text-5xl mx-auto mb-6 group-hover:bg-green-600 group-hover:text-white transition-colors duration-300">
                        👨‍🏫
                    </div>
                    <h3 class="text-2xl font-black text-gray-800">Pak Luthfi</h3>
                    <p class="text-sm text-green-600 font-black uppercase tracking-widest mt-1">Wali Kelas</p>
                    <p class="mt-4 text-sm text-gray-500 leading-relaxed font-medium">Konsultasi mengenai nilai akademik, absensi, atau kendala yang kamu hadapi di dalam kelas.</p>
                    <div class="mt-8 inline-flex items-center text-green-600 font-black text-xs uppercase tracking-tighter group-hover:translate-x-2 transition-transform">
                        Mulai Chat 
                        <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </div>
                </a>

            </div>
        </div>

        <div class="py-6 bg-white text-center border-t border-gray-100">
            <p class="text-[10px] text-gray-400 font-black uppercase tracking-[0.2em]">Kerahasiaan Dijamin • SMK Antartika 1 Sidoarjo</p>
        </div>
    </div>
</x-app-layout>
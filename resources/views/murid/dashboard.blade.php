<x-app-layout>
    <style>
        nav, header { display: none !important; }
        body { background-color: #f3f4f6; } 
    </style>

    <div class="max-w-7xl mx-auto bg-white min-h-screen shadow-2xl relative flex flex-col overflow-hidden">
        
        <div class="flex flex-wrap items-center justify-between px-10 pt-8 pb-6 bg-[#0f4c81] shadow-lg">
            <div class="flex items-center space-x-4 mb-4 sm:mb-0">
                <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center shadow-md border border-white/30">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-white leading-none tracking-wide">SMK Antartika 1</h1>
                    <p class="text-sm text-blue-200 font-semibold uppercase tracking-widest mt-1">Sidoarjo</p>
                </div>
            </div>

            <div class="flex items-center space-x-6 text-right">
                <div class="hidden md:block">
                    <p class="text-xs text-blue-200 font-medium">Selamat Datang,</p>
                    <p class="text-base font-bold text-white max-w-[250px] truncate">{{ Auth::user()->name }}</p>
                </div>
                
                <div class="w-14 h-14 bg-white/10 rounded-full border-2 border-white/40 p-0.5 shadow-sm overflow-hidden">
                    <div class="w-full h-full bg-blue-900/50 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-white/70" fill="currentColor" viewBox="0 0 24 24"><path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="pl-5 border-l border-white/20">
                    @csrf
                    <button type="submit" class="group flex items-center px-4 py-2 bg-red-500/20 hover:bg-red-500/40 border border-red-500/30 rounded-lg text-sm font-bold text-red-200 transition-all shadow-lg backdrop-blur-sm">
                        <svg class="w-5 h-5 mr-1.5 transform group-hover:-translate-x-1 transition-transform text-red-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="flex-grow pb-12">
            
            <div class="p-10">
                <div class="bg-gradient-to-r from-blue-700 to-[#4ca1af] rounded-3xl p-10 text-white shadow-lg relative overflow-hidden">
                    <div class="relative z-10">
                        <p class="text-base font-medium text-blue-100 mb-2">Sistem Informasi</p>
                        <h2 class="text-4xl font-extrabold leading-tight tracking-wide mb-3">BIMBINGAN<br>KONSELING</h2>
                        <p class="text-base font-medium opacity-90 mt-2 bg-blue-800/40 inline-block px-4 py-2 rounded-lg border border-blue-400/30">Siswa Kelas XII-RPL</p>
                    </div>
                    <div class="absolute -right-6 -bottom-6 w-64 h-64 bg-white opacity-10 rounded-full"></div>
                    <div class="absolute right-32 -top-16 w-48 h-48 bg-white opacity-10 rounded-full"></div>
                </div>
            </div>

            <div class="max-w-5xl mx-auto px-10 pt-4">
                <h3 class="text-2xl font-bold text-gray-800 mb-10 border-l-4 border-blue-600 pl-4">Layanan Kami</h3>

                <div class="grid grid-cols-3 gap-y-12 gap-x-4 justify-items-center text-center">
                    
                    <a href="{{ route('murid.tatatertib') }}" class="flex flex-col items-center group w-full">
                        <div class="w-24 h-24 md:w-28 md:h-28 bg-blue-50 rounded-3xl flex items-center justify-center mb-4 shadow-sm border border-blue-100 group-hover:bg-blue-600 transition-all duration-300 transform group-hover:scale-105">
                            <svg class="w-12 h-12 text-blue-600 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <span class="text-base md:text-lg font-bold text-gray-700">Tata Tertib</span>
                    </a>

                    <a href="{{ route('murid.poin') }}" class="flex flex-col items-center group w-full">
                        <div class="w-24 h-24 md:w-28 md:h-28 bg-blue-50 rounded-3xl flex items-center justify-center mb-4 shadow-sm border border-blue-100 group-hover:bg-blue-600 transition-all duration-300 transform group-hover:scale-105">
                            <svg class="w-12 h-12 text-blue-600 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        </div>
                        <span class="text-base md:text-lg font-bold text-gray-700">Poin</span>
                    </a>

                    <a href="{{ route('murid.jurusan') }}" class="flex flex-col items-center group w-full">
                        <div class="w-24 h-24 md:w-28 md:h-28 bg-blue-50 rounded-3xl flex items-center justify-center mb-4 shadow-sm border border-blue-100 group-hover:bg-blue-600 transition-all duration-300 transform group-hover:scale-105">
                            <svg class="w-12 h-12 text-blue-600 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <span class="text-base md:text-lg font-bold text-gray-700">Jurusan</span>
                    </a>

                    <a href="{{ route('murid.jadwal') }}" class="flex flex-col items-center group w-full">
                        <div class="w-24 h-24 md:w-28 md:h-28 bg-blue-50 rounded-3xl flex items-center justify-center mb-4 shadow-sm border border-blue-100 group-hover:bg-blue-600 transition-all duration-300 transform group-hover:scale-105">
                            <svg class="w-12 h-12 text-blue-600 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <span class="text-base md:text-lg font-bold text-gray-700">Jadwal</span>
                    </a>

                    <a href="{{ route('murid.curhatai') }}" class="flex flex-col items-center group w-full">
                        <div class="w-24 h-24 md:w-28 md:h-28 bg-blue-50 rounded-3xl flex items-center justify-center mb-4 shadow-sm border border-blue-100 group-hover:bg-blue-600 transition-all duration-300 transform group-hover:scale-105">
                            <svg class="w-14 h-14 text-blue-600 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <span class="text-base md:text-lg font-bold text-gray-700">Curhat AI</span>
                    </a>

                    <a href="{{ route('konseling.index') }}" class="flex flex-col items-center group w-full">
                        <div class="w-24 h-24 md:w-28 md:h-28 bg-blue-50 rounded-3xl flex items-center justify-center mb-4 shadow-sm border border-blue-100 group-hover:bg-blue-600 transition-all duration-300 transform group-hover:scale-105">
                            <svg class="w-12 h-12 text-blue-600 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                        </div>
                        <span class="text-base md:text-lg font-bold text-gray-700">Curhat Guru</span>
                    </a>

                </div>
            </div>
        </div>

        <footer class="bg-gray-50 border-t border-gray-200 py-6 text-center mt-auto">
            <p class="text-sm text-gray-500 font-medium">&copy; 2026 SMK Antartika 1 Sidoarjo.</p>
        </footer>
    </div>
</x-app-layout>
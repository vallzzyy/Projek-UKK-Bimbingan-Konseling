<x-app-layout>
    <style>
        nav, header { display: none !important; }
        body { background-color: #f3f4f6; } 
    </style>

    <div class="max-w-7xl mx-auto bg-white min-h-screen shadow-2xl relative flex flex-col overflow-hidden">
        
        <div class="flex flex-wrap items-center justify-between px-10 pt-8 pb-6 bg-[#0f4c81] shadow-lg">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center shadow-md border border-white/30">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-white leading-tight tracking-wide">SMK Antartika 1</h1>
                    <p class="text-sm text-blue-200 font-semibold uppercase tracking-widest mt-1">Sidoarjo</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="group flex items-center px-6 py-3 bg-white/10 hover:bg-white/20 border border-white/30 rounded-full text-sm font-bold text-white transition-all shadow-lg backdrop-blur-sm">
                <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        <div class="flex-grow p-10 pb-16">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-black text-gray-800 uppercase tracking-tighter mb-3">Kompetensi Keahlian</h2>
                    <p class="text-lg text-gray-500 font-medium">Mengenal lebih dekat jurusan-jurusan unggulan di sekolah kita.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    
                    <div class="bg-white border border-gray-100 rounded-[2rem] p-8 shadow-xl hover:shadow-2xl transition-all group overflow-hidden relative">
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-yellow-50 rounded-full group-hover:bg-yellow-100 transition-colors z-0"></div>
                        <div class="relative z-10 flex items-start space-x-6">
                            <div class="w-20 h-20 bg-yellow-500 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-yellow-200">
                                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-gray-800 mb-2">TITL</h3>
                                <p class="text-sm font-bold text-yellow-600 mb-3 uppercase tracking-widest">Teknik Instalasi Tenaga Listrik</p>
                                <p class="text-gray-500 text-sm leading-relaxed">Mempelajari pemasangan, pengoperasian, dan perbaikan instalasi listrik, motor listrik, hingga sistem kontrol PLC.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-100 rounded-[2rem] p-8 shadow-xl hover:shadow-2xl transition-all group overflow-hidden relative">
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-50 rounded-full group-hover:bg-blue-100 transition-colors z-0"></div>
                        <div class="relative z-10 flex items-start space-x-6">
                            <div class="w-20 h-20 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-gray-800 mb-2">RPL</h3>
                                <p class="text-sm font-bold text-blue-600 mb-3 uppercase tracking-widest">Rekayasa Perangkat Lunak</p>
                                <p class="text-gray-500 text-sm leading-relaxed">Mendalami dunia pemrograman, pembuatan aplikasi web/mobile, database, hingga desain UI/UX.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-100 rounded-[2rem] p-8 shadow-xl hover:shadow-2xl transition-all group overflow-hidden relative">
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-red-50 rounded-full group-hover:bg-red-100 transition-colors z-0"></div>
                        <div class="relative z-10 flex items-start space-x-6">
                            <div class="w-20 h-20 bg-red-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-red-200">
                                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-gray-800 mb-2">TKR</h3>
                                <p class="text-sm font-bold text-red-600 mb-3 uppercase tracking-widest">Teknik Kendaraan Ringan</p>
                                <p class="text-gray-500 text-sm leading-relaxed">Fokus pada perawatan dan perbaikan mesin otomotif, sistem kelistrikan mobil, serta sasis kendaraan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-100 rounded-[2rem] p-8 shadow-xl hover:shadow-2xl transition-all group overflow-hidden relative">
                        <div class="absolute -right-10 -top-10 w-40 h-40 bg-gray-100 rounded-full group-hover:bg-gray-200 transition-colors z-0"></div>
                        <div class="relative z-10 flex items-start space-x-6">
                            <div class="w-20 h-20 bg-gray-700 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-gray-200">
                                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-gray-800 mb-2">TPM</h3>
                                <p class="text-sm font-bold text-gray-600 mb-3 uppercase tracking-widest">Teknik Pemesinan</p>
                                <p class="text-gray-500 text-sm leading-relaxed">Mempelajari teknik manufaktur, pengoperasian mesin bubut, mesin milling, hingga mesin modern CNC.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <footer class="bg-gray-50 border-t border-gray-200 py-6 text-center mt-auto">
            <p class="text-sm text-gray-500 font-medium">&copy; 2026 SMK Antartika 1 Sidoarjo.</p>
        </footer>
    </div>
</x-app-layout>
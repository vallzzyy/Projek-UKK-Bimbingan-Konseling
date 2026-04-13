<x-app-layout>
    <style>
        nav, header { display: none !important; }
        body { background-color: #f3f4f6; }
        /* Custom scrollbar agar lebih cantik seperti WA */
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #0f4c81; border-radius: 10px; }
    </style>

    <div class="max-w-7xl mx-auto bg-white min-h-screen shadow-2xl flex overflow-hidden border-x border-gray-200">
        
        <div class="w-full md:w-1/3 border-r border-gray-100 flex flex-col bg-gray-50">
            <div class="p-6 bg-[#0f4c81] text-white shadow-lg">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-black uppercase tracking-tighter">Inbox Konseling</h2>
                        <p class="text-[10px] text-blue-200 font-bold uppercase tracking-widest">Manajemen Pesan Siswa</p>
                    </div>
                    <a href="{{ route('dashboard') }}" class="p-2 bg-white/10 rounded-xl hover:bg-white/20 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    </a>
                </div>
                <div class="relative">
                    <input type="text" placeholder="Cari nama murid..." class="w-full bg-white/10 border-none rounded-xl text-xs placeholder-white/50 text-white focus:ring-white/30 p-3 pl-10">
                    <svg class="w-4 h-4 absolute left-3 top-3 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            <div class="flex-grow overflow-y-auto custom-scrollbar">
                @forelse($daftarChat as $idMurid => $chats)
                    @php 
                        $pesanTerakhir = $chats->last();
                        $dataMurid = ($pesanTerakhir->sender_id == Auth::id()) ? $pesanTerakhir->receiver : $pesanTerakhir->sender;
                        
                        // LOGIKA ONLINE: Cek apakah last_seen kurang dari 5 menit
                        $isOnline = $dataMurid && $dataMurid->last_seen >= now()->subMinutes(5);
                    @endphp

                    @if($dataMurid)
                    <a href="{{ route('guru.chat.detail', $dataMurid->id) }}" class="flex items-center p-5 border-b border-gray-100 hover:bg-white transition-all group relative">
                        <div class="relative mr-4">
                            <div class="w-12 h-12 bg-[#0f4c81] rounded-2xl flex items-center justify-center text-white font-black shadow-md group-hover:rotate-6 transition-transform uppercase">
                                {{ substr($dataMurid->name, 0, 2) }}
                            </div>
                            
                            @if($isOnline)
                                <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-white"></span>
                                </span>
                            @endif
                        </div>

                        <div class="flex-grow">
                            <div class="flex justify-between items-center mb-1">
                                <h4 class="font-black text-gray-800 text-sm flex items-center">
                                    {{ $dataMurid->name }}
                                </h4>
                                <span class="text-[9px] text-gray-400 font-bold uppercase">{{ $pesanTerakhir->created_at->format('H:i') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <p class="text-xs text-gray-500 truncate font-medium italic max-w-[150px]">
                                    {{ $pesanTerakhir->sender_id == Auth::id() ? 'Anda: ' : '' }}"{{ $pesanTerakhir->message }}"
                                </p>
                                @if($isOnline)
                                    <span class="text-[8px] bg-emerald-100 text-emerald-600 px-2 py-0.5 rounded-full font-black uppercase">Aktif</span>
                                @endif
                            </div>
                        </div>
                    </a>
                    @endif
                @empty
                    <div class="flex flex-col items-center justify-center h-64 text-gray-400">
                        <span class="text-5xl mb-4">📭</span>
                        <p class="text-xs font-bold uppercase tracking-widest">Belum ada percakapan</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="hidden md:flex flex-grow flex-col items-center justify-center bg-gray-50/30">
            <div class="text-center">
                <div class="w-24 h-24 bg-blue-100 rounded-[2rem] flex items-center justify-center mx-auto mb-6 shadow-inner">
                    <span class="text-5xl animate-bounce">💬</span>
                </div>
                <h3 class="text-2xl font-black text-gray-800 mb-2 tracking-tighter uppercase">Pilih Percakapan</h3>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-widest">Klik nama murid untuk membalas curhatan</p>
            </div>
        </div>
    </div>
</x-app-layout>
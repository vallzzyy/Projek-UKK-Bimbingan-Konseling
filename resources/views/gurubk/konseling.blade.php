<x-app-layout>
    <style>
        nav, header { display: none !important; }
        body { background-color: #f3f4f6; }
    </style>

    <div class="max-w-7xl mx-auto bg-white min-h-screen shadow-2xl relative flex flex-col overflow-hidden border-x border-gray-200">
        
        <div class="flex items-center justify-between px-10 py-6 bg-[#4338ca] shadow-lg sticky top-0 z-50">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/30">
                    <span class="text-2xl">📅</span>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-white leading-none tracking-wide">Daftar Pengajuan Jadwal</h1>
                    <p class="text-xs text-indigo-200 font-semibold uppercase tracking-widest mt-1 font-bold">SMK Antartika 1 Sidoarjo</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="group flex items-center px-5 py-2.5 bg-white/10 hover:bg-white/20 border border-white/30 rounded-full text-xs font-bold text-white transition-all backdrop-blur-sm">
                <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
        </div>

        <div class="p-6 md:p-10 bg-gray-50 flex-grow overflow-y-auto">
            <div class="max-w-6xl mx-auto">
                
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-500 text-white text-sm font-bold rounded-2xl shadow-lg flex items-center gap-3 animate-pulse">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="bg-white rounded-[2.5rem] shadow-xl p-8 border border-gray-100">
                    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-black text-gray-800">Manajemen Konseling</h2>
                            <p class="text-sm text-gray-500 font-medium">Data pengajuan jadwal dari murid yang masuk ke sistem.</p>
                        </div>
                        <div class="px-4 py-2 bg-indigo-50 rounded-xl">
                            <p class="text-[10px] font-black text-indigo-600 uppercase tracking-widest text-center">Total: {{ $data_konseling->count() }} Pengajuan</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-gray-400 text-[10px] uppercase tracking-widest border-b border-gray-100">
                                    <th class="pb-4 px-4">Nama Siswa</th>
                                    <th class="pb-4">Topik Masalah</th>
                                    <th class="pb-4 text-center">Tanggal</th>
                                    <th class="pb-4 text-center">Jam</th> <th class="pb-4 text-center">Status</th>
                                    <th class="pb-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($data_konseling as $item)
                                <tr class="hover:bg-indigo-50/30 transition-all group">
                                    <td class="py-6 px-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center text-white font-black text-xs shadow-md uppercase">
                                                {{ substr($item->user->name, 0, 2) }}
                                            </div>
                                            <span class="font-black text-gray-800">{{ $item->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-6">
                                        <p class="font-bold text-gray-600 text-sm italic">"{{ $item->topik_masalah }}"</p>
                                    </td>
                                    <td class="py-6 text-center">
                                        <span class="text-gray-800 font-black text-sm">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</span>
                                    </td>
                                    <td class="py-6 text-center">
                                        <span class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-lg font-black text-sm border border-indigo-100">
                                            {{ $item->jam_konseling ? \Carbon\Carbon::parse($item->jam_konseling)->format('H:i') : '--:--' }} WIB
                                        </span>
                                    </td>
                                    <td class="py-6 text-center">
                                        @if($item->status == 'menunggu')
                                            <span class="bg-amber-100 text-amber-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase border border-amber-200 shadow-sm">Menunggu</span>
                                        @elseif($item->status == 'disetujui')
                                            <span class="bg-emerald-100 text-emerald-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase border border-emerald-200 shadow-sm">Disetujui</span>
                                        @elseif($item->status == 'ditolak')
                                            <span class="bg-rose-100 text-rose-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase border border-rose-200 shadow-sm">Ditolak</span>
                                        @else
                                            <span class="bg-indigo-100 text-indigo-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase border border-indigo-200 shadow-sm">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="py-6 text-center">
                                        <div class="flex justify-center gap-3">
                                            @if($item->status == 'menunggu')
                                                <a href="{{ route('konseling.update_status', ['id' => $item->id, 'status' => 'disetujui']) }}" 
                                                   class="p-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl shadow-md transition-all active:scale-90 flex items-center justify-center">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                </a>

                                                <a href="{{ route('konseling.update_status', ['id' => $item->id, 'status' => 'ditolak']) }}" 
                                                   class="p-2.5 bg-rose-500 hover:bg-rose-600 text-white rounded-xl shadow-md transition-all active:scale-90 flex items-center justify-center">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </a>
                                            @elseif($item->status == 'disetujui')
                                                <a href="{{ route('konseling.update_status', ['id' => $item->id, 'status' => 'selesai']) }}" 
                                                   class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-black uppercase rounded-xl shadow-lg transition-all flex items-center gap-2 active:scale-95">
                                                    <span>Tandai Selesai</span>
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                </a>
                                            @else
                                                <a href="{{ route('konseling.destroy', $item->id) }}" 
                                                   onclick="return confirm('Yakin ingin menghapus riwayat atas nama {{ $item->user->name }} ini?')"
                                                   class="p-2.5 bg-gray-100 hover:bg-red-500 text-gray-400 hover:text-white rounded-xl shadow-sm transition-all active:scale-90 flex items-center justify-center" title="Hapus Riwayat">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-24 text-center">
                                        <p class="text-gray-400 font-black uppercase tracking-widest text-[10px]">Belum ada pengajuan masuk</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <p class="mt-8 text-center text-[10px] text-gray-400 font-black uppercase tracking-[0.4em]">Sistem Manajemen Bimbingan Konseling</p>
            </div>
        </div>
    </div>
</x-app-layout>
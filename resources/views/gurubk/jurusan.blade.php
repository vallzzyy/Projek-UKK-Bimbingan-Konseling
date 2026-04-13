<x-app-layout>
    <style>
        nav, header { display: none !important; }
        body { background-color: #f3f4f6; }
        
        /* Tambahan CSS agar teks di dalam ikon tidak meluber */
        .icon-container {
            width: 3rem; /* w-12 */
            height: 3rem; /* h-12 */
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            text-align: center;
            word-break: break-all;
            line-height: 1;
            padding: 2px;
        }
    </style>

    <div class="max-w-7xl mx-auto bg-white min-h-screen shadow-2xl relative flex flex-col overflow-hidden border-x border-gray-200">
        
        <div class="flex items-center justify-between px-10 py-6 bg-[#4338ca] shadow-lg sticky top-0 z-50">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/30">
                    <span class="text-2xl">🎓</span>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-white leading-none tracking-wide">Manajemen Jurusan</h1>
                    <p class="text-xs text-indigo-200 font-semibold uppercase tracking-widest mt-1 font-bold">SMK Antartika 1 Sidoarjo</p>
                </div>
            </div>
            <div class="flex gap-3">
                <button onclick="openModal('modalTambah')" class="flex items-center px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 border border-white/30 rounded-full text-xs font-bold text-white transition-all shadow-lg">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                    Tambah Jurusan
                </button>
                <a href="{{ route('dashboard') }}" class="group flex items-center px-5 py-2.5 bg-white/10 hover:bg-white/20 border border-white/30 rounded-full text-xs font-bold text-white transition-all backdrop-blur-sm">
                    <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
            </div>
        </div>

        <div class="p-6 md:p-10 bg-gray-50 flex-grow overflow-y-auto">
            <div class="max-w-6xl mx-auto">
                
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-500 text-white text-sm font-bold rounded-2xl shadow-lg flex items-center gap-3">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="bg-white rounded-[2.5rem] shadow-xl p-8 border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-gray-400 text-[10px] uppercase tracking-widest border-b border-gray-100">
                                    <th class="pb-4 px-4">Icon & Jurusan</th>
                                    <th class="pb-4">Singkatan</th>
                                    <th class="pb-4">Deskripsi</th>
                                    <th class="pb-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($semua_jurusan as $item)
                                <tr class="hover:bg-indigo-50/30 transition-all group">
                                    <td class="py-6 px-4">
                                        <div class="flex items-center gap-4">
                                            <div class="icon-container rounded-2xl text-[10px] font-bold shadow-inner 
                                                {{ $item->warna == 'yellow' ? 'bg-amber-100 text-amber-600' : '' }}
                                                {{ $item->warna == 'blue' ? 'bg-blue-100 text-blue-600' : '' }}
                                                {{ $item->warna == 'red' ? 'bg-rose-100 text-rose-600' : '' }}
                                                {{ $item->warna == 'gray' ? 'bg-slate-100 text-slate-600' : '' }}
                                                {{ !in_array($item->warna, ['yellow','blue','red','gray']) ? 'bg-indigo-100 text-indigo-600' : '' }}">
                                                {{ $item->icon }}
                                            </div>
                                            <div>
                                                <p class="font-black text-gray-800 uppercase tracking-tight text-sm">{{ $item->nama }}</p>
                                                @if($item->is_default)
                                                    <span class="text-[8px] bg-gray-100 text-gray-400 px-2 py-0.5 rounded-md font-black uppercase">Jurusan Utama</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-6">
                                        <span class="px-3 py-1 bg-white border border-gray-200 rounded-lg font-black text-indigo-600 text-xs shadow-sm">{{ $item->singkatan }}</span>
                                    </td>
                                    <td class="py-6 max-w-xs">
                                        <p class="text-xs text-gray-500 font-medium line-clamp-2">{{ $item->deskripsi }}</p>
                                    </td>
                                    <td class="py-6 text-center">
                                        <div class="flex justify-center gap-2">
                                            <button onclick="openEditModal({{ json_encode($item) }})" class="p-2 bg-indigo-100 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all shadow-sm">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 vectors-1.414 1.414L11.414 10l4.243 4.243 9.414-9.414z"/></svg>
                                            </button>
                                            
                                            @if(!$item->is_default)
                                            <a href="{{ route('guru.jurusan.destroy', $item->id) }}" onclick="return confirm('Hapus jurusan ini?')" class="p-2 bg-rose-100 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </a>
                                            @else
                                            <div class="p-2 bg-gray-50 text-gray-300 rounded-xl cursor-not-allowed border border-gray-100" title="Jurusan Utama Tidak Bisa Dihapus">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modalTambah" class="fixed inset-0 z-[100] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closeModal('modalTambah')"></div>
            <div class="relative bg-white rounded-[2.5rem] shadow-2xl p-8 max-w-lg w-full">
                <h3 class="text-xl font-black text-gray-800 mb-6">Tambah Jurusan Baru</h3>
                <form action="{{ route('guru.jurusan.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-1">Nama Lengkap Jurusan</label>
                        <input type="text" name="nama" required class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 text-sm font-bold focus:ring-[#4338ca]">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-400 mb-1">Singkatan</label>
                            <input type="text" name="singkatan" required class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 text-sm font-bold focus:ring-[#4338ca]">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-400 mb-1">Icon (Emoji/Teks)</label>
                            <input type="text" name="icon" placeholder="⚡ atau code" required class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 text-sm font-bold focus:ring-[#4338ca]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-1">Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="3" required class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 text-sm font-bold focus:ring-[#4338ca]"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-[#4338ca] text-white py-4 rounded-2xl font-black shadow-lg">Simpan Jurusan</button>
                </form>
            </div>
        </div>
    </div>

    <div id="modalEdit" class="fixed inset-0 z-[100] hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" onclick="closeModal('modalEdit')"></div>
            <div class="relative bg-white rounded-[2.5rem] shadow-2xl p-8 max-w-lg w-full">
                <h3 class="text-xl font-black text-gray-800 mb-6">Edit Data Jurusan</h3>
                <form id="formEdit" action="" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="is_default" id="edit_is_default">
                    
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-1">Nama Lengkap Jurusan</label>
                        <input type="text" name="nama" id="edit_nama" required class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 text-sm font-bold focus:ring-[#4338ca]">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-400 mb-1">Singkatan</label>
                            <input type="text" name="singkatan" id="edit_singkatan" required class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 text-sm font-bold focus:ring-[#4338ca]">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-400 mb-1">Icon (Emoji/Teks)</label>
                            <input type="text" name="icon" id="edit_icon" required class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 text-sm font-bold focus:ring-[#4338ca]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-400 mb-1">Deskripsi Singkat</label>
                        <textarea name="deskripsi" id="edit_deskripsi" rows="3" required class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 text-sm font-bold focus:ring-[#4338ca]"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black shadow-lg">Update Data Jurusan</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) { 
            document.getElementById(id).classList.remove('hidden'); 
        }
        
        function closeModal(id) { 
            document.getElementById(id).classList.add('hidden'); 
        }

        function openEditModal(data) {
            // 1. Set Action Form ke route update yang sesuai
            document.getElementById('formEdit').action = "/jurusan/update/" + data.id;
            
            // 2. Isi value input dengan data dari database
            document.getElementById('edit_nama').value = data.nama;
            document.getElementById('edit_singkatan').value = data.singkatan;
            document.getElementById('edit_icon').value = data.icon;
            document.getElementById('edit_deskripsi').value = data.deskripsi;
            document.getElementById('edit_is_default').value = data.is_default;

            // 3. Tampilkan Modal
            openModal('modalEdit');
        }
    </script>
</x-app-layout>
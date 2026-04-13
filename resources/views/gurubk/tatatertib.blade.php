<x-app-layout>
    <style> nav, header { display: none !important; } body { background-color: #f3f4f6; } </style>
    <div class="max-w-7xl mx-auto bg-white min-h-screen shadow-2xl relative flex flex-col">
        
        <div class="flex items-center justify-between px-10 pt-8 pb-6 bg-[#0f4c81] shadow-lg">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center shadow-md border border-white/30">
                    <span class="text-3xl">📜</span>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-white leading-tight tracking-wide">Manajemen Tata Tertib</h1>
                    <p class="text-sm text-blue-200 font-semibold uppercase tracking-widest">Panel Guru BK</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="group flex items-center px-6 py-3 bg-white/10 hover:bg-white/20 border border-white/30 rounded-full text-sm font-bold text-white transition-all shadow-lg backdrop-blur-sm">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali
            </a>
        </div>

        <div class="flex-grow pb-16 pt-12 px-10">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-center mb-10 border-b border-gray-100 pb-6">
                    <h2 class="text-3xl font-extrabold text-gray-900 uppercase tracking-tighter">Daftar Aturan</h2>
                    <button onclick="bukaModalTambah()" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-black text-sm rounded-xl shadow-lg transition-transform active:scale-95 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg> Tambah Kategori Aturan
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @forelse($semua_aturan as $item)
                        @php
                            $theme = [
                                'biru' => ['bg' => 'border-gray-100', 'icon' => 'bg-blue-100 text-blue-600 group-hover:bg-blue-600', 'title' => 'text-blue-800', 'border' => 'border-blue-50', 'icon_li' => 'text-blue-400'],
                                'hijau' => ['bg' => 'border-gray-100', 'icon' => 'bg-green-100 text-green-600 group-hover:bg-green-600', 'title' => 'text-green-800', 'border' => 'border-green-50', 'icon_li' => 'text-green-400'],
                                'merah' => ['bg' => 'border-red-100 border-l-4', 'icon' => 'bg-red-100 text-red-600 group-hover:bg-red-600', 'title' => 'text-red-800', 'border' => 'border-red-50', 'icon_li' => 'text-red-400'],
                            ];
                            $t = $theme[$item->tipe_warna] ?? $theme['biru'];
                            $rules = explode("\n", $item->aturan);
                        @endphp
                        <div class="bg-white rounded-3xl p-8 border {{ $t['bg'] }} shadow-xl relative group">
                            
                            <div class="absolute top-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button onclick="bukaModalEdit({{ $item->id }}, '{{ addslashes($item->kategori) }}', '{{ $item->tipe_warna }}', `{{ addslashes($item->aturan) }}`)" class="p-2 bg-yellow-100 text-yellow-600 rounded-lg hover:bg-yellow-500 hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <a href="{{ route('guru.tatatertib.destroy', $item->id) }}" onclick="return confirm('Yakin ingin menghapus kategori aturan ini?')" class="p-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-500 hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </a>
                            </div>

                            <div class="flex items-center mb-8 border-b {{ $t['border'] }} pb-5 mt-2">
                                <div class="w-14 h-14 {{ $t['icon'] }} rounded-full flex items-center justify-center shadow-inner group-hover:text-white transition-colors">
                                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div class="ml-5 pr-10">
                                    <h3 class="text-xl font-bold {{ $t['title'] }} leading-tight">{{ $item->kategori }}</h3>
                                </div>
                            </div>
                            <ul class="space-y-4 text-gray-700 text-sm font-medium">
                                @foreach($rules as $rule)
                                    @if(trim($rule))
                                    <li class="flex items-start">
                                        <svg class="w-5 h-5 {{ $t['icon_li'] }} mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ trim($rule) }}
                                    </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @empty
                        <div class="col-span-3 text-center text-gray-400 py-10 font-bold border-2 border-dashed border-gray-200 rounded-3xl">Belum ada data tata tertib. Silakan tambahkan.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div id="modalForm" class="fixed inset-0 z-[99] hidden flex items-center justify-center bg-gray-900/50 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-[2rem] shadow-2xl p-8 max-w-lg w-full mx-4 transform scale-95 transition-transform duration-200" id="modalFormContent">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-black text-gray-800" id="modalTitle">Tambah Aturan Baru</h3>
                <button onclick="tutupModal()" class="text-gray-400 hover:text-red-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            
            <form id="formAturan" method="POST" action="{{ route('guru.tatatertib.store') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori (Judul Kartu)</label>
                        <input type="text" name="kategori" id="inputKategori" required placeholder="Contoh: Seragam Sekolah" class="w-full border-2 border-gray-200 rounded-xl p-3 font-bold text-gray-700 focus:border-[#0f4c81] focus:ring-[#0f4c81]">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Tema Warna</label>
                        <select name="tipe_warna" id="inputWarna" class="w-full border-2 border-gray-200 rounded-xl p-3 font-bold text-gray-700 focus:border-[#0f4c81] focus:ring-[#0f4c81]">
                            <option value="biru">Biru (Umum/Kehadiran)</option>
                            <option value="hijau">Hijau (Seragam/Kerapian)</option>
                            <option value="merah">Merah (Larangan Keras)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Daftar Aturan <span class="text-xs text-gray-400 font-normal">(Tekan Enter untuk membuat poin aturan baru)</span></label>
                        <textarea name="aturan" id="inputAturan" required rows="5" placeholder="1. Aturan pertama...&#10;2. Aturan kedua..." class="w-full border-2 border-gray-200 rounded-xl p-3 font-medium text-gray-700 focus:border-[#0f4c81] focus:ring-[#0f4c81]"></textarea>
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <button type="button" onclick="tutupModal()" class="flex-1 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-[#0f4c81] hover:bg-blue-900 text-white font-black rounded-xl shadow-lg transition-transform active:scale-95">Simpan Aturan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function bukaModalTambah() {
            document.getElementById('modalTitle').innerText = 'Tambah Kategori Aturan';
            document.getElementById('formAturan').action = "{{ route('guru.tatatertib.store') }}";
            document.getElementById('inputKategori').value = '';
            document.getElementById('inputWarna').value = 'biru';
            document.getElementById('inputAturan').value = '';
            bukaModal();
        }

        function bukaModalEdit(id, kategori, warna, aturan) {
            document.getElementById('modalTitle').innerText = 'Edit Kategori Aturan';
            document.getElementById('formAturan').action = "/tata-tertib/update/" + id;
            document.getElementById('inputKategori').value = kategori;
            document.getElementById('inputWarna').value = warna;
            document.getElementById('inputAturan').value = aturan;
            bukaModal();
        }

        function bukaModal() {
            const modal = document.getElementById('modalForm');
            const content = document.getElementById('modalFormContent');
            modal.classList.remove('hidden');
            setTimeout(() => { content.classList.remove('scale-95'); content.classList.add('scale-100'); }, 10);
        }

        function tutupModal() {
            const modal = document.getElementById('modalForm');
            const content = document.getElementById('modalFormContent');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            setTimeout(() => { modal.classList.add('hidden'); }, 200);
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}",
                showConfirmButton: false, timer: 3000, background: '#ffffff', iconColor: '#0f4c81',
                customClass: { title: 'font-black text-[#0f4c81]', popup: 'rounded-[2rem]' }
            });
        @endif
    </script>
</x-app-layout>
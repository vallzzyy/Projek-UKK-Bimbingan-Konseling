<x-app-layout>
    <style>
        nav, header { display: none !important; }
        body { background-color: #f3f4f6; } 
    </style>

    <div class="flex items-center justify-between px-10 pt-8 pb-6 bg-[#0f4c81] shadow-lg">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center shadow-md border border-white/30">
                <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-white leading-tight tracking-wide">SMK Antartika 1</h1>
                <p class="text-sm text-blue-200 font-semibold uppercase tracking-widest">Sidoarjo (Panel Guru)</p>
            </div>
        </div>
        
        <a href="{{ route('dashboard') }}" class="group flex items-center px-6 py-3 bg-white/10 hover:bg-white/20 border border-white/30 rounded-full text-sm font-bold text-white transition-all shadow-lg backdrop-blur-sm">
            <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    <div class="flex-grow p-10 pb-4">
        <div class="max-w-5xl mx-auto relative flex flex-col h-full">
            <div class="flex justify-between items-end mb-6">
                <div>
                    <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tighter">Manajemen Poin</h2>
                    <p class="text-gray-500 font-medium">Data Pelanggaran Siswa Kelas XII-RPL</p>
                </div>
                <div class="flex gap-6 items-end">
                    <button onclick="bukaModalSiswa()" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-black text-xs uppercase tracking-widest rounded-xl shadow-lg transition-all active:scale-95 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        Tambah Siswa
                    </button>
                    
                    <div class="text-right border-l-2 border-gray-200 pl-6">
                        <span class="text-xs font-bold text-gray-400 uppercase">Limit Poin</span>
                        <p class="text-2xl font-black text-red-600">100</p>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-100 rounded-3xl shadow-xl overflow-hidden flex-grow flex flex-col">
                <div class="overflow-y-auto h-[550px] custom-scrollbar">
                    <table class="w-full text-left border-collapse sticky-header-table">
                        <thead class="sticky top-0 z-10 bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">No</th>
                                <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Nama Siswa</th>
                                <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest text-center">Jumlah Poin</th>
                                <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest text-center">Status / Peringatan</th>
                                <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest text-center">Aksi Guru</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($semua_murid as $index => $murid)
                            <tr class="hover:bg-blue-50/30 transition-colors">
                                <td class="px-8 py-5 text-sm font-bold text-gray-400">{{ $index + 1 }}</td>
                                <td class="px-8 py-5 text-sm font-extrabold text-gray-800">{{ $murid->name }}</td>
                                <td class="px-8 py-5 text-center">
                                    <span class="inline-block px-4 py-1 rounded-full font-black text-sm 
                                        {{ $murid->point >= 100 ? 'bg-red-100 text-red-700' : ($murid->point >= 50 ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700') }}">
                                        {{ $murid->point }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    @if($murid->point >= 100)
                                        <span class="inline-flex items-center text-red-600 font-black text-xs uppercase tracking-widest justify-center">
                                            Dikeluarkan
                                        </span>
                                    @elseif($murid->point >= 50)
                                        <div class="flex flex-col items-center justify-center">
                                            <span class="text-orange-600 font-black text-[10px] uppercase tracking-tighter animate-pulse">
                                                ⚠️ Poin Tinggi!
                                            </span>
                                            <div class="w-32 h-1.5 bg-gray-100 rounded-full mt-1 overflow-hidden shadow-inner">
                                                <div class="h-full bg-orange-500 rounded-full" style="width: {{ $murid->point }}%"></div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-green-500 font-bold text-xs">Aman</span>
                                    @endif
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <div class="flex justify-center gap-2">
                                        <button onclick="bukaModalKurangPoin({{ $murid->id }}, '{{ addslashes($murid->name) }}')" 
                                                class="p-2 bg-emerald-100 hover:bg-emerald-500 text-emerald-600 hover:text-white rounded-lg transition-all shadow-sm active:scale-95" title="Kurangi Poin/Apresiasi">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"/></svg>
                                        </button>
                                        
                                        <button onclick="bukaModalPoin({{ $murid->id }}, '{{ addslashes($murid->name) }}')" 
                                                class="p-2 bg-rose-100 hover:bg-rose-600 text-rose-600 hover:text-white rounded-lg transition-all shadow-sm active:scale-95" title="Tambah Poin Pelanggaran">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                                        </button>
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

    <div id="modalPoin" class="fixed inset-0 z-[99] hidden flex items-center justify-center bg-gray-900/50 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-[2rem] shadow-2xl p-8 max-w-sm w-full mx-4 transform scale-95 transition-transform duration-200" id="modalPoinContent">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-black text-gray-800 flex items-center">
                    <span class="bg-red-100 p-2 rounded-lg mr-3 text-red-600">🚨</span> Pelanggaran
                </h3>
                <button onclick="tutupModal('modalPoin', 'modalPoinContent')" class="text-gray-400 hover:text-red-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="formTambahPoin" method="POST" action="">
                @csrf
                <p class="text-sm text-gray-500 font-medium mb-4 text-center">Menambahkan poin untuk:<br> <span id="namaSiswaPoin" class="font-black text-[#0f4c81] text-lg"></span></p>
                <div class="mb-8 mt-2">
                    <input type="number" name="tambahan_poin" min="1" required placeholder="+10" 
                           class="w-full border-2 border-gray-200 rounded-2xl shadow-sm focus:ring-red-500 focus:border-red-500 p-4 font-black text-gray-700 text-center text-3xl">
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="tutupModal('modalPoin', 'modalPoinContent')" class="flex-1 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="flex-1 py-3.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl shadow-lg transition-transform active:scale-95">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalKurangPoin" class="fixed inset-0 z-[99] hidden flex items-center justify-center bg-gray-900/50 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-[2rem] shadow-2xl p-8 max-w-sm w-full mx-4 transform scale-95 transition-transform duration-200" id="modalKurangPoinContent">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-black text-gray-800 flex items-center">
                    <span class="bg-emerald-100 p-2 rounded-lg mr-3 text-emerald-600">✨</span> Kurangi Poin
                </h3>
                <button onclick="tutupModal('modalKurangPoin', 'modalKurangPoinContent')" class="text-gray-400 hover:text-red-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form id="formKurangPoin" method="POST" action="">
                @csrf
                <p class="text-sm text-gray-500 font-medium mb-4 text-center">Mengurangi poin untuk:<br> <span id="namaSiswaKurang" class="font-black text-emerald-600 text-lg"></span></p>
                <div class="mb-8 mt-2">
                    <input type="number" name="pengurangan_poin" min="1" required placeholder="-10" 
                           class="w-full border-2 border-emerald-200 rounded-2xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 p-4 font-black text-emerald-700 text-center text-3xl">
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="tutupModal('modalKurangPoin', 'modalKurangPoinContent')" class="flex-1 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="flex-1 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-black rounded-xl shadow-lg transition-transform active:scale-95">Terapkan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalSiswa" class="fixed inset-0 z-[99] hidden flex items-center justify-center bg-gray-900/50 backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-[2rem] shadow-2xl p-8 max-w-md w-full mx-4 transform scale-95 transition-transform duration-200" id="modalSiswaContent">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-black text-gray-800 flex items-center">
                    <span class="bg-indigo-100 p-2 rounded-lg mr-3 text-indigo-600">👤</span> Tambah Siswa Baru
                </h3>
                <button onclick="tutupModal('modalSiswa', 'modalSiswaContent')" class="text-gray-400 hover:text-red-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('guru.murid.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full border-2 border-gray-200 rounded-xl p-3 font-bold text-gray-700 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Email Siswa (Untuk Login)</label>
                    <input type="email" name="email" required class="w-full border-2 border-gray-200 rounded-xl p-3 font-bold text-gray-700 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-1">Password Baru (Minimal 8 Huruf)</label>
                    <input type="password" name="password" required class="w-full border-2 border-gray-200 rounded-xl p-3 font-bold text-gray-700 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="tutupModal('modalSiswa', 'modalSiswaContent')" class="flex-1 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="flex-1 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-black rounded-xl shadow-lg transition-transform active:scale-95">Buat Akun Siswa</button>
                </div>
            </form>
        </div>
    </div>

    <footer class="bg-gray-50 border-t border-gray-200 py-6 text-center mt-auto">
        <p class="text-sm text-gray-500 font-medium">&copy; 2026 SMK Antartika 1 Sidoarjo.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Buka Modal Tambah Poin
        function bukaModalPoin(id, nama) {
            document.getElementById('namaSiswaPoin').innerText = nama;
            document.getElementById('formTambahPoin').action = "/update-poin-murid/" + id;
            bukaModal('modalPoin', 'modalPoinContent');
        }

        // Buka Modal Kurangi Poin
        function bukaModalKurangPoin(id, nama) {
            document.getElementById('namaSiswaKurang').innerText = nama;
            document.getElementById('formKurangPoin').action = "/kurangi-poin-murid/" + id;
            bukaModal('modalKurangPoin', 'modalKurangPoinContent');
        }

        // Buka Modal Siswa Baru
        function bukaModalSiswa() {
            bukaModal('modalSiswa', 'modalSiswaContent');
        }

        // Fungsi Universal Buka Modal
        function bukaModal(modalId, contentId) {
            const modal = document.getElementById(modalId);
            const content = document.getElementById(contentId);
            modal.classList.remove('hidden');
            setTimeout(() => {
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
        }

        // Fungsi Universal Tutup Modal
        function tutupModal(modalId, contentId) {
            const modal = document.getElementById(modalId);
            const content = document.getElementById(contentId);
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            setTimeout(() => { modal.classList.add('hidden'); }, 200);
        }

        // Notifikasi Sukses SweetAlert2
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000,
                background: '#ffffff',
                iconColor: '#0f4c81',
                customClass: { title: 'font-black text-[#0f4c81]', popup: 'rounded-[2rem]' }
            });
        @endif
        
        // Notifikasi Error Form Validation (Jika email kembar / password < 8)
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ $errors->first() }}",
                showConfirmButton: true,
                confirmButtonColor: '#0f4c81',
                background: '#ffffff',
                customClass: { title: 'font-black text-red-600', popup: 'rounded-[2rem]' }
            });
        @endif
    </script>
</x-app-layout>
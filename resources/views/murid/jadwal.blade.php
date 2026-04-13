<x-app-layout>
    <style>
        nav, header { display: none !important; }
        body { background-color: #f3f4f6; }
    </style>

    <div class="max-w-7xl mx-auto bg-white min-h-screen shadow-2xl relative flex flex-col overflow-hidden">
        
        <div class="flex items-center justify-between px-10 py-6 bg-[#0f4c81] shadow-lg sticky top-0 z-50">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/30">
                    <span class="text-2xl">📅</span>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-white leading-none tracking-wide">Pengajuan Jadwal</h1>
                    <p class="text-xs text-blue-200 font-semibold uppercase tracking-widest mt-1">SMK Antartika 1 Sidoarjo</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="group flex items-center px-5 py-2.5 bg-white/10 hover:bg-white/20 border border-white/30 rounded-full text-xs font-bold text-white transition-all backdrop-blur-sm">
                <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        <div class="flex-grow p-6 md:p-10 bg-gray-50 overflow-y-auto">
            <div class="max-w-5xl mx-auto space-y-8">
                
                <div class="bg-blue-50 border-l-8 border-[#0f4c81] rounded-[2rem] p-6 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="text-3xl">ℹ️</div>
                        <div>
                            <h4 class="text-sm font-black text-[#0f4c81] uppercase tracking-tighter">Jam Operasional Konseling:</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-1 mt-1">
                                <p class="text-xs text-blue-800 font-bold">• Senin - Kamis: <span class="text-[#0f4c81]">07:00 - 15:00 WIB</span></p>
                                <p class="text-xs text-blue-800 font-bold">• Jumat: <span class="text-[#0f4c81]">07:00 - 11:30 WIB</span></p>
                                <p class="text-xs text-rose-600 font-black italic md:col-span-2 mt-1 uppercase tracking-widest text-[9px]">Sabtu & Minggu: Libur</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] shadow-xl p-8 border border-gray-100">
                    <h2 class="text-xl font-black text-gray-800 mb-6 flex items-center">
                        <span class="bg-blue-100 p-2 rounded-lg mr-3">✍️</span> Isi Data Pengajuan
                    </h2>

                    <form action="{{ route('murid.konseling.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            
                            <div class="md:col-span-1">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Ajukan Kepada:</label>
                                <select name="tujuan" required class="w-full border-gray-200 rounded-2xl shadow-sm focus:ring-[#0f4c81] focus:border-[#0f4c81] p-4 font-bold text-gray-700">
                                    <option value="" disabled selected>Pilih Konselor...</option>
                                    <option value="Bu Prapti (Guru BK)" {{ old('tujuan') == 'Bu Prapti (Guru BK)' ? 'selected' : '' }}>Bu Prapti (Guru BK)</option>
                                    <option value="Pak Luthfi (Wali Kelas)" {{ old('tujuan') == 'Pak Luthfi (Wali Kelas)' ? 'selected' : '' }}>Pak Luthfi (Wali Kelas)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Rencana Tanggal:</label>
                                <input type="date" name="tanggal_pengajuan" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}" required 
                                    class="w-full rounded-2xl shadow-sm p-4 font-bold text-gray-700 focus:ring-[#0f4c81] @error('tanggal_pengajuan') border-red-500 @else border-gray-200 @enderror">
                                @error('tanggal_pengajuan')
                                    <p class="text-[10px] text-red-500 font-black mt-2 uppercase tracking-tighter">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Jam:</label>
                                <input type="time" name="jam_konseling" value="{{ old('jam_konseling') }}" required 
                                    class="w-full rounded-2xl shadow-sm p-4 font-bold text-gray-700 focus:ring-[#0f4c81] @error('jam_konseling') border-red-500 @else border-gray-200 @enderror">
                                @error('jam_konseling')
                                    <p class="text-[10px] text-red-500 font-black mt-2 uppercase tracking-tighter">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-3">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Topik Masalah:</label>
                                <input type="text" name="topik_masalah" value="{{ old('topik_masalah') }}" placeholder="Contoh: Masalah Belajar / Konsultasi Jurusan" required 
                                    class="w-full border-gray-200 rounded-2xl shadow-sm focus:ring-[#0f4c81] p-4 font-bold text-gray-700">
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-[#0f4c81] text-white py-4 rounded-2xl font-black shadow-lg hover:bg-blue-900 transition-all transform active:scale-95">
                            Kirim Pengajuan Sekarang
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-[2rem] shadow-xl p-8 border border-gray-100">
                    <h3 class="text-xl font-black text-gray-800 mb-6 flex items-center">
                        <span class="bg-blue-100 p-2 rounded-lg mr-3">📋</span> Riwayat Pengajuan Saya
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-gray-400 text-[10px] uppercase tracking-widest border-b border-gray-100">
                                    <th class="pb-4">Tujuan</th>
                                    <th class="pb-4">Topik</th>
                                    <th class="pb-4">Tanggal</th>
                                    <th class="pb-4">Jam</th>
                                    <th class="pb-4 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($riwayat as $item)
                                <tr class="text-sm hover:bg-blue-50/30 transition-all">
                                    <td class="py-4 font-black text-blue-600">{{ $item->tujuan }}</td>
                                    <td class="py-4 font-bold text-gray-700">{{ $item->topik_masalah }}</td>
                                    <td class="py-4 text-gray-500 font-medium">
                                        {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                                    </td>
                                    <td class="py-4 text-gray-800 font-black">
                                        {{ $item->jam_konseling ? \Carbon\Carbon::parse($item->jam_konseling)->format('H:i') : '--:--' }}
                                    </td>
                                    <td class="py-4 text-center">
                                        @if($item->status == 'menunggu')
                                            <span class="bg-yellow-100 text-yellow-600 px-3 py-1.5 rounded-full text-[10px] font-black uppercase border border-yellow-200">Menunggu</span>
                                        @elseif($item->status == 'disetujui')
                                            <span class="bg-green-100 text-green-600 px-3 py-1.5 rounded-full text-[10px] font-black uppercase border border-green-200">Disetujui</span>
                                        @elseif($item->status == 'ditolak')
                                            <span class="bg-red-100 text-red-600 px-3 py-1.5 rounded-full text-[10px] font-black uppercase border border-red-200">Ditolak</span>
                                        @elseif($item->status == 'selesai')
                                            <span class="bg-indigo-100 text-indigo-600 px-3 py-1.5 rounded-full text-[10px] font-black uppercase border border-indigo-200">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-gray-400 italic font-bold">Kamu belum pernah membuat pengajuan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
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
    </script>
</x-app-layout>
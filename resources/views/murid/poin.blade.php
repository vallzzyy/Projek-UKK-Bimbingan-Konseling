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
                    <p class="text-sm text-blue-200 font-semibold uppercase tracking-widest">Sidoarjo</p>
                </div>
            </div>
            
            <a href="{{ route('dashboard') }}" class="group flex items-center px-6 py-3 bg-white/10 hover:bg-white/20 border border-white/30 rounded-full text-sm font-bold text-white transition-all shadow-lg backdrop-blur-sm">
                <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        <div class="flex-grow p-10 pb-4">
            <div class="max-w-5xl mx-auto relative flex flex-col h-full">
                <div class="flex justify-between items-end mb-8">
                    <div>
                        <h2 class="text-3xl font-black text-gray-800 uppercase tracking-tighter">Rekap Poin Kedisiplinan</h2>
                        <p class="text-gray-500 font-medium">Data Poin Siswa Kelas XII-RPL</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-bold text-gray-400 uppercase">Limit Poin</span>
                        <p class="text-2xl font-black text-red-600">100</p>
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
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                                                Dikeluarkan
                                            </span>
                                        @elseif($murid->point >= 50)
                                            <div class="flex flex-col items-center justify-center">
                                                <span class="text-orange-600 font-black text-[10px] uppercase tracking-tighter flex items-center animate-pulse">
                                                    ⚠️ Peringatan: Poin Tinggi!
                                                </span>
                                                <div class="w-32 h-1.5 bg-gray-100 rounded-full mt-1 overflow-hidden shadow-inner">
                                                    <div class="h-full bg-orange-500 rounded-full" style="width: {{ $murid->point }}%"></div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-green-500 font-bold text-xs">Aman</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <footer class="bg-gray-50 border-t border-gray-200 py-6 text-center mt-auto">
            <p class="text-sm text-gray-500 font-medium">&copy; 2026 SMK Antartika 1 Sidoarjo.</p>
        </footer>
    </div>
</x-app-layout>
<x-app-layout>
    <style> nav, header { display: none !important; } body { background-color: #f3f4f6; } </style>
    <div class="max-w-7xl mx-auto bg-white min-h-screen shadow-2xl relative flex flex-col">
        
        <div class="flex items-center justify-between px-10 pt-8 pb-6 bg-[#0f4c81] shadow-lg">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center shadow-md border border-white/30">
                    <span class="text-3xl">📜</span>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-white leading-tight tracking-wide">SMK Antartika 1</h1>
                    <p class="text-sm text-blue-200 font-semibold uppercase tracking-widest">Sidoarjo</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="group flex items-center px-6 py-3 bg-white/10 hover:bg-white/20 border border-white/30 rounded-full text-sm font-bold text-white transition-all shadow-lg backdrop-blur-sm">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg> Kembali
            </a>
        </div>

        <div class="flex-grow pb-16 pt-12 px-10">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16 border-b border-gray-100 pb-10">
                    <h2 class="text-4xl font-extrabold text-gray-900 uppercase tracking-tighter mb-3 relative inline-block">
                        <span class="relative z-10">Pedoman Tata Tertib</span>
                        <div class="absolute bottom-1 left-0 w-full h-3 bg-blue-100/60 rounded-full z-0"></div>
                    </h2>
                    <p class="text-lg text-gray-500 max-w-2xl mx-auto font-medium">Buku Panduan Kedisiplinan Siswa SMK Antartika 1 Sidoarjo Tahun Ajaran 2026/2027.</p>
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
                        <div class="bg-white rounded-3xl p-8 border {{ $t['bg'] }} shadow-xl transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 group">
                            <div class="flex items-center mb-8 border-b {{ $t['border'] }} pb-5">
                                <div class="w-14 h-14 {{ $t['icon'] }} rounded-full flex items-center justify-center shadow-inner group-hover:text-white transition-colors">
                                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div class="ml-5">
                                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Kategori</span>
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
                        <div class="col-span-3 text-center text-gray-400 py-10 font-bold">Belum ada data tata tertib.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
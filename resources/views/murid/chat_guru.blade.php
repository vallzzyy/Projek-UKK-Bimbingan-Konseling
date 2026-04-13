<x-app-layout>
    <style>
        nav, header { display: none !important; }
        body { background-color: #f0f2f5; overflow: hidden; }
        
        /* Custom Scrollbar */
        .chat-container::-webkit-scrollbar { width: 5px; }
        .chat-container::-webkit-scrollbar-track { background: transparent; }
        .chat-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* Animasi masuk pesan */
        @keyframes messageIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .message-anim { animation: messageIn 0.2s ease-out forwards; }
    </style>

    <div class="max-w-4xl mx-auto h-screen flex flex-col shadow-2xl bg-[#e5e7eb] relative overflow-hidden border-x border-gray-200">
        
        <div class="px-6 py-4 bg-[#0f4c81] text-white flex items-center justify-between z-10 shadow-md">
            <div class="flex items-center gap-4">
                <a href="{{ route('konseling.index') }}" class="hover:bg-white/20 p-2 rounded-full transition-all">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div class="relative">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-2xl border border-white/30">
                        {{ $role == 'guru_bk' ? '🧕' : '👨‍🏫' }}
                    </div>
                    <div class="absolute bottom-0 right-0 w-3.5 h-3.5 {{ $isOnline ? 'bg-green-400' : 'bg-gray-400' }} border-2 border-[#0f4c81] rounded-full shadow-sm"></div>
                </div>
                <div>
                    <h2 class="font-black text-base leading-none">{{ $guruName }}</h2>
                    <p class="text-[10px] uppercase tracking-[0.2em] mt-1.5 font-bold {{ $isOnline ? 'text-blue-200' : 'text-gray-400' }}">
                        {{ $isOnline ? 'Online' : 'Offline' }} • {{ $label }}
                    </p>
                </div>
            </div>
            <div class="flex gap-3">
                <div class="bg-white/10 px-3 py-1 rounded-full border border-white/20">
                    <p class="text-[9px] font-black uppercase tracking-widest text-white/80">Privasi Terjaga</p>
                </div>
            </div>
        </div>

        <div id="chatBox" class="flex-grow p-4 md:p-8 overflow-y-auto space-y-6 chat-container bg-[#f0f2f5]" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');">
            @forelse($messages as $msg)
                @php $isMe = ($msg->sender_id == Auth::id()); @endphp
                <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }} group relative message-anim">
                    
                    <div class="relative max-w-[80%] md:max-w-[70%]">
                        
                        @if($isMe)
                        <div class="absolute -left-12 top-2 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col gap-1">
                            <button onclick="editPesan({{ $msg->id }}, '{{ addslashes($msg->message) }}')" class="p-1.5 bg-yellow-100 text-yellow-600 rounded-lg hover:bg-yellow-500 hover:text-white transition-all shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                            </button>
                            <a href="{{ route('chat.delete', $msg->id) }}" onclick="return confirm('Tarik pesan ini?')" class="p-1.5 bg-red-100 text-red-600 rounded-lg hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </a>
                        </div>
                        @endif

                        <div class="px-4 py-2 shadow-sm {{ $isMe ? 'bg-[#0f4c81] text-white rounded-2xl rounded-tr-none' : 'bg-white text-gray-800 rounded-2xl rounded-tl-none border border-gray-100' }}">
                            <p class="text-sm md:text-base leading-relaxed" id="text-pesan-{{ $msg->id }}">
                                {{ $msg->message }}
                            </p>
                            
                            <div class="flex items-center justify-end gap-1.5 mt-1 opacity-60">
                                @if($msg->created_at != $msg->updated_at)
                                    <span class="text-[8px] italic font-bold uppercase tracking-tighter">Diedit</span>
                                @endif
                                <span class="text-[9px] font-medium">
                                    {{ $msg->created_at->format('H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="flex justify-center items-center h-full">
                    <div class="text-center bg-white/50 backdrop-blur-sm px-8 py-6 rounded-[2.5rem] border border-white/50 shadow-sm">
                        <div class="text-4xl mb-3">👋</div>
                        <p class="text-gray-500 text-sm font-bold">Halo, {{ Auth::user()->name }}!</p>
                        <p class="text-gray-400 text-xs mt-1">Belum ada pesan. Ayo mulai curhat.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="p-4 bg-white border-t border-gray-200">
            <form id="chatForm" class="max-w-4xl mx-auto flex items-center gap-3">
                @csrf
                <input type="hidden" id="role" value="{{ $role }}">
                <div class="flex-grow relative">
                    <input type="text" id="userInput" placeholder="Tulis pesan ke {{ $guruName }}..." 
                        class="w-full border-gray-100 bg-gray-50 rounded-full px-6 py-4 pr-12 text-sm font-medium focus:ring-2 focus:ring-[#0f4c81] focus:border-transparent transition-all shadow-inner" autocomplete="off">
                </div>
                <button type="submit" class="bg-[#0f4c81] text-white p-4 rounded-full shadow-lg hover:bg-blue-900 transition-all transform active:scale-90 flex items-center justify-center">
                    <svg class="w-5 h-5 transform rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const chatBox = document.getElementById('chatBox');
        chatBox.scrollTop = chatBox.scrollHeight;

        // Fungsi Edit Pesan
        function editPesan(id, pesanLama) {
            Swal.fire({
                title: 'Edit Curhatan',
                input: 'textarea',
                inputValue: pesanLama,
                inputAttributes: { 'class': 'rounded-xl text-sm font-medium' },
                showCancelButton: true,
                confirmButtonText: 'Simpan',
                confirmButtonColor: '#0f4c81',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-[2rem]', title: 'font-black text-gray-800' }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    $.ajax({
                        url: "/chat/edit/" + id,
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            pesan_baru: result.value
                        },
                        success: function(response) {
                            if(response.status == 'success') {
                                location.reload(); // Reload untuk memunculkan tanda (diedit)
                            }
                        }
                    });
                }
            });
        }

        // Fungsi Kirim Pesan
        document.getElementById('chatForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const input = document.getElementById('userInput');
            const pesan = input.value.trim();
            const role = document.getElementById('role').value;
            
            if(!pesan) return;

            const skrg = new Date();
            const jam = skrg.getHours().toString().padStart(2, '0') + ':' + skrg.getMinutes().toString().padStart(2, '0');

            const html = `
                <div class="flex justify-end message-anim">
                    <div class="relative max-w-[80%] md:max-w-[70%] px-4 py-2 shadow-sm bg-[#0f4c81] text-white rounded-2xl rounded-tr-none">
                        <p class="text-sm md:text-base leading-relaxed">${pesan}</p>
                        <div class="flex justify-end mt-1 opacity-60">
                            <span class="text-[9px] font-medium">${jam}</span>
                        </div>
                    </div>
                </div>`;
            
            chatBox.insertAdjacentHTML('beforeend', html);
            input.value = '';
            chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: 'smooth' });

            try {
                await fetch("{{ route('murid.konseling.send') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ pesan: pesan, role: role })
                });
            } catch (err) {
                console.error("Gagal mengirim pesan");
            }
        });
    </script>
</x-app-layout>
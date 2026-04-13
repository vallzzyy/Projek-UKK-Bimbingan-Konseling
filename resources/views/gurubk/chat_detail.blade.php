<x-app-layout>
    <style>
        nav, header { display: none !important; }
        body { background-color: #f3f4f6; }
        /* Custom scrollbar untuk chat box */
        #chatBox::-webkit-scrollbar { width: 4px; }
        #chatBox::-webkit-scrollbar-track { background: transparent; }
        #chatBox::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

        /* Animasi pesan masuk */
        @keyframes messageIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .message-anim { animation: messageIn 0.2s ease-out forwards; }
    </style>

    <div class="max-w-7xl mx-auto bg-white min-h-screen shadow-2xl flex overflow-hidden border-x border-gray-200">
        
        <div class="flex-grow flex flex-col bg-white">
            <div class="p-5 bg-white border-b border-gray-100 flex items-center justify-between sticky top-0 z-10 shadow-sm">
                <div class="flex items-center">
                    <a href="{{ route('guru.chat.index') }}" class="mr-4 text-gray-400 hover:text-[#0f4c81] transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    
                    <div class="relative mr-3">
                        <div class="w-10 h-10 bg-[#0f4c81] rounded-xl flex items-center justify-center text-white font-black text-xs shadow-md uppercase">
                            {{ substr($murid->name, 0, 2) }}
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-3.5 h-3.5 border-2 border-white rounded-full {{ $isOnline ? 'bg-emerald-500' : 'bg-gray-400' }}"></div>
                    </div>

                    <div>
                        <h3 class="font-black text-gray-800 leading-none text-sm">{{ $murid->name }}</h3>
                        <div class="flex items-center mt-1">
                            <span class="text-[10px] font-bold uppercase tracking-widest {{ $isOnline ? 'text-emerald-500' : 'text-gray-400' }}">
                                {{ $isOnline ? 'Online' : 'Offline' }}
                            </span>
                            <span class="mx-1 text-gray-300">•</span>
                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Siswa SMK Antartika 1</span>
                        </div>
                    </div>
                </div>

                <div class="flex space-x-2">
                    <span class="px-3 py-1 bg-blue-50 text-[9px] font-black uppercase text-[#0f4c81] rounded-full tracking-tighter border border-blue-100">
                        Sesi Bimbingan
                    </span>
                </div>
            </div>

            <div class="flex-grow p-6 overflow-y-auto space-y-6 bg-gray-50/50" id="chatBox">
                @foreach($messages as $msg)
                    @php $isMe = ($msg->sender_id === Auth::id()); @endphp
                    <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }} group relative message-anim">
                        
                        <div class="relative max-w-[75%] md:max-w-[60%]">
                            
                            @if($isMe)
                            <div class="absolute -left-12 top-2 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col gap-1">
                                <button onclick="editPesan({{ $msg->id }}, '{{ addslashes($msg->message) }}')" class="p-1.5 bg-yellow-100 text-yellow-600 rounded-lg hover:bg-yellow-500 hover:text-white transition-all shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <a href="{{ route('chat.delete', $msg->id) }}" onclick="return confirm('Tarik pesan ini?')" class="p-1.5 bg-red-100 text-red-600 rounded-lg hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </a>
                            </div>
                            @endif

                            <div class="p-4 shadow-sm {{ $isMe ? 'bg-[#0f4c81] text-white rounded-2xl rounded-tr-none' : 'bg-white text-gray-800 rounded-2xl rounded-tl-none border border-gray-100' }}">
                                <p class="text-sm font-medium leading-relaxed" id="text-pesan-{{ $msg->id }}">
                                    {{ $msg->message }}
                                </p>
                                
                                <div class="flex items-center justify-end gap-1.5 mt-1 opacity-60">
                                    @if($msg->created_at != $msg->updated_at)
                                        <span class="text-[8px] italic font-bold uppercase tracking-tighter">Diedit</span>
                                    @endif
                                    <span class="text-[9px] font-medium uppercase">
                                        {{ $msg->created_at->format('H:i') }}
                                    </span>
                                    @if($isMe)
                                        <span class="ml-0.5 text-blue-300">✓</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-6 bg-white border-t border-gray-100">
                <form id="chatForm" class="flex gap-4">
                    @csrf
                    <input type="hidden" name="murid_id" value="{{ $murid->id }}">
                    <input type="text" name="pesan" id="inputPesan" autocomplete="off" 
                           placeholder="Tulis balasan bimbingan untuk {{ $murid->name }}..." 
                           class="flex-grow border-2 border-gray-100 rounded-2xl p-4 text-sm font-bold focus:ring-[#0f4c81] focus:border-[#0f4c81] transition-all outline-none">
                    <button type="submit" class="bg-[#0f4c81] text-white px-8 rounded-2xl font-black text-xs uppercase shadow-lg hover:bg-blue-900 transition-all active:scale-95 flex items-center justify-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 19l9-7-9-7V7l9 7-9 7v-5z"/></svg>
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const chatBox = document.getElementById('chatBox');
        function scrollToBottom() { chatBox.scrollTop = chatBox.scrollHeight; }
        scrollToBottom();

        // FUNGSI EDIT PESAN (SweetAlert2)
        function editPesan(id, pesanLama) {
            Swal.fire({
                title: 'Edit Pesan Bimbingan',
                input: 'textarea',
                inputValue: pesanLama,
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
                                location.reload(); 
                            }
                        }
                    });
                }
            });
        }

        // HANDLE KIRIM PESAN BARU
        $('#chatForm').on('submit', function(e) {
            e.preventDefault();
            let pesan = $('#inputPesan').val();
            if(pesan.trim() == '') return;

            const btn = $(this).find('button');
            btn.prop('disabled', true).addClass('opacity-50');

            $.ajax({
                url: "{{ route('guru.chat.balas') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if(response.status == 'success') {
                        location.reload(); 
                    }
                },
                error: function() {
                    alert('Gagal mengirim pesan.');
                    btn.prop('disabled', false).removeClass('opacity-50');
                }
            });
        });
    </script>
</x-app-layout>
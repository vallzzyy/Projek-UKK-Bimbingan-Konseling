<x-app-layout>
    <style>
        nav, header { display: none !important; }
        body { background-color: #f3f4f6; overflow: hidden; } 

        .chat-container::-webkit-scrollbar { width: 6px; }
        .chat-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.3s ease-out forwards; }

        /* Memastikan container utama tidak meluber keluar layar */
        .main-wrapper {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
    </style>

    <div class="max-w-7xl mx-auto bg-white main-wrapper shadow-2xl relative overflow-hidden">
        
        <div class="flex items-center justify-between px-10 py-5 bg-[#0f4c81] shadow-lg z-50">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/30">
                    <span class="text-2xl animate-bounce">🤖</span>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-white leading-none tracking-wide">AI Konselor</h1>
                    <p class="text-xs text-blue-200 font-semibold uppercase tracking-widest mt-1">SMK Antartika 1 Sidoarjo</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="group flex items-center px-5 py-2.5 bg-white/10 hover:bg-white/20 border border-white/30 rounded-full text-xs font-bold text-white transition-all backdrop-blur-sm">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>

        <div class="flex-grow flex flex-col p-4 md:p-8 overflow-hidden bg-gray-100">
            <div class="max-w-4xl mx-auto w-full flex-grow flex flex-col bg-gray-50 border border-gray-200 rounded-[2rem] shadow-inner overflow-hidden relative">
                
                <div id="chatBox" class="flex-grow p-6 overflow-y-auto space-y-6 chat-container">
                    <div class="flex justify-start">
                        <div class="bg-white text-gray-700 p-5 rounded-3xl rounded-tl-none border border-gray-200 shadow-sm max-w-[85%]">
                            <p class="text-[10px] font-black text-blue-600 mb-2 uppercase tracking-widest">AI Konselor</p>
                            <p class="text-sm leading-relaxed">Halo, <strong>{{ Auth::user()->name }}</strong>! 😊 Ada yang ingin kamu curhatkan hari ini?</p>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-white border-t border-gray-200">
                    <form id="chatForm" method="POST" action="javascript:void(0);" class="flex gap-3">
                        @csrf
                        <input type="text" id="userInput" placeholder="Tulis curhatanmu di sini..." class="flex-grow border-gray-200 rounded-2xl px-6 py-4 font-medium text-gray-700 focus:ring-2 focus:ring-[#0f4c81] shadow-sm" autocomplete="off">
                        <button type="submit" id="sendBtn" class="bg-[#0f4c81] text-white px-6 py-4 rounded-2xl font-black shadow-lg hover:bg-blue-800 transition-all flex items-center gap-2 transform active:scale-95">
                            <span id="btnText">Kirim</span>
                            <svg id="btnIcon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Memastikan DOM sudah siap sebelum menjalankan script
        document.addEventListener('DOMContentLoaded', function() {
            const chatForm = document.getElementById('chatForm');
            const chatBox = document.getElementById('chatBox');
            const userInput = document.getElementById('userInput');
            const sendBtn = document.getElementById('sendBtn');

            function scrollToBottom() {
                chatBox.scrollTo({
                    top: chatBox.scrollHeight,
                    behavior: 'smooth'
                });
            }

            function appendMessage(sender, text, type, id) {
                const isAi = type === 'ai';
                const html = `
                    <div class="flex ${isAi ? 'justify-start' : 'justify-end'} animate-fade-in-up" id="${id}">
                        <div class="${isAi ? 'bg-white text-gray-700 rounded-tl-none border border-gray-200' : 'bg-[#0f4c81] text-white rounded-tr-none'} p-5 rounded-3xl shadow-md max-w-[85%]">
                            <p class="text-[10px] font-black ${isAi ? 'text-blue-600' : 'text-blue-200'} mb-1 uppercase tracking-widest">${sender}</p>
                            <p class="text-sm leading-relaxed text-content">${text}</p>
                        </div>
                    </div>
                `;
                chatBox.insertAdjacentHTML('beforeend', html);
                scrollToBottom();
            }

            chatForm.addEventListener('submit', async (e) => {
                e.preventDefault(); // Mencegah REFRESH
                
                const pesan = userInput.value.trim();
                if (!pesan) return;

                // Tampilkan pesan user
                const userMsgId = 'user-' + Date.now();
                appendMessage('Anda', pesan, 'user', userMsgId);
                userInput.value = '';
                
                // Loading state
                sendBtn.disabled = true;
                document.getElementById('btnText').innerText = '...';
                
                const aiMsgId = 'ai-' + Date.now();
                appendMessage('AI Konselor', 'Sedang mengetik...', 'ai', aiMsgId);

                try {
                    const response = await fetch("{{ route('murid.chat_ai') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type' : 'application/json',
                            'X-CSRF-TOKEN' : '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ pesan: pesan })
                    });

                    const data = await response.json();
                    
                    const aiBubble = document.getElementById(aiMsgId);
                    if (aiBubble) {
                        aiBubble.querySelector('.text-content').innerText = data.jawaban;
                    }
                } catch (error) {
                    const aiBubble = document.getElementById(aiMsgId);
                    if (aiBubble) {
                        aiBubble.querySelector('.text-content').innerText = 'Maaf, ada gangguan koneksi.';
                    }
                } finally {
                    sendBtn.disabled = false;
                    document.getElementById('btnText').innerText = 'Kirim';
                    scrollToBottom();
                }
            });
        });
    </script>
</x-app-layout>
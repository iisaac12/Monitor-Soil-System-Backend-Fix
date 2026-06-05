<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tips Tanaman - Agrosys</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .chat-wrapper {
            display: flex;
            flex-direction: column;
            height: calc(100vh - 120px);
        }

        /* Area pesan */
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 4px 0 16px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            scrollbar-width: thin;
            scrollbar-color: #262626 transparent;
        }
        .chat-messages::-webkit-scrollbar { width: 4px; }
        .chat-messages::-webkit-scrollbar-track { background: transparent; }
        .chat-messages::-webkit-scrollbar-thumb { background: #262626; }

        /* Baris pesan */
        .msg-row {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }
        .msg-row.user { flex-direction: row-reverse; }

        /* Avatar */
        .msg-avatar {
            width: 28px;
            height: 28px;
            background: #171717;
            border: 1px solid #262626;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
            color: #525252;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .msg-row.bot .msg-avatar { color: #4dff88; border-color: #2d5a2d; background: #1a2e1a; }

        /* Bubble */
        .msg-bubble {
            max-width: 68%;
            padding: 12px 16px;
            font-size: 13px;
            line-height: 1.7;
            border: 1px solid #262626;
        }
        .msg-row.bot .msg-bubble {
            background: #0A0A0A;
            color: #D4D4D4;
            border-color: #1f1f1f;
        }
        .msg-row.user .msg-bubble {
            background: #0f1f0f;
            color: #FAFAFA;
            border-color: #2d5a2d;
        }

        /* Typing indicator */
        .typing-dots {
            display: flex;
            gap: 4px;
            align-items: center;
            padding: 14px 16px;
        }
        .typing-dots span {
            width: 6px; height: 6px;
            background: #4dff88;
            display: inline-block;
            animation: blink 1.2s infinite;
        }
        .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
        .typing-dots span:nth-child(3) { animation-delay: 0.4s; }
        @keyframes blink {
            0%, 80%, 100% { opacity: 0.2; transform: scale(0.8); }
            40% { opacity: 1; transform: scale(1); }
        }

        /* Input area */
        .chat-input-area {
            border-top: 1px solid #171717;
            padding-top: 16px;
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }
        .chat-input {
            flex: 1;
            background: #0A0A0A;
            border: 1px solid #262626;
            color: #FAFAFA;
            padding: 12px 16px;
            font-size: 13px;
            resize: none;
            outline: none;
            min-height: 44px;
            max-height: 120px;
            line-height: 1.5;
            font-family: inherit;
        }
        .chat-input:focus { border-color: #404040; }
        .chat-input::placeholder { color: #525252; }
        .btn-send {
            background: #FAFAFA;
            color: #000;
            border: none;
            padding: 12px 20px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.5px;
            white-space: nowrap;
            align-self: flex-end;
            transition: background 0.15s;
        }
        .btn-send:hover { background: #D4D4D4; }
        .btn-send:disabled { background: #262626; color: #525252; cursor: not-allowed; }

        /* Hint topik */
        .topic-hints {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }
        .topic-chip {
            background: #0A0A0A;
            border: 1px solid #262626;
            color: #A3A3A3;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: border-color 0.15s, color 0.15s;
        }
        .topic-chip:hover { border-color: #4dff88; color: #4dff88; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:32px; height:32px; object-fit:contain; filter:invert(1);">
            AGROSYS <span class="brand-dot"></span>
        </div>
        <div class="menu-list">
            <a href="/dashboard" class="menu-item"><span>🔲</span> Dashboard</a>
            <a href="/log-tanaman" class="menu-item"><span>📋</span> Log Tanaman</a>
            <a href="/daily-notes" class="menu-item"><span>🍃</span> Diary Perkembangan</a>
            <a href="/tips-tanaman" class="menu-item active"><span>💡</span> Tips Tanaman</a>
            <a href="/pengaturan" class="menu-item"><span>⚙️</span> Pengaturan</a>
        </div>
        <div class="sidebar-footer">AGROSYS</div>
    </div>

    <div class="main-content" style="display:flex; flex-direction:column; height:100vh; overflow:hidden;">
        <div class="header-room" style="flex-shrink:0;">
            <div>
                <div class="control-room-tag">Asisten AI</div>
                <h1 class="welcome-text">Tips Tanaman</h1>
            </div>
            <button onclick="clearChat()" class="btn-secondary" style="font-size:11px; padding:6px 14px;">Bersihkan Chat</button>
        </div>

        <div class="chat-wrapper">
            <!-- Topik Cepat -->
            <div class="topic-hints" id="topic-hints">
                <span class="topic-chip" onclick="quickSend(this)">Cara menyiram yang benar</span>
                <span class="topic-chip" onclick="quickSend(this)">Tanaman daun menguning</span>
                <span class="topic-chip" onclick="quickSend(this)">Pupuk terbaik untuk tomat</span>
                <span class="topic-chip" onclick="quickSend(this)">Hama kutu putih</span>
                <span class="topic-chip" onclick="quickSend(this)">Tanaman cocok di dalam ruangan</span>
            </div>

            <!-- Area Pesan -->
            <div class="chat-messages" id="chat-messages">
                <!-- Pesan selamat datang dari bot -->
                <div class="msg-row bot">
                    <div class="msg-avatar">AI</div>
                    <div class="msg-bubble">
                        Halo! Saya <strong>Agro</strong>, asisten tanaman Agrosys. 🌱<br>
                        Tanyakan apa saja seputar merawat tanaman, mengatasi hama, pemupukan, atau tips berkebun — saya siap membantu.
                    </div>
                </div>
            </div>

            <!-- Input -->
            <div class="chat-input-area">
                <textarea
                    id="chat-input"
                    class="chat-input"
                    placeholder="Tanya tips tanaman..."
                    rows="1"
                    onkeydown="handleKey(event)"
                    oninput="autoResize(this)"
                ></textarea>
                <button id="btn-send" class="btn-send" onclick="sendMessage()">Kirim</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        const HISTORY_KEY = 'agrosys_chat_history';

        // Muat riwayat dari localStorage, atau mulai kosong
        const chatHistory = JSON.parse(localStorage.getItem(HISTORY_KEY) || '[]');

        function saveHistory() {
            localStorage.setItem(HISTORY_KEY, JSON.stringify(chatHistory));
        }

        function getToken() { return localStorage.getItem('token'); }

        function quickSend(el) {
            document.getElementById('chat-input').value = el.textContent;
            document.getElementById('topic-hints').style.display = 'none';
            sendMessage();
        }

        function handleKey(e) {
            // Enter kirim, Shift+Enter baris baru
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        }

        function autoResize(el) {
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 120) + 'px';
        }

        function appendMessage(role, text) {
            const area = document.getElementById('chat-messages');
            const row = document.createElement('div');
            row.className = `msg-row ${role === 'user' ? 'user' : 'bot'}`;

            const avatar = document.createElement('div');
            avatar.className = 'msg-avatar';
            avatar.textContent = role === 'user' ? 'VZ' : 'AI';

            const bubble = document.createElement('div');
            bubble.className = 'msg-bubble';
            // Render newline sebagai <br>
            bubble.innerHTML = text.replace(/\n/g, '<br>');

            row.appendChild(avatar);
            row.appendChild(bubble);
            area.appendChild(row);
            area.scrollTop = area.scrollHeight;
            return row;
        }

        function showTyping() {
            const area = document.getElementById('chat-messages');
            const row = document.createElement('div');
            row.className = 'msg-row bot';
            row.id = 'typing-indicator';

            const avatar = document.createElement('div');
            avatar.className = 'msg-avatar';
            avatar.textContent = 'AI';

            const bubble = document.createElement('div');
            bubble.className = 'msg-bubble';
            bubble.innerHTML = '<div class="typing-dots"><span></span><span></span><span></span></div>';

            row.appendChild(avatar);
            row.appendChild(bubble);
            area.appendChild(row);
            area.scrollTop = area.scrollHeight;
        }

        function hideTyping() {
            const el = document.getElementById('typing-indicator');
            if (el) el.remove();
        }

        async function sendMessage() {
            const input = document.getElementById('chat-input');
            const text = input.value.trim();
            if (!text) return;

            // Sembunyikan topik cepat setelah pesan pertama
            document.getElementById('topic-hints').style.display = 'none';

            // Tampilkan pesan user
            appendMessage('user', text);
            chatHistory.push({ role: 'user', text });
            saveHistory();

            // Reset input
            input.value = '';
            input.style.height = 'auto';

            // Disable tombol kirim
            const btn = document.getElementById('btn-send');
            btn.disabled = true;
            showTyping();

            try {
                const level = localStorage.getItem('agrosys_ai_level') || 'sedang';
                const res = await axios.post('/api/v1/ai/chat',
                    { messages: chatHistory, level },
                    { headers: { Authorization: `Bearer ${getToken()}` } }
                );

                const reply = res.data.reply;
                hideTyping();
                appendMessage('model', reply);
                chatHistory.push({ role: 'model', text: reply });
                saveHistory();

            } catch (err) {
                hideTyping();
                appendMessage('model', 'Maaf, terjadi kesalahan saat menghubungi AI. Coba lagi beberapa saat.');
            }

            btn.disabled = false;
            input.focus();
        }

        function clearChat() {
            chatHistory.length = 0;
            localStorage.removeItem(HISTORY_KEY);
            const area = document.getElementById('chat-messages');
            area.innerHTML = `
                <div class="msg-row bot">
                    <div class="msg-avatar">AI</div>
                    <div class="msg-bubble">
                        Halo! Saya <strong>Agro</strong>, asisten tanaman Agrosys. 🌱<br>
                        Tanyakan apa saja seputar merawat tanaman, mengatasi hama, pemupukan, atau tips berkebun — saya siap membantu.
                    </div>
                </div>`;
            document.getElementById('topic-hints').style.display = 'flex';
        }

        // Restore riwayat chat saat halaman dibuka
        document.addEventListener('DOMContentLoaded', () => {
            if (chatHistory.length > 0) {
                // Ada riwayat — sembunyikan topik cepat dan render ulang pesan
                document.getElementById('topic-hints').style.display = 'none';
                chatHistory.forEach(msg => appendMessage(msg.role, msg.text));
            }
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Portfolio Assistant</title>
    <style>
        * { box-sizing: border-box; }
        :root {
            --bg-1: #020817;
            --bg-2: #0f172a;
            --panel: rgba(15, 23, 42, 0.82);
            --panel-strong: rgba(30, 41, 59, 0.9);
            --line: rgba(148, 163, 184, 0.2);
            --ai: rgba(15, 23, 42, 0.95);
            --user: linear-gradient(135deg, #4f46e5, #7c3aed);
            --text: #e2e8f0;
            --muted: #a5b4cf;
            --accent: #22d3ee;
            --glow: rgba(34, 211, 238, 0.35);
        }

        html, body {
            margin: 0;
            height: 100%;
            font-family: "Segoe UI", Tahoma, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(34, 211, 238, 0.18), transparent 28%),
                radial-gradient(circle at bottom right, rgba(168, 85, 247, 0.2), transparent 35%),
                linear-gradient(135deg, var(--bg-1), var(--bg-2));
            color: var(--text);
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--line);
            padding: 16px 22px;
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(34, 211, 238, 0.2), rgba(168, 85, 247, 0.2));
            border: 1px solid rgba(34, 211, 238, 0.35);
            box-shadow: 0 0 20px rgba(34, 211, 238, 0.15);
            margin-right: 12px;
            font-size: 22px;
        }

        .brand-meta h1 {
            margin: 0;
            font-size: 1.05rem;
            letter-spacing: 0.02em;
        }

        .brand-meta p {
            margin: 4px 0 0;
            font-size: 0.72rem;
            color: var(--muted);
        }

        .status-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: #34d399;
            border-radius: 50%;
            margin-right: 6px;
            box-shadow: 0 0 10px rgba(52, 211, 153, 0.85);
            vertical-align: middle;
        }

        .chat-box {
            flex: 1;
            width: min(900px, 100%);
            max-width: 900px;
            margin: 0 auto;
            padding: 28px 18px 32px;
            overflow-y: auto;
        }

        .msg-ai, .msg-user {
            padding: 14px 16px;
            margin-bottom: 18px;
            border-radius: 18px;
            line-height: 1.6;
            white-space: pre-wrap;
            word-break: break-word;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
            opacity: 0;
            transform: translateY(18px) scale(0.98);
            animation: bubbleIn 0.28s ease forwards;
        }

        @keyframes bubbleIn {
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .msg-ai {
            max-width: 78%;
            background: rgba(15, 23, 42, 0.82);
            border: 1px solid var(--line);
            border-top-left-radius: 6px;
            color: var(--text);
        }

        .msg-user {
            max-width: 62%;
            margin-left: auto;
            background: var(--user);
            border-top-right-radius: 6px;
            color: #f8fafc;
            font-weight: 500;
        }

        .loading {
            display: inline-block;
            max-width: 78%;
            background: rgba(15, 23, 42, 0.82);
            border: 1px solid var(--line);
            border-top-left-radius: 6px;
            border-radius: 18px;
            padding: 14px 16px;
            color: var(--muted);
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
        }

        .loading::after {
            content: '...';
            animation: dots 1.2s steps(3, end) infinite;
        }

        @keyframes dots {
            0% { content: '.'; }
            33% { content: '..'; }
            66% { content: '...'; }
            100% { content: '...'; }
        }

        footer {
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(12px);
            border-top: 1px solid var(--line);
            padding: 16px 18px 20px;
            position: sticky;
            bottom: 0;
        }

        .form-box {
            width: min(900px, 100%);
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .clear-btn {
            background: rgba(148, 163, 184, 0.08);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 12px;
            color: var(--text);
            padding: 12px 14px;
            height: 48px;
            font-weight: 600;
            box-shadow: none;
        }

        .clear-btn:hover {
            background: rgba(148, 163, 184, 0.12);
            box-shadow: none;
        }

        input {
            flex: 1;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 14px;
            padding: 14px 16px;
            color: var(--text);
            outline: none;
            transition: all 0.2s ease;
        }

        input::placeholder {
            color: #94a3b8;
        }

        input:focus {
            border-color: rgba(34, 211, 238, 0.8);
            box-shadow: 0 0 0 4px rgba(34, 211, 238, 0.12);
        }

        button {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 14px;
            padding: 14px 22px;
            color: white;
            font-weight: 700;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.2s ease;
            box-shadow: 0 8px 24px rgba(79, 70, 229, 0.38);
        }

        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.48);
        }

        button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        @media (max-width: 640px) {
            .msg-ai, .msg-user {
                max-width: 90%;
            }

            .form-box {
                gap: 10px;
            }

            button {
                padding: 12px 16px;
            }
        }
    </style>
</head>
<body>

    <header>
        <div style="font-size: 24px; margin-right: 10px;">🤖</div>
        <div>
            <h1 style="margin: 0; font-size: 18px;">AI Portfolio Assistant</h1>
            <p style="margin: 0; font-size: 12px; color: #34d399;">● Online | Powered by Dragon</p>
        </div>
    </header>

    <main class="chat-box" id="chat-box">
        <div class="msg-ai">
            Halo! Saya asisten AI portofolio Anda. Ada yang bisa saya bantu terkait informasi keahlian atau proyek yang sedang dibangun? 🚀
        </div>
    </main>

    <footer>
        <div class="form-box">
            <input type="text" id="user-input" placeholder="Tanyakan sesuatu tentang saya..." autocomplete="off">
            <button id="send-btn">Kirim</button>
            <button id="clear-btn" class="clear-btn" type="button" title="Hapus percakapan">Clear</button>
        </div>
    </footer>

    <script>
        const input = document.getElementById('user-input');
        const chatBox = document.getElementById('chat-box');
        const sendBtn = document.getElementById('send-btn');
        const clearBtn = document.getElementById('clear-btn');

        function escapeHtml(value) {
            return value
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function appendMessage(type, text) {
            const div = document.createElement('div');
            div.className = type === 'user' ? 'msg-user' : 'msg-ai';
            div.innerHTML = escapeHtml(text);
            chatBox.appendChild(div);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function setLoading(isLoading) {
            const loading = document.getElementById('loading');
            if (isLoading) {
                if (!loading) {
                    const div = document.createElement('div');
                    div.id = 'loading';
                    div.className = 'loading';
                    div.textContent = 'Mengetik';
                    chatBox.appendChild(div);
                }
            } else if (loading) {
                loading.remove();
            }
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        async function sendMessage() {
            const userMsg = input.value.trim();
            if (!userMsg) return;

            appendMessage('user', userMsg);
            input.value = '';
            setLoading(true);
            sendBtn.disabled = true;

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch('/api/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ message: userMsg })
                });

                const data = await response.json();
                setLoading(false);

                const aiReply = data && data.reply ? data.reply : 'Error: Data balasan kosong dari server Laravel.';
                appendMessage('ai', aiReply);
            } catch (error) {
                setLoading(false);
                appendMessage('ai', 'Maaf, terjadi kendala jaringan atau server offline.');
            } finally {
                sendBtn.disabled = false;
                input.focus();
            }
        }

        function resetChat() {
            chatBox.innerHTML = '';
            const welcome = document.createElement('div');
            welcome.className = 'msg-ai';
            welcome.textContent = 'Percakapan dihapus. Ada yang bisa saya bantu lagi? 🚀';
            chatBox.appendChild(welcome);
            input.focus();
        }

        sendBtn.addEventListener('click', sendMessage);
        clearBtn.addEventListener('click', resetChat);

        input.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                sendMessage();
            }
        });
    </script>
</body>
</html>
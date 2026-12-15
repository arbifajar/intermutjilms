(() => {
    'use strict';
    const config = window.conversationConfig;
    const room = document.getElementById('conversation-room');
    if (!config || !room) return;
    const el = (id) => document.getElementById(id);
    const input = el('text-input');
    const record = el('btn-record');
    const send = el('btn-send');
    const chat = el('chat-box');
    const recognitionClass = window.SpeechRecognition || window.webkitSpeechRecognition;
    let sessionId = null;
    let busy = false;
    let ended = false;
    let mode = 'voice';
    let recognition = null;
    let recording = false;
    let audio = null;
    let lastReply = null;
    let pending = null;
    let playbackVersion = 0;

    function notice(message = '') {
        el('conversation-notice').textContent = message;
        el('conversation-notice').hidden = !message;
    }

    function controls() {
        input.disabled = !sessionId || busy || ended;
        send.disabled = input.disabled || !input.value.trim();
        record.disabled = input.disabled || !recognitionClass || !window.isSecureContext;
        el('mode-voice').disabled = el('mode-text').disabled = busy || ended;
        room.setAttribute('aria-busy', String(busy));
        el('status-indicator').textContent = ended ? 'Selesai' : busy ? 'Menyiapkan balasan…' : sessionId ? 'Terhubung' : 'Menghubungkan…';
    }

    function append(sender, text) {
        const row = document.createElement('div');
        row.className = `conversation-message ${sender}`;
        const bubble = document.createElement('div');
        bubble.className = 'conversation-bubble';
        bubble.textContent = text; // Student and model text must never become HTML.
        row.appendChild(bubble);
        chat.appendChild(row);
        chat.scrollTop = chat.scrollHeight;
        return row;
    }

    function updateProgress(data) {
        el('turn-counter').textContent = `${data.turns_used} / ${data.max_turns} giliran`;
        ended = Boolean(data.is_completed);
        el('conversation-complete').hidden = !ended;
        if (ended) stopRecording();
        controls();
    }

    async function post(url, body = {}) {
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 55000);
        try {
            const response = await fetch(url, {
                method: 'POST', credentials: 'same-origin', signal: controller.signal,
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': config.csrf },
                body: JSON.stringify(body),
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                const error = new Error(response.status === 419 || response.status === 401
                    ? 'Sesi login berakhir. Muat ulang halaman lalu masuk kembali.'
                    : response.status === 429 ? 'Terlalu banyak permintaan. Tunggu satu menit lalu coba lagi.'
                    : data.error || (response.status === 422 ? 'Pesan tidak valid atau terlalu panjang.' : 'Pesan belum berhasil diproses. Coba kirim kembali.'));
                error.completed = data.is_completed;
                throw error;
            }
            return data;
        } finally {
            clearTimeout(timer);
        }
    }

    async function startSession() {
        busy = true;
        controls();
        notice();
        el('btn-retry-session').hidden = true;
        try {
            const data = await post(config.startUrl);
            sessionId = data.session_id;
            chat.replaceChildren();
            data.messages.forEach((message) => {
                append(message.sender, message.message_text);
                if (message.sender === 'ai') lastReply = { text: message.message_text, url: null };
            });
            el('btn-replay').hidden = !lastReply;
            updateProgress(data);
        } catch (error) {
            notice(error.message || 'Tidak dapat membuka percakapan. Periksa koneksi internet.');
            el('btn-retry-session').hidden = false;
        } finally {
            busy = false;
            controls();
            if (!sessionId) el('status-indicator').textContent = 'Belum terhubung';
        }
    }

    function avatarTalking(talking) {
        el('avatar-img').src = talking ? config.avatarTalk : config.avatarIdle;
        el('recording-status').textContent = talking ? 'Sedang berbicara…' : '';
    }

    function stopAudio() {
        playbackVersion++;
        if (audio) {
            audio.pause();
            audio = null;
        }
        if ('speechSynthesis' in window) window.speechSynthesis.cancel();
        avatarTalking(false);
    }

    function speak(reply) {
        if (!reply) return;
        stopRecording();
        stopAudio();
        const version = playbackVersion;
        const finish = () => { if (version === playbackVersion) avatarTalking(false); };
        const blocked = () => {
            finish();
            notice('Suara belum dapat diputar. Ketuk “Putar balasan” atau lanjutkan membaca chat.');
        };
        if (reply.url) {
            audio = new Audio(reply.url);
            audio.onplaying = () => { if (version === playbackVersion) avatarTalking(true); };
            audio.onended = finish;
            audio.onerror = blocked;
            audio.play().catch(blocked);
        } else if ('speechSynthesis' in window) {
            const utterance = new SpeechSynthesisUtterance(reply.text);
            utterance.lang = 'en-US';
            utterance.rate = 0.9;
            utterance.onstart = () => { if (version === playbackVersion) avatarTalking(true); };
            utterance.onend = finish;
            utterance.onerror = () => { if (version === playbackVersion) blocked(); };
            window.speechSynthesis.speak(utterance);
        } else {
            blocked();
        }
    }

    function setMode(nextMode) {
        stopRecording();
        stopAudio();
        mode = nextMode;
        record.hidden = mode !== 'voice';
        el('mode-voice').setAttribute('aria-pressed', String(mode === 'voice'));
        el('mode-text').setAttribute('aria-pressed', String(mode === 'text'));
        el('input-hint').textContent = mode === 'voice'
            ? 'Ketuk mikrofon, bicara, lalu periksa teks sebelum mengirim.'
            : 'Tulis dalam bahasa Inggris. Enter untuk kirim, Shift + Enter untuk baris baru.';
        input.placeholder = mode === 'voice' ? 'Ketuk mikrofon atau ketik pesan…' : 'Tulis pesan dalam bahasa Inggris…';
        controls();
    }

    function stopRecording() {
        const active = recognition;
        recognition = null;
        recording = false;
        if (active) { active.onend = null; active.onresult = null; active.onerror = null; active.abort(); }
        record.textContent = '🎤';
        record.setAttribute('aria-pressed', 'false');
        record.setAttribute('aria-label', 'Mulai mikrofon');
        el('recording-status').textContent = '';
    }

    function startRecording() {
        if (!recognitionClass || !window.isSecureContext) {
            setMode('text');
            notice('Mikrofon tidak didukung di browser ini atau halaman belum memakai HTTPS. Kamu tetap bisa mengetik.');
            return;
        }
        if (!sessionId || ended || busy) return;
        stopAudio();
        notice();
        const base = input.value.trim();
        const active = new recognitionClass();
        recognition = active;
        active.lang = 'en-US';
        active.continuous = false;
        active.interimResults = true;
        active.onresult = (event) => {
            if (recognition !== active) return;
            const transcript = Array.from(event.results).map((result) => result[0].transcript).join(' ');
            input.value = [base, transcript].filter(Boolean).join(' ').slice(0, input.maxLength);
            resizeInput();
            controls();
        };
        active.onend = () => {
            if (recognition === active) { stopRecording(); controls(); }
        };
        active.onerror = (event) => {
            if (recognition !== active) return;
            setMode('text');
            notice(event.error === 'not-allowed' || event.error === 'service-not-allowed'
                ? 'Izin mikrofon ditolak. Izinkan mikrofon di browser atau gunakan mode ketik.'
                : 'Suara belum berhasil dikenali. Gunakan mode ketik atau coba mikrofon lagi.');
        };
        try {
            active.start();
            recording = true;
            record.textContent = '■';
            record.setAttribute('aria-pressed', 'true');
            record.setAttribute('aria-label', 'Hentikan mikrofon');
            el('recording-status').textContent = 'Mendengarkan…';
        } catch (_) {
            setMode('text');
            notice('Mikrofon belum dapat dimulai. Kamu tetap bisa mengetik.');
        }
    }

    function requestId() {
        if (window.crypto?.randomUUID) return window.crypto.randomUUID();
        return '10000000-1000-4000-8000-100000000000'.replace(/[018]/g, (digit) =>
            (Number(digit) ^ crypto.getRandomValues(new Uint8Array(1))[0] & 15 >> Number(digit) / 4).toString(16));
    }

    async function sendMessage(event) {
        event?.preventDefault();
        const text = input.value.trim();
        if (!text || !sessionId || ended || busy) return;
        stopRecording();
        stopAudio();
        notice();
        if (!pending || pending.text !== text) pending = { id: requestId(), text };
        busy = true;
        controls();
        const userRow = append('user', text);
        const loading = append('system', 'Menyiapkan balasan…');
        try {
            const data = await post(config.sendUrl.replace(':id', sessionId), {
                message_text: text, request_id: pending.id, audio_enabled: mode === 'voice',
            });
            input.value = '';
            pending = null;
            resizeInput();
            loading.remove();
            append('ai', data.reply_text);
            lastReply = { text: data.reply_text, url: data.audio_url };
            el('btn-replay').hidden = false;
            updateProgress(data);
            if (mode === 'voice') speak(lastReply);
        } catch (error) {
            userRow.remove();
            notice(error.name === 'AbortError'
                ? 'Waktu tunggu habis. Kirim ulang pesan yang sama untuk mengambil hasil tanpa menggandakan giliran.'
                : error.message || 'Koneksi terputus. Pesanmu tetap tersedia untuk dikirim ulang.');
            if (error.completed) { ended = true; el('conversation-complete').hidden = false; }
        } finally {
            loading.remove();
            busy = false;
            controls();
        }
    }

    function resizeInput() {
        input.style.height = 'auto';
        input.style.height = `${Math.min(100, input.scrollHeight)}px`;
    }

    function viewport() {
        const visual = window.visualViewport;
        room.style.setProperty('--conversation-height', `${visual?.height || window.innerHeight}px`);
        room.style.setProperty('--conversation-top', `${visual?.offsetTop || 0}px`);
        room.classList.toggle('keyboard-open', document.activeElement === input && (visual?.height || innerHeight) < window.innerHeight * 0.8);
    }

    record.addEventListener('click', () => recording ? stopRecording() : startRecording());
    el('mode-voice').addEventListener('click', () => { setMode('voice'); if (!recognitionClass || !window.isSecureContext) startRecording(); });
    el('mode-text').addEventListener('click', () => { setMode('text'); input.focus(); });
    el('btn-replay').addEventListener('click', () => { notice(); speak(lastReply); });
    el('btn-retry-session').addEventListener('click', startSession);
    el('conversation-form').addEventListener('submit', sendMessage);
    input.addEventListener('input', () => { resizeInput(); controls(); });
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) sendMessage(event);
    });
    input.addEventListener('focus', viewport);
    input.addEventListener('blur', viewport);
    window.visualViewport?.addEventListener('resize', viewport);
    window.visualViewport?.addEventListener('scroll', viewport);
    window.addEventListener('resize', viewport);
    window.addEventListener('pagehide', () => { stopRecording(); stopAudio(); });
    document.addEventListener('visibilitychange', () => { if (document.hidden) { stopRecording(); stopAudio(); } });
    el('avatar-img').addEventListener('error', () => {
        el('avatar-img').onerror = null;
        el('avatar-img').style.visibility = 'hidden';
    }, { once: true });
    document.body.classList.add('conversation-open');
    viewport();
    if (!recognitionClass || !window.isSecureContext) setMode('text');
    startSession();
})();

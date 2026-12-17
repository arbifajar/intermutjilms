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
    let muted = false;
    let utterance = null;
    let avatarIsSpeaking = false;

    function updateAvatarState() {
        const stage = el('avatar-stage');
        const label = el('avatar-state');

        if (!stage || !label) return;

        let state = 'idle';
        let text = 'Giliran Anda berbicara';

        if (avatarIsSpeaking) {
            state = 'speaking';
            text = 'Sedang berbicara...';
        } else if (ended) {
            state = 'completed';
            text = 'Percakapan selesai';
        } else if (!sessionId) {
            state = 'connecting';
            text = busy
                ? 'Menghubungkan...'
                : 'Belum terhubung';
        } else if (busy) {
            state = 'thinking';
            text = 'Menyiapkan balasan...';
        } else if (recording) {
            state = 'listening';
            text = 'Mendengarkan Anda...';
        }

        stage.dataset.state = state;

        if (label.textContent !== text) {
            label.textContent = text;
        }
    }
    const audioStatus = (text = "") => { el("audio-status").textContent = text; };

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
        updateAvatarState();
    }

    function append(sender, text, url = null) {
        const row = document.createElement('div');
        row.className = `conversation-message ${sender}`;
        const bubble = document.createElement('div');
        bubble.className = 'conversation-bubble';
        bubble.textContent = text; // Student and model text must never become HTML.
        if (sender === 'ai') {
            const replay = document.createElement('button');
            replay.type = 'button'; replay.className = 'conversation-replay-message';
            replay.textContent = '▶ Dengarkan';
            replay.addEventListener('click', () => speak({ text, url }, true));
            bubble.appendChild(replay);
        }
        if (sender === 'ai' || sender === 'user') {
            const label = document.createElement('div');
            label.className = 'conversation-sender';

            label.textContent = sender === 'ai'
                ? (
                    room.querySelector('.conversation-identity strong')
                        ?.textContent.trim() || 'AI'
                )
                : 'Anda';

            row.appendChild(label);
        }
        row.appendChild(bubble);
        chat.appendChild(row);
        chat.scrollTop = chat.scrollHeight;
        return row;
    }

    function updateProgress(data) {
        el('turn-counter').textContent = `${data.turns_used} / ${data.max_turns} giliran`;
        const used = Number(data.turns_used) || 0;
        const max = Math.max(1, Number(data.max_turns) || 1);

        const percent = Math.max(
            0,
            Math.min(100, used / max * 100)
        );

        el('conversation-progress-fill').style.width =
            `${percent}%`;

        el('conversation-progress').setAttribute(
            'aria-valuemax', String(max)
        );

        el('conversation-progress').setAttribute(
            'aria-valuenow', String(Math.min(max, Math.max(0, used)))
        );
        ended = Boolean(data.is_completed);
        el('conversation-complete').hidden = !ended;
        if (ended) stopRecording();
        controls();
    }

    async function post(url, body = {}) {
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 100000);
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
            const data = await post(config.startUrl, { audio_enabled: !muted });
            sessionId = data.session_id;
            chat.replaceChildren();
            data.messages.forEach((message) => {
                append(message.sender, message.message_text, message.audio_url);
                if (message.sender === 'ai') lastReply = { text: message.message_text, url: message.audio_url };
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
        avatarIsSpeaking = Boolean(talking);

        const image = el('avatar-img');
        const nextSource = talking
            ? config.avatarTalk
            : config.avatarIdle;

        if (image.getAttribute('src') !== nextSource) {
            image.src = nextSource;
        }

        updateAvatarState();
    }

    function stopAudio() {
        playbackVersion++;
        if (audio) {
            audio.pause();
            audio = null;
        }
        if ('speechSynthesis' in window) window.speechSynthesis.cancel();
        utterance = null;
        avatarTalking(false);
    }

    function speak(reply, manual = false) {
        if (!reply || (muted && !manual)) return;
        if (manual && muted) { muted = false; updateMute(); }
        stopRecording(); stopAudio(); audioStatus();
        const version = playbackVersion;
        const current = () => version === playbackVersion;
        const finish = () => { if (current()) avatarTalking(false); };
        const blocked = () => { if (current()) { finish(); audioStatus('Ketuk Dengarkan untuk memutar suara.'); } };
        let fallbackStarted = false;
        const fallback = () => {
            if (!current() || fallbackStarted) return;
            fallbackStarted = true;
            if (audio) { audio.onerror = null; audio.pause(); audio = null; }
            if (!('speechSynthesis' in window)) return blocked();
            utterance = new SpeechSynthesisUtterance(reply.text);
            utterance.lang = 'en-US'; utterance.rate = config.ttsSpeed || 1;
            const voices = window.speechSynthesis.getVoices();
            const voice = voices.find(v => v.lang === 'en-US') || voices.find(v => v.lang.startsWith('en'));
            if (voice) utterance.voice = voice;
            utterance.onstart = () => { if (current()) { audioStatus(); avatarTalking(true); } };
            utterance.onend = finish; utterance.onerror = blocked;
            window.speechSynthesis.resume(); window.speechSynthesis.speak(utterance);
        };
        if (reply.url) {
            audio = new Audio(reply.url);
            audio.onplaying = () => { if (current()) { audioStatus(); avatarTalking(true); } };
            audio.onended = finish; audio.onpause = finish; audio.onwaiting = finish; audio.onerror = fallback;
            audio.play().catch(fallback);
        } else fallback();
    }

    function updateMute() {
        el('btn-mute').setAttribute('aria-pressed', String(muted));
        el('btn-mute').textContent = muted ? 'Aktifkan suara' : 'Bisukan';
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
        updateAvatarState();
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
            updateAvatarState();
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
                message_text: text, request_id: pending.id, audio_enabled: !muted,
            });
            input.value = '';
            pending = null;
            resizeInput();
            loading.remove();
            append('ai', data.reply_text, data.audio_url);
            lastReply = { text: data.reply_text, url: data.audio_url };
            el('btn-replay').hidden = false;
            updateProgress(data);
            if (!muted) speak(lastReply);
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

    const expandButton = el('btn-avatar-expand');

    function setAvatarExpanded(expanded) {
        room.classList.toggle('avatar-expanded', expanded);

        expandButton?.setAttribute(
            'aria-pressed',
            String(expanded)
        );

        expandButton?.setAttribute(
            'aria-label',
            expanded ? 'Perkecil avatar' : 'Perbesar avatar'
        );

        if (expandButton) {
            expandButton.textContent = expanded
                ? '\u2715'
                : '\u26F6';
        }
    }

    expandButton?.addEventListener('click', () => {
        setAvatarExpanded(
            !room.classList.contains('avatar-expanded')
        );
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setAvatarExpanded(false);
        }
    });

    input.addEventListener('focus', () => {
        setAvatarExpanded(false);
    });

    // Preload both avatar states.
    [config.avatarIdle, config.avatarTalk]
        .filter(Boolean)
        .forEach((source) => {
            const image = new Image();
            image.src = source;
        });

    record.addEventListener('click', () => recording ? stopRecording() : startRecording());
    el('mode-voice').addEventListener('click', () => { setMode('voice'); if (!recognitionClass || !window.isSecureContext) startRecording(); });
    el('mode-text').addEventListener('click', () => { setMode('text'); input.focus(); });
    el('btn-replay').addEventListener('click', () => { audioStatus(); speak(lastReply, true); });
    el('btn-mute').addEventListener('click', () => { muted = !muted; updateMute(); if (muted) stopAudio(); else speak(lastReply, true); });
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

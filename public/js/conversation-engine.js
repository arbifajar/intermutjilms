// public/js/conversation-engine.js

// --- KONFIGURASI GLOBAL ---
let sessionId = null;
let isRecording = false;
let recognition = null; 
let isSessionEnded = false;
let lastInputMode = 'text'; 
let currentAudio = null; // Menampung objek audio yang sedang diputar

// Elemen DOM
const btnRecord = document.getElementById('btn-record');
const btnSend = document.getElementById('btn-send');
const textInput = document.getElementById('text-input');
const chatBox = document.getElementById('chat-box');
const statusIndicator = document.getElementById('status-indicator');
const recordingStatus = document.getElementById('recording-status');

// --- 1. INISIALISASI ---
document.addEventListener('DOMContentLoaded', function() {
    initSession();
});

async function initSession() {
    try {
        const response = await fetch(URL_START, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
        });
        
        if (!response.ok) throw new Error("Failed to open session");
        const data = await response.json();
        sessionId = data.session_id;

        statusIndicator.innerText = "Online";
        statusIndicator.classList.replace('bg-black', 'bg-success');
        
        appendMessage('ai', data.initial_message);
    } catch (error) {
        console.error(error);
        statusIndicator.innerText = "Error";
    }
}

// --- 2. LOGIKA AUDIO (SERVER TTS) ---
function speakText(audioUrl) {
    // 1. Hentikan suara apapun yang sedang berjalan
    if ('speechSynthesis' in window) window.speechSynthesis.cancel();
    if (currentAudio) {
        currentAudio.pause();
        currentAudio.currentTime = 0;
    }

    if (!audioUrl) return;

    const audio = new Audio(audioUrl);
    currentAudio = audio;
    const imgEl = document.getElementById('avatar-img');

    audio.onplay = function() {
        if (typeof AVATAR_TALK !== 'undefined' && imgEl) imgEl.src = AVATAR_TALK;
        if(imgEl) imgEl.style.transform = "scale(1.05)";
        recordingStatus.classList.remove('d-none');
        recordingStatus.innerHTML = '<i class="bi bi-volume-up-fill animate-pulse"></i> AI Speaking...';
    };

    audio.onended = function() {
        if (typeof AVATAR_IDLE !== 'undefined' && imgEl) imgEl.src = AVATAR_IDLE;
        if(imgEl) imgEl.style.transform = "scale(1)";
        recordingStatus.classList.add('d-none');

        // Restart mic jika user sedang dalam mode voice
        if (!isSessionEnded && lastInputMode === 'voice') {
            setTimeout(() => { startDictation(); }, 500);
        }
    };

    audio.onerror = function() {
        console.error("Audio playback failed");
        recordingStatus.classList.add('d-none');
    };

    audio.play().catch(e => console.error("Auto-play blocked", e));
}

// --- 3. LOGIKA REKAM SUARA (WEB SPEECH API) ---
function startDictation() {
    if (isSessionEnded || isRecording) return;
    
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) return;

    recognition = new SpeechRecognition();
    recognition.lang = 'en-US';
    recognition.continuous = true;
    recognition.interimResults = true;

    recognition.start();
    isRecording = true;
    lastInputMode = 'voice';

    btnRecord.innerHTML = '<i class="fa fa-square fs-5"></i>';
    btnRecord.classList.replace('bg-danger-subtle', 'bg-danger');
    recordingStatus.classList.remove('d-none');
    recordingStatus.innerHTML = '<i class="fa fa-microphone-lines animate-pulse"></i> Listening...';

    recognition.onresult = (event) => {
        let final = '';
        for (let i = event.resultIndex; i < event.results.length; ++i) {
            if (event.results[i].isFinal) final += event.results[i][0].transcript;
        }
        if (final) textInput.value = final;
    };

    recognition.onend = () => { if(isRecording) recognition.start(); };
}

function stopDictation() {
    isRecording = false;
    if (recognition) {
        recognition.onend = null;
        recognition.stop();
        recognition = null;
    }
    btnRecord.innerHTML = '<i class="fa fa-microphone fs-5"></i>';
    btnRecord.classList.replace('bg-danger', 'bg-danger-subtle');
    recordingStatus.classList.add('d-none');
}

// --- 4. LOGIKA KIRIM PESAN ---
btnRecord.addEventListener('click', () => isRecording ? stopDictation() : startDictation());

btnSend.addEventListener('click', () => { if(textInput.value) sendChat(textInput.value); });

async function sendChat(messageText) {
    if (isRecording) stopDictation();
    if (!sessionId || isSessionEnded) return;

    appendMessage('user', messageText);
    textInput.value = '';
    
    const loadingId = 'loading-' + Date.now();
    appendMessage('system', 'AI Thinking...'); 

    const formData = new FormData();
    formData.append('message_text', messageText);

    try {
        const response = await fetch(URL_SEND.replace(':id', sessionId), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
            body: formData
        });

        const data = await response.json();
        
        // Hapus bubble loading
        const chatBox = document.getElementById('chat-box');
        chatBox.removeChild(chatBox.lastElementChild);

        appendMessage('ai', data.reply_text);
        
        // Putar audio dari server
        if (data.audio_url) {
            speakText(data.audio_url);
        }

        if (data.is_completed) endSessionUI();

    } catch (error) {
        console.error("Send Chat Error:", error);
    }
}

function appendMessage(sender, text) {
    const div = document.createElement('div');
    div.className = `d-flex ${sender === 'user' ? 'justify-content-end' : 'justify-content-start'} mb-3`;
    div.innerHTML = `<div class="${sender === 'user' ? 'bg-primary text-white' : 'bg-light border'} rounded-3 py-2 px-3 shadow-sm" style="max-width: 85%;">${text}</div>`;
    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
}

function endSessionUI() {
    isSessionEnded = true;
    textInput.disabled = btnSend.disabled = btnRecord.disabled = true;
    appendMessage('system', '🏁 Session Finished.');
}
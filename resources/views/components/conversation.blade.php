@php
    $idleAvatar = $scenario->avatar ? asset('storage/'.$scenario->avatar->path_idle) : asset('images/conversation-avatar.svg');
    $talkAvatar = $scenario->avatar ? asset('storage/'.$scenario->avatar->path_talking) : $idleAvatar;
@endphp
<link rel="stylesheet" href="{{ asset('css/conversation.css') }}?v=5">
<section id="conversation-room" class="conversation-room" aria-label="English conversation practice">
    <aside class="conversation-avatar">
        <div class="conversation-topbar">
            <a href="{{ route('student.subject') }}" class="conversation-back">&#8592; Topik</a>
            <span id="status-indicator" role="status">Menghubungkan…</span>
        </div>
        
        <div class="conversation-person">
            <div id="avatar-stage" class="conversation-stage"
                data-state="idle">

                <img id="avatar-img"
                    src="{{ $idleAvatar }}"
                    alt="{{ $scenario->avatar?->name ?? $scenario->bot_role }}"
                    width="480"
                    height="480">

                <button id="btn-avatar-expand"
                        class="conversation-expand"
                        type="button"
                        aria-label="Perbesar avatar"
                        aria-pressed="false">
                    &#x26F6;
                </button>

                <div class="conversation-stage-overlay">
                    <div class="conversation-identity">
                        <strong>
                            {{ $scenario->avatar?->name ?? $scenario->bot_role }}
                        </strong>
                        <span>{{ $scenario->bot_role }}</span>
                    </div>

                    <div class="conversation-activity">
                        <div class="conversation-wave" aria-hidden="true">
                            <i></i><i></i><i></i><i></i><i></i>
                        </div>
                        <span id="avatar-state" role="status">
                            Menghubungkan...
                        </span>
                    </div>
                </div>
            </div>

            <div class="conversation-heading">
                <h2>{{ $scenario->title }}</h2>
                <p>Peranmu: <strong>{{ $scenario->user_role }}</strong></p>
            </div>
        </div>

        <details class="conversation-context">
            <summary>Situasi &amp; tujuan <span>{{ ucfirst($scenario->difficulty_level) }}</span></summary>
            <div class="conversation-context-body">
                <p>{{ $scenario->situation_description }}</p>
                <p><strong>Tujuan:</strong> {{ $scenario->learning_goal }}</p>
            </div>
        </details>
    </aside>
    <div class="conversation-chat">
        <div class="conversation-chat-header">
            <strong>Let's practise English</strong>
            <span id="turn-counter">0 / {{ $scenario->max_turn }} giliran</span>
        </div>

        <div class="conversation-progress"
            id="conversation-progress"
            role="progressbar"
            aria-label="Progres percakapan"
            aria-valuemin="0"
            aria-valuemax="{{ $scenario->max_turn }}"
            aria-valuenow="0">
            <div id="conversation-progress-fill"></div>
        </div>

        <div id="chat-box" class="conversation-messages" role="log" aria-label="Riwayat percakapan" aria-live="polite" aria-relevant="additions"></div>
        <div id="conversation-notice" class="conversation-notice" role="status" hidden></div>
        <button id="btn-retry-session" class="conversation-retry" type="button" hidden>Coba hubungkan kembali</button>
        <div id="conversation-complete" class="conversation-complete" hidden>
            <strong>Percakapan selesai. Progresmu sudah tersimpan.</strong>
            <a href="{{ route('student.subject') }}">Kembali ke topik &#8594;</a>
        </div>
        <form id="conversation-form" class="conversation-composer">
            <div class="conversation-controls">
                <div class="conversation-modes" role="group" aria-label="Cara membalas">
                    <button id="mode-voice" type="button" aria-pressed="true">Suara</button>
                    <button id="mode-text" type="button" aria-pressed="false">Ketik</button>
                </div>
                <button id="btn-mute" type="button" aria-pressed="false">Bisukan</button>
                <button id="btn-replay" type="button" hidden>Putar balasan</button>
                <span id="audio-status" role="status"></span>
                <span id="recording-status" role="status"></span>
            </div>
            <div class="conversation-input-row">
                <button id="btn-record" type="button" class="conversation-mic" aria-label="Mulai mikrofon" aria-pressed="false" disabled>&#127908;</button>
                <label class="conversation-sr-only" for="text-input">Pesan dalam bahasa Inggris</label>
                <textarea id="text-input" rows="1" maxlength="{{ config('conversation.max_message_chars', 1500) }}" placeholder="Ketuk mikrofon atau ketik pesan…" enterkeyhint="send" autocomplete="off" disabled></textarea>
                <button id="btn-send" type="submit" class="conversation-send" aria-label="Kirim pesan" disabled>&#10148;</button>
            </div>
            <p id="input-hint" class="conversation-input-hint">Ketuk mikrofon, bicara, lalu periksa teks sebelum mengirim.</p>
        </form>
    </div>
</section>
<script>
    window.conversationConfig = {{ Illuminate\Support\Js::from([
        'csrf' => csrf_token(),
        'startUrl' => route('conversation.start', $scenario->id),
        'sendUrl' => route('conversation.send', ':id'),
        'avatarIdle' => $idleAvatar,
        'avatarTalk' => $talkAvatar,
        'ttsSpeed' => (float) ($scenario->tts_speed_override ?? $scenario->avatar?->tts_speed ?? 1),
        'avatarGender' => $scenario->avatar?->gender ?? 'female',
    ]) }};
</script>
<script src="{{ asset('js/conversation-engine.js') }}?v=5" defer></script>

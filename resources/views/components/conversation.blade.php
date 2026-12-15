@php
    $idleAvatar = $scenario->avatar ? asset('storage/'.$scenario->avatar->path_idle) : asset('images/conversation-avatar.svg');
    $talkAvatar = $scenario->avatar ? asset('storage/'.$scenario->avatar->path_talking) : $idleAvatar;
@endphp
<link rel="stylesheet" href="{{ asset('css/conversation.css') }}?v=2">
<section id="conversation-room" class="conversation-room" aria-label="English conversation practice">
    <aside class="conversation-avatar">
        <div class="conversation-topbar">
            <a href="{{ route('student.subject') }}" class="conversation-back">&#8592; Topik</a>
            <span id="status-indicator" role="status">Menghubungkan…</span>
        </div>
        <div class="conversation-person">
            <img id="avatar-img" src="{{ $idleAvatar }}" alt="{{ $scenario->avatar->name ?? $scenario->bot_role }}" width="240" height="240">
            <div class="conversation-heading">
                <p class="conversation-eyebrow">{{ $scenario->bot_role }}</p>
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
                <button id="btn-replay" type="button" hidden>Putar balasan</button>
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
        'avatarGender' => $scenario->avatar?->gender ?? 'female',
    ]) }};
</script>
<script src="{{ asset('js/conversation-engine.js') }}?v=2" defer></script>

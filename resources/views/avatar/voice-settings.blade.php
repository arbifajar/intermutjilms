<div class="col-md-6">
    <label class="form-label fw-bold" for="tts_voice">Character voice (Kokoro)</label>
    <select id="tts_voice" name="tts_voice" class="form-select">
        <option value="">Automatic by gender</option>
        @foreach(config('conversation.kokoro.voices', []) as $voice)
            <option value="{{ $voice }}" @selected(old('tts_voice', $avatar->tts_voice ?? null) === $voice)>{{ $voice }}</option>
        @endforeach
    </select>
    @error('tts_voice') <div class="text-danger">{{ $message }}</div> @enderror
</div>
<div class="col-md-6">
    <label class="form-label fw-bold" for="tts_speed">Speaking speed</label>
    <input id="tts_speed" name="tts_speed" type="number" min="0.7" max="1.3" step="0.05" class="form-control" value="{{ old('tts_speed', $avatar->tts_speed ?? 1) }}">
    @error('tts_speed') <div class="text-danger">{{ $message }}</div> @enderror
    <button type="button" id="voice-preview" class="btn btn-outline-primary mt-2">Preview voice</button>
    <audio id="voice-player" controls hidden class="mt-2 w-100"></audio>
    <div id="voice-error" role="status"></div>
</div>
<script>
(() => {
 const button = document.getElementById('voice-preview');
 const player = document.getElementById('voice-player');
 let url;
 button.addEventListener('click', async () => {
  button.disabled = true; player.pause();
  const status = document.getElementById('voice-error'); status.textContent = 'Preparing audio…';
  try {
   const response = await fetch(@json(route('avatar.voice-preview')), {method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':@json(csrf_token())}, body:JSON.stringify({gender:document.querySelector('[name=gender]').value,tts_voice:document.getElementById('tts_voice').value || null,tts_speed:document.getElementById('tts_speed').value || 1})});
   if (!response.ok) throw new Error('Voice preview unavailable. Check settings or try again.');
   if (url) URL.revokeObjectURL(url);
   url = URL.createObjectURL(await response.blob()); player.src=url; player.hidden=false; status.textContent='';
   await player.play().catch(()=>{});
  } catch(e) { status.textContent=e.message; } finally {button.disabled=false;}
 });
})();
</script>

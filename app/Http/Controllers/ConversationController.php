<?php

namespace App\Http\Controllers;

use App\Models\ConversationMessage;
use App\Models\ConversationScenario;
use App\Models\ConversationSession;
use App\Models\UserModul;
use App\Services\ConversationAccess;
use App\Services\ConversationAi;
use App\Services\ConversationSpeech;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ConversationController extends Controller
{
    public function show(Request $request, $scenarioId, ConversationAccess $access)
    {
        $scenario = ConversationScenario::findOrFail($scenarioId);
        $module = $access->authorize($request->user(), $scenario);
        return redirect()->route('module.step', ['id' => $module->id, 'step' => 'content']);
    }

    public function startSession(Request $request, $scenarioId, ConversationAccess $access, ConversationSpeech $speech)
    {
        $scenario = ConversationScenario::with('avatar')->findOrFail($scenarioId);
        $access->authorize($request->user(), $scenario);
        $lock = Cache::lock(
            'conversation:start:' . $request->user()->id . ':' . $scenario->id,
            90
        );
        if (! $lock->get()) {
            return response()->json(['error' => 'Sesi sedang dibuka. Silakan coba lagi.'], 409);
        }
        try {
            $session = DB::transaction(function () use ($request, $scenario) {
                $session = ConversationSession::where('user_id', $request->user()->id)
                    ->where('scenario_id', $scenario->id)->whereIn('status', ['active', 'completed'])->latest('id')->first();
                if (! $session) {
                    $session = ConversationSession::create([
                        'scenario_id' => $scenario->id,
                        'user_id' => $request->user()->id,
                        'status' => 'active',
                    ]);
                    $session->messages()->create([
                        'sender' => 'ai',
                        'message_text' => $scenario->initial_message ?: "Hello! I am your {$scenario->bot_role}. How can I help you today?",
                    ]);
                }
                return $session;
            });
            if ($request->boolean('audio_enabled', true) && $session->status === 'active' && $session->messages()->count() === 1) {
                $opening = $session->messages()->first();
                if ($opening->sender === 'ai' && ! $opening->audio_file_path) {
                    $path = $speech->synthesize($opening->message_text, $scenario->avatar?->gender ?? 'female', $scenario->avatar?->tts_voice, (float) ($scenario->tts_speed_override ?? $scenario->avatar?->tts_speed ?? 1));
                    if ($path) $opening->update(['audio_file_path' => $path]);
                }
            }
            return response()->json([
                'session_id'  => $session->id,
                'messages' => $session->messages()->orderBy('id')->get(['sender', 'message_text', 'audio_file_path'])->map(fn($message) => [
                    'sender' => $message->sender,
                    'message_text' => $message->message_text,
                    'audio_url' => $message->audio_file_path ? Storage::disk('public')->url($message->audio_file_path) : null,
                ]),
                'is_completed' => $session->status === 'completed',
                'turns_used' => $session->messages()->where('sender', 'user')->count(),
                'max_turns' => $this->maxTurns($scenario),
                'status' => 'success',
            ]);
        } finally {
            $lock->release();
        }
    }

    public function sendChat(Request $request, $sessionId, ConversationAccess $access, ConversationAi $ai, ConversationSpeech $speech)
    {
        $session = ConversationSession::with('scenario.avatar')->where('user_id', $request->user()->id)->findOrFail($sessionId);
        $access->authorize($request->user(), $session->scenario);
        $input = $request->validate([
            'message_text' => ['required', 'string', 'max:' . config('conversation.max_message_chars'), 'regex:/\S/u'],
            'request_id' => ['required', 'uuid'],
            'audio_enabled' => ['sometimes', 'boolean'],
        ]);
        // TTL exceeds the shared 40s AI budget plus TTS. Use a shared cache in multi-server deployments.
        $lock = Cache::lock(
            'conversation:send:' . $session->id,
            120
        );
        if (! $lock->get()) {
            return response()->json(['error' => 'Pesan sebelumnya masih diproses. Tunggu sebentar lalu coba lagi.'], 409);
        }
        try {
            $session->refresh();
            $existing = $session->messages()->where('request_id', $input['request_id'])->first();
            if ($existing) {
                return $this->replyResponse($session, $existing);
            }
            $turns = $session->messages()->where('sender', 'user')->count();
            if ($session->status !== 'active' || $turns >= $this->maxTurns($session->scenario)) {
                return response()->json(['error' => 'Percakapan sudah selesai.', 'is_completed' => true], 409);
            }
            $message = trim($input['message_text']);
            $turnsLeft = $this->maxTurns($session->scenario) - $turns - 1;
            try {
                $reply = $ai->reply($session, $message, $turnsLeft);
            } catch (RuntimeException $e) {
                return response()->json(['error' => 'Layanan AI sedang tidak tersedia. Pesan belum dikirim; silakan coba lagi.'], 503);
            }
            $completed = stripos($reply, 'CONVERSATION_END') !== false || $turnsLeft === 0;
            $reply = trim(str_ireplace('CONVERSATION_END', '', $reply));
            $reply = $reply !== '' ? $reply : 'Thank you for practising. Goodbye!';
            // A failed provider consumes neither a student turn nor a partial transcript.
            $aiMessage = DB::transaction(function () use ($session, $message, $reply, $input, $completed) {
                $session->messages()->create(['sender' => 'user', 'message_text' => $message]);
                $aiMessage = $session->messages()->create([
                    'sender' => 'ai',
                    'message_text' => $reply,
                    'request_id' => $input['request_id'],
                ]);
                if ($completed) {
                    $session->update(['status' => 'completed']);
                    app(\App\Services\LearningProgress::class)->completeModuleIfReady(
                        \App\Models\User::findOrFail($session->user_id),
                        \App\Models\Module::findOrFail($session->scenario->module_id)
                    );
                }
                return $aiMessage;
            });
            if ($completed) {
                try {
                    \Illuminate\Support\Facades\Bus::dispatch(
                        (new \App\Jobs\GradeConversation($session->id))->onConnection(config('conversation.assessment_queue'))
                    );
                } catch (\Throwable $e) {
                    // The saved conversation must remain successful even if the grading queue is unavailable.
                    $session->update(['assessment_status' => 'needs_review']);
                    \Illuminate\Support\Facades\Log::warning('CONVERSATION_ASSESSMENT_QUEUE_UNAVAILABLE', ['session_id' => $session->id]);
                }
            }
            if ($request->boolean('audio_enabled', true)) {
                $path = $speech->synthesize($reply, $session->scenario->avatar?->gender ?? 'female', $session->scenario->avatar?->tts_voice, (float) ($session->scenario->tts_speed_override ?? $session->scenario->avatar?->tts_speed ?? 1));
                if ($path) {
                    $aiMessage->update(['audio_file_path' => $path]);
                }
            }
            return $this->replyResponse($session, $aiMessage);
        } finally {
            $lock->release();
        }
    }

    private function maxTurns(ConversationScenario $scenario): int
    {
        return max(1, min(50, (int) ($scenario->max_turn ?: 10)));
    }

    private function replyResponse(ConversationSession $session, ConversationMessage $message)
    {
        return response()->json([
            'reply_text' => $message->message_text,
            'audio_url' => $message->audio_file_path ? Storage::disk('public')->url($message->audio_file_path) : null,
            'status' => 'success',
            'is_completed' => $session->status === 'completed',
            'turns_used' => $session->messages()->where('sender', 'user')->count(),
            'max_turns' => $this->maxTurns($session->scenario),
        ]);
    }
}

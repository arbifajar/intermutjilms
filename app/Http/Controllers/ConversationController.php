<?php

namespace App\Http\Controllers;

use App\Models\ConversationMessage;
use App\Models\ConversationScenario;
use App\Models\ConversationSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use OpenAI\Laravel\Facades\OpenAI;
use Exception;

class ConversationController extends Controller
{
    /**
     * 1. [Siswa] Memulai Percakapan Baru
     */
    public function startSession(Request $request, $scenarioId)
    {
        try {
            $scenario = ConversationScenario::findOrFail($scenarioId);
            
            // Buat sesi baru
            $session = ConversationSession::create([
                'scenario_id' => $scenario->id,
                'user_id' => Auth::id(), 
                'status' => 'active'
            ]);

            // Simpan pesan pembuka dari AI
            $initialMessage = $scenario->initial_message ?? "Hello! I am your {$scenario->bot_role}. How can I help you today?";

            ConversationMessage::create([
                'session_id' => $session->id,
                'sender' => 'ai',
                'message_text' => $initialMessage
            ]);

            return response()->json([
                'session_id' => $session->id,
                'initial_message' => $initialMessage,
                'status' => 'success'
            ]);

        } catch (Exception $e) {
            Log::error('START_SESSION_ERROR', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to start session.'], 500);
        }
    }

    /**
     * 2. [Siswa] Mengirim Pesan & Dapat Balasan AI
     */
    public function sendChat(Request $request, $sessionId)
    {
        try {
            $session = ConversationSession::with(['scenario'])->findOrFail($sessionId);

            if ($session->status === 'completed') {
                return response()->json(['error' => 'Conversation has ended.'], 403);
            }

            $request->validate(['message_text' => 'required|string']);
            $userMessage = trim($request->message_text);

            $currentTurnCount = ConversationMessage::where('session_id', $session->id)
                ->where('sender', 'user')
                ->count();

            $maxTurns = $session->scenario->max_turn ?? 10;
            
            if ($currentTurnCount >= $maxTurns) {
                return response()->json(['error' => 'Turn limit reached.'], 403);
            }

            // 1. Simpan Input User
            ConversationMessage::create([
                'session_id' => $session->id,
                'sender' => 'user',
                'message_text' => $userMessage,
                'audio_file_path' => null, // Teks input user dari STT Web API
            ]);

            $turnsUsed = $currentTurnCount + 1;
            $turnsLeftAfterThisInput = max(0, $maxTurns - $turnsUsed);

            // 2. Ambil Balasan dari AI Provider
            $demoMode = filter_var(config('services.ai_demo.demo_mode', env('DEMO_MODE', false)), FILTER_VALIDATE_BOOL);
            $aiReplyText = '';
            $activeProvider = 'gemini';

            if ($demoMode) {
                $aiReplyText = $this->generateDemoReply($session, $userMessage, $turnsLeftAfterThisInput);
                $activeProvider = 'demo';
            } else {
                try {
                    $aiReplyText = $this->generateGeminiReply($session, $turnsLeftAfterThisInput);
                } catch (\Exception $geminiError) {
                    Log::warning('GEMINI_DOWN_FALLBACK_TRIGGERED', ['error' => $geminiError->getMessage()]);
    
                    // TAMBAHKAN JEDA 1 DETIK sebelum mencoba Groq
                    usleep(1000000);
                    try {
                        $aiReplyText = $this->generateGroqReply($session, $turnsLeftAfterThisInput);
                        $activeProvider = 'groq_fallback';
                    } catch (\Exception $groqError) {
                        Log::error('ALL_AI_PROVIDERS_DOWN', ['gemini_error' => $geminiError->getMessage(), 'groq_error' => $groqError->getMessage()]);
                        return response()->json(['error' => 'Server AI sedang sibuk. Mohon coba lagi.'], 503);
                    }
                }
            }

            // Pengecekan status selesai percakapan
            $isCompleted = false;
            if (str_contains($aiReplyText, 'CONVERSATION_END') || str_contains($aiReplyText, 'conversation_end') || $turnsLeftAfterThisInput === 0) {
                $isCompleted = true;
                $aiReplyText = str_replace(['CONVERSATION_END', 'conversation_end'], '', $aiReplyText);
                $session->update(['status' => 'completed']);
            }

            $aiReplyText = trim($aiReplyText);

            // 3. GENERATE AUDIO MENGGUNAKAN GOOGLE TTS
            // Ambil gender dari skenario database (default female)
            $gender = $session->scenario->avatar_gender ?? 'female'; 
            $audioUrl = null;
            $audioPathInStorage = null;

            try {
                $audioPathInStorage = $this->generateGoogleTts($aiReplyText, $gender);
                if ($audioPathInStorage) {
                    // Mengubah path lokal menjadi URL publik yang bisa diakses browser
                    $audioUrl = Storage::url($audioPathInStorage);
                }
            } catch (\Exception $ttsError) {
                // Jika TTS gagal, log error tapi jangan gagalkan chat agar percakapan teks tetap jalan
                Log::error('GOOGLE_TTS_FAILED', ['error' => $ttsError->getMessage()]);
            }

            // 4. Simpan Balasan AI beserta Path Audionya
            ConversationMessage::create([
                'session_id' => $session->id,
                'sender' => 'ai',
                'message_text' => $aiReplyText,
                'audio_file_path' => $audioPathInStorage // Tersimpan di DB[cite: 1]
            ]);

            return response()->json([
                'reply_text' => $aiReplyText,
                'audio_url' => $audioUrl, // Kita kirim URL audio ke frontend
                'status' => 'success',
                'is_completed' => $isCompleted,
                'debug' => [
                    'mode' => $activeProvider,
                    'turns_used' => $turnsUsed,
                    'max_turns' => $maxTurns,
                    'turns_left' => $turnsLeftAfterThisInput,
                    'session_status' => $isCompleted ? 'completed' : 'active',
                ]
            ]);

        } catch (Exception $e) {
            Log::error('SEND_CHAT_FATAL_ERROR', ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Send chat failed.'], 500);
        }
    }

    /**
     * Memanggil Google Cloud TTS API menggunakan HTTP Client Laravel
     */
    protected function generateGoogleTts(string $text, string $gender): ?string
    {
        $apiKey = config('services.google_tts.api_key') ?? env('GOOGLE_TTS_API_KEY');
        $url = "https://texttospeech.googleapis.com/v1/text:synthesize?key={$apiKey}";

        $voiceName = ($gender === 'male') ? 'en-US-Neural2-J' : 'en-US-Neural2-F';
        $ssmlGender = ($gender === 'male') ? 'MALE' : 'FEMALE';

        $payload = [
            'input' => ['text' => $text],
            'voice' => [
                'languageCode' => 'en-US',
                'name' => $voiceName,
                'ssmlGender' => $ssmlGender
            ],
            'audioConfig' => [
                'audioEncoding' => 'MP3',
                'speakingRate' => 1.0,
                'pitch' => 0.0
            ]
        ];

        $response = Http::post($url, $payload);

        // DEBUG: Log detail respons dari Google
        if (!$response->successful()) {
            Log::error("GOOGLE_TTS_API_ERROR", [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
            return null; // Return null agar sistem tahu TTS gagal
        }

        $data = $response->json();
        if (!isset($data['audioContent'])) {
            Log::error("GOOGLE_TTS_NO_CONTENT", ['response' => $data]);
            return null;
        }

        $base64Audio = $data['audioContent'];
        $audioBinary = base64_decode($base64Audio);
        
        $fileName = 'tts_' . Str::uuid() . '.mp3';
        $filePath = 'audio/' . $fileName;

        // Pastikan folder ada
        if (!Storage::disk('public')->exists('audio')) {
            Storage::disk('public')->makeDirectory('audio');
        }

        Storage::disk('public')->put($filePath, $audioBinary);
        return $filePath;
    }

    /**
     * --- PRIVATE METHODS UNTUK LOGIK AI ---
     */

    protected function generateOpenAIReply($session, int $turnsLeft): string
    {
        $systemPrompt = $this->buildSystemPrompt($session->scenario, $turnsLeft);
        $history = $this->getConversationHistory($session->id, 'openai');

        $messages = array_merge(
            [['role' => 'system', 'content' => $systemPrompt]],
            $history
        );

        $chatResponse = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => $messages,
            'max_tokens' => 150,
        ]);

        return $chatResponse->choices[0]->message->content ?? 'Sorry, error generating reply.';
    }

    protected function generateGeminiReply($session, int $turnsLeft): string
    {
        $systemPrompt = $this->buildSystemPrompt($session->scenario, $turnsLeft);
        $history = $this->getConversationHistory($session->id, 'gemini');

        $payload = [
            'systemInstruction' => ['parts' => [['text' => $systemPrompt]]],
            'contents' => $history,
            'generationConfig' => [
                'maxOutputTokens' => 150,
                'temperature' => 0.7,
            ]
        ];

        // Mengambil dari config/services.php dengan fallback ke env() langsung
        $apiKey = config('services.gemini.api_key') ?? env('GEMINI_API_KEY');

        // Tambahkan validasi kecil agar jika key tetap kosong, sistem memberikan error yang jelas di log kita, bukan dari Google.
        if (empty($apiKey)) {
            throw new Exception("Gemini API Key is missing. Please check your .env file.");
        }
        // Ubah menjadi gemini-2.5-flash
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";             
        // Mencoba hingga 3 kali, dengan jeda 1 detik (1000ms), 2 detik, lalu 3 detik
        $response = Http::retry(3, 1000, function ($exception, $request) {
            // Hanya lakukan retry jika error berasal dari server (500, 503, dsb)
            return $exception->response && $exception->response->status() >= 500;
        })->post($url, $payload);

        if ($response->successful()) {
            return $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? 'Sorry, error generating reply.';
        }

        throw new Exception('Gemini API Error: ' . $response->body());
    }

    protected function generateGroqReply($session, int $turnsLeft): string
    {
        $systemPrompt = $this->buildSystemPrompt($session->scenario, $turnsLeft);
        
        // Kita bisa mendaur ulang format history 'openai' karena Groq menggunakan format yang persis sama
        $history = $this->getConversationHistory($session->id, 'openai'); 

        $messages = array_merge(
            [['role' => 'system', 'content' => $systemPrompt]],
            $history
        );

        $apiKey = config('services.groq.api_key') ?? env('GROQ_API_KEY');
        
        if (empty($apiKey)) {
            throw new Exception("Groq API Key is missing.");
        }

        // Endpoint standar Groq yang meniru OpenAI
        $url = "https://api.groq.com/openai/v1/chat/completions";

        $payload = [
            'model' => 'llama-3.3-70b-versatile', // Model terbaru yang didukung Groq
            'messages' => $messages,
            'max_tokens' => 150,
            'temperature' => 0.7,
        ];

        $response = Http::withToken($apiKey)->post($url, $payload);

        if ($response->successful()) {
            return $response->json()['choices'][0]['message']['content'] ?? 'Sorry, error generating reply.';
        }

        throw new Exception('Groq API Error: ' . $response->body());
    }

    protected function buildSystemPrompt($sc, int $turnsLeft): string
    {
        $langStyle = match($sc->difficulty_level) {
            'beginner' => 'Use simple A1-A2 vocabulary, short sentences, speak slowly.',
            'intermediate' => 'Use natural B1-B2 daily conversation vocabulary.',
            'advanced' => 'Use complex C1 structures and idioms.',
            default => 'Speak naturally.'
        };

        $prompt = "You are playing the role of a **{$sc->bot_role}**.";
        $prompt .= "\nThe user is playing the role of a **{$sc->user_role}**.";
        $prompt .= "\nNOTE: The user is a language learner interacting in a simulation. Be patient but stay in character.";
        $prompt .= "\nCONTEXT: {$sc->situation_description}";
        $prompt .= "\nLANGUAGE LEVEL: {$langStyle}";
        $prompt .= "\nYOUR GOAL: Help the user achieve this objective: '{$sc->learning_goal}'.";

        $prompt .= "\n\n[SYSTEM RULES]";
        $prompt .= "\n1. **MEMORY CHECK**: ALWAYS check chat history before asking. NEVER repeat questions.";
        $prompt .= "\n2. **AUTO-FINISH**: Evaluate the user's response against the goal.";
        $prompt .= "\n   - IF the goal is met, you MUST say goodbye and append 'CONVERSATION_END'.";
        $prompt .= "\n   - DO NOT ask 'Anything else?' if the goal is met.";

        if ($turnsLeft === 0) {
            $prompt .= "\n\n[CRITICAL] This is the FINAL turn. Wrap up immediately, say goodbye, and append 'CONVERSATION_END'.";
        } elseif ($turnsLeft <= 2) {
            $prompt .= "\n\n[WARNING] The conversation is ending soon ({$turnsLeft} turns left). Guide the user to the conclusion.";
        }

        if (!empty($sc->custom_instruction)) {
            $prompt .= "\n\n[TEACHER INSTRUCTIONS]\n{$sc->custom_instruction}";
        }

        return $prompt;
    }

    /**
     * Mengambil history chat dengan format yang disesuaikan per provider
     */
    protected function getConversationHistory($sessionId, $provider = 'openai')
    {
        // Mengambil 20 pesan terakhir (10 putaran interaksi) agar konteks AI lebih panjang
        return ConversationMessage::where('session_id', $sessionId)
            ->orderBy('created_at', 'desc')
            ->take(20) 
            ->get()
            ->sortBy('created_at')
            ->values()
            ->map(function ($msg) use ($provider) {
                if ($provider === 'gemini') {
                    return [
                        'role' => $msg->sender === 'user' ? 'user' : 'model',
                        'parts' => [['text' => $msg->message_text]]
                    ];
                }
                
                // Format default OpenAI
                return [
                    'role' => $msg->sender === 'user' ? 'user' : 'assistant',
                    'content' => $msg->message_text
                ];
            })
            ->toArray();
    }

    protected function generateDemoReply($session, string $userMessage, int $turnsLeft): string
    {
        // Simple fallback logic untuk demo (sama seperti sebelumnya, dipersingkat di sini)
        $reply = "This is a local demo mode response. Let's pretend I answered your question.";
        if ($turnsLeft === 0) $reply .= " CONVERSATION_END";
        return $reply;
    }
}
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ConversationSpeech
{
    public function synthesize(string $text, string $gender, ?string $voice = null, float $speed = 1.0): ?string
    {
        if (config('conversation.kokoro.enabled')) {
            return $this->kokoro($text, $gender, $voice, $speed);
        }
        $key = config('services.google_tts.api_key');
        if (! config('conversation.tts_enabled') || ! $key) {
            return null;
        }
        try {
            $response = Http::withHeaders(['x-goog-api-key' => $key])->connectTimeout(2)->timeout(6)
                ->post('https://texttospeech.googleapis.com/v1/text:synthesize', [
                    'input' => ['text' => $text],
                    'voice' => ['languageCode' => 'en-US', 'name' => $gender === 'male' ? 'en-US-Neural2-J' : 'en-US-Neural2-F'],
                    'audioConfig' => ['audioEncoding' => 'MP3'],
                ]);
            $audio = $response->successful() ? $response->json('audioContent') : null;
            $binary = is_string($audio) ? base64_decode($audio, true) : false;
            if (! $binary) {
                Log::warning('CONVERSATION_TTS_FAILED', ['status' => $response->status()]);
                return null;
            }
            $path = 'audio/tts_'.Str::uuid().'.mp3';
            return Storage::disk('public')->put($path, $binary) ? $path : null;
        } catch (Throwable $e) {
            Log::warning('CONVERSATION_TTS_UNAVAILABLE', ['type' => get_class($e)]);
            return null;
        }
    }

    public function kokoro(string $text, string $gender, ?string $voice = null, float $speed = 1.0): ?string
    {
        $voice = in_array($voice, config('conversation.kokoro.voices', []), true) ? $voice : ($gender === 'male' ? 'am_michael' : 'af_heart');
        $speed = max(0.7, min(1.3, $speed));
        // Randomized private-to-session filename: avoid cross-student transcript sharing.
        try {
            $response = Http::connectTimeout(config('conversation.kokoro.connect_timeout', 10))
                ->timeout(config('conversation.kokoro.timeout', 30))
                ->post(rtrim(config('conversation.kokoro.url'), '/').'/audio/speech', [
                    'model' => 'kokoro', 'input' => $text, 'voice' => $voice,
                    'response_format' => 'mp3', 'speed' => $speed,
                ]);
            if (! $response->successful() || ! str_starts_with(strtolower($response->header('Content-Type') ?? ''), 'audio/') || strlen($response->body()) < 100) {
                return null;
            }
            $path = 'audio/tts_'.Str::uuid().'.mp3';
            return Storage::disk('public')->put($path, $response->body()) ? $path : null;
        } catch (Throwable $e) {
            Log::warning('KOKORO_TTS_UNAVAILABLE', [
                'type' => get_class($e),
                'message' => app()->environment('local')
                    ? $e->getMessage()
                    : 'Kokoro TTS request failed',
            ]);
            return null;
        }
    }
}

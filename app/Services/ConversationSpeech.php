<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ConversationSpeech
{
    public function synthesize(string $text, string $gender): ?string
    {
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
}

<?php

return [
    'providers' => array_values(array_filter(array_map('trim', explode(',', env('AI_PROVIDERS', 'lmstudio,gemini,openai,groq'))))),
    'demo' => env('DEMO_MODE', false),
    'timeout' => 12,
    'lmstudio_timeout' => max(3, min(30, (int) env('LMSTUDIO_TIMEOUT', 20))),
    // Includes every fallback attempt; leaves room for TTS within the 55s browser / 60s session deadlines.
    'request_budget' => 40,
    'connect_timeout' => 3,
    'cooldown' => 60,
    'max_message_chars' => 1500,
    'history_messages' => 12,
    'history_bytes' => 10000,
    'max_output_tokens' => (int) env('AI_MAX_OUTPUT_TOKENS', 300),
    'models' => [
        'lmstudio' => env('LMSTUDIO_MODEL', ''),
        'gemini' => env('GEMINI_MODEL', 'gemini-3.1-flash-lite'),
        'groq' => env('GROQ_MODEL', 'openai/gpt-oss-20b'),
        'openai' => env('OPENAI_MODEL', 'gpt-5.4-mini'),
    ],
    // Reasoning tokens also count towards the completion limit on Groq.
    'groq_max_output_tokens' => (int) env('GROQ_MAX_OUTPUT_TOKENS', 1024),
    'kokoro' => [
        'enabled' => env('KOKORO_ENABLED', false),
        'url' => env('KOKORO_BASE_URL', 'http://127.0.0.1:8880/v1'),
        'timeout' => max(2, min(60, (int) env('KOKORO_TIMEOUT', 30))),
        'connect_timeout' => max(1, min(15, (int) env('KOKORO_CONNECT_TIMEOUT', 10))),
        'voices' => ['am_michael','am_adam','am_fenrir','bm_george','bm_daniel','af_heart','af_bella','af_sarah','bf_emma','bf_isabella'],
    ],
    'tts_enabled'  => env('GOOGLE_TTS_ENABLED', true),
    'assessment_queue' => env('CONVERSATION_ASSESSMENT_QUEUE', 'database'),
    'assessment_max_bytes' => 24000,
];

<?php

return [
    'providers' => array_values(array_filter(array_map('trim', explode(',', env('AI_PROVIDERS', env('AI_PROVIDER', 'gemini').',groq,openai'))))),
    'demo' => env('DEMO_MODE', false),
    'timeout' => 12,
    'connect_timeout' => 3,
    'cooldown' => 60,
    'max_message_chars' => 1500,
    'history_messages' => 12,
    'history_bytes' => 10000,
    'max_output_tokens' => (int) env('AI_MAX_OUTPUT_TOKENS', 300),
    'models' => [
        'gemini' => env('GEMINI_MODEL', 'gemini-3.1-flash-lite'),
        'groq' => env('GROQ_MODEL', 'openai/gpt-oss-20b'),
        'openai' => env('OPENAI_MODEL', 'gpt-5.4-mini'),
    ],
    // Reasoning tokens also count towards the completion limit on Groq.
    'groq_max_output_tokens' => (int) env('GROQ_MAX_OUTPUT_TOKENS', 1024),
    'tts_enabled' => env('GOOGLE_TTS_ENABLED', true),
    'assessment_queue' => env('CONVERSATION_ASSESSMENT_QUEUE', 'database'),
    'assessment_max_bytes' => 24000,
];

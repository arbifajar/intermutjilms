<?php

namespace App\Console\Commands;

use App\Services\ConversationAi;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CheckConversation extends Command
{
    protected $signature = 'conversation:check {--probe : Send one tiny request to each configured provider (uses API tokens)}';
    protected $description = 'Check conversation configuration without exposing credentials; optionally test providers with a tiny prompt.';

    public function handle(ConversationAi $ai): int
    {
        $providers = array_values(array_unique(array_intersect(config('conversation.providers', []), ConversationAi::PROVIDERS)));
        $configured = [];
        $rows = [];
        foreach ($providers as $provider) {
            $ready = $ai->isConfigured($provider);
            $rows[] = [$provider, config("conversation.models.$provider"), $ready ? 'Configured' : 'Missing/invalid URL, model or key'];
            if ($ready) {
                $configured[] = $provider;
            }
        }
        $this->table(['Provider', 'Model', 'Configuration'], $rows);
        $schemaReady = Schema::hasColumn('conversation_messages', 'request_id')
            && Schema::hasColumn('user_moduls', 'completed_at')
            && Schema::hasColumn('conversation_sessions', 'assessment_status');
        $this->line('Database schema: '.($schemaReady ? 'ready' : 'migrations required'));
        $this->line('Demo mode: '.(config('conversation.demo') ? 'ON (scripted replies)' : 'OFF'));
        $this->line('Speech: browser STT/TTS; cloud TTS '.(config('conversation.tts_enabled') && filled(config('services.google_tts.api_key')) ? 'configured' : 'optional/not configured'));
        if (! $configured) {
            $this->error('No AI provider is configured. Set LM Studio URL/model or a cloud API key in .env, then run php artisan config:clear.');
            return self::FAILURE;
        }
        if (count($configured) < 2) {
            $this->warn('Only one provider is configured; automatic fallback needs a second configured provider.');
        }
        if (in_array('lmstudio', $configured, true) && blank(config('services.lmstudio.api_key'))) {
            $this->warn('LM Studio requests have no API token. Protect a public endpoint with server/proxy authentication.');
        }
        $successful = 0;
        if ($this->option('probe')) {
            $original = config('conversation.providers');
            try {
                foreach ($configured as $provider) {
                    config(['conversation.providers' => [$provider]]);
                    try {
                        $ai->generate([['role' => 'system', 'content' => 'Reply only OK.'], ['role' => 'user', 'content' => 'Connection check.']], 0, 64);
                        $this->info($provider.': response received');
                        $successful++;
                    } catch (Throwable $error) {
                        $this->warn($provider.': unavailable (check key, model, quota, network, or provider cooldown).');
                    }
                }
            } finally {
                config(['conversation.providers' => $original]);
            }
        }
        return $schemaReady && ! config('conversation.demo') && (! $this->option('probe') || $successful > 0) ? self::SUCCESS : self::FAILURE;
    }
}

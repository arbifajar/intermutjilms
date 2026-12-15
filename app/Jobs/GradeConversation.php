<?php

namespace App\Jobs;

use App\Models\ConversationSession;
use App\Services\ConversationAi;
use App\Services\ConversationAssessment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use RuntimeException;
use Throwable;

class GradeConversation implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 55;
    public int $uniqueFor = 600;

    public function __construct(public int $sessionId) {}

    public function uniqueId(): string
    {
        return (string) $this->sessionId;
    }

    public function backoff(): array
    {
        return [60, 180];
    }

    public function handle(ConversationAssessment $assessment, ConversationAi $ai): void
    {
        $lock = Cache::lock('conversation:grade:'.$this->sessionId, 60);
        if (! $lock->get()) {
            $this->release(60);
            return;
        }
        try {
            $session = ConversationSession::find($this->sessionId);
            if (! $session || $session->status !== 'completed' || $session->assessment_status === 'graded') {
                return;
            }
            try {
                $result = $assessment->assess($session, $ai);
                $session->update(['assessment_status' => 'graded', 'assessment' => $result, 'graded_at' => now(), 'graded_by' => null]);
            } catch (Throwable $error) {
                // No zero grade, transcript, provider body or credential goes into failed_jobs.
                $session->update(['assessment_status' => 'needs_review']);
                throw new RuntimeException('Conversation assessment unavailable; teacher review or retry required.');
            }
        } finally {
            $lock->release();
        }
    }
}

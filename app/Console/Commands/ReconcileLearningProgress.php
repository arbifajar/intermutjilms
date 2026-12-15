<?php

namespace App\Console\Commands;

use App\Services\LegacyProgressReconciler;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;

class ReconcileLearningProgress extends Command
{
    protected $signature = 'lms:reconcile-progress {--before= : Historical cutoff in ISO datetime} {--apply : Persist verified completion; defaults to dry run}';
    protected $description = 'Verify historical learning progress from complete answer sets and completed conversation transcripts.';

    public function handle(LegacyProgressReconciler $reconciler): int
    {
        if (! $this->option('before')) {
            $this->error('Provide --before with the backup/cutover timestamp. No data was changed.');
            return self::FAILURE;
        }
        try {
            $before = CarbonImmutable::parse($this->option('before'));
        } catch (\Throwable $error) {
            $this->error('Invalid cutoff datetime.');
            return self::FAILURE;
        }
        if ($before->isFuture()) {
            $this->error('Cutoff cannot be in the future.');
            return self::FAILURE;
        }
        $counts = $reconciler->run($before, (bool) $this->option('apply'));
        $this->info($this->option('apply') ? 'Verified progress applied. Historical rows preserved.' : 'Dry run only. No changes persisted.');
        $this->table(['Metric', 'Count'], collect($counts)->map(fn ($count, $name) => [$name, $count])->values()->all());
        return self::SUCCESS;
    }
}

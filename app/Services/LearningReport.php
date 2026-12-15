<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\ConversationScenario;
use App\Models\ConversationSession;
use App\Models\Module;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class LearningReport
{
    public function maximum(Question $question): float
    {
        if ((int) $question->type === 2) {
            return max(0, (float) $question->point_essay);
        }
        return max([0, ...collect(['a', 'b', 'c', 'd', 'e'])
            ->filter(fn ($option) => filled($question->{'option_'.$option}))
            ->map(fn ($option) => (float) $question->{'point_'.$option})->all()]);
    }

    public function answers(User $student, Collection $questions): Collection
    {
        return Answer::where('user_id', $student->id)->whereIn('questions_id', $questions->pluck('id'))
            ->orderBy('id')->get()->keyBy('questions_id');
    }

    public function test(User $student, string $type, Model $test): array
    {
        $questions = $test->questions;
        $complete = app(LearningProgress::class)->attempt($student, $type, $test->id)?->completed_at !== null;
        $answers = $this->answers($student, $questions);
        $maximum = $questions->sum(fn ($q) => $this->maximum($q));
        $ready = $complete && $questions->isNotEmpty() && $maximum > 0;
        $points = 0;
        foreach ($questions as $q) {
            $answer = $answers->get($q->id);
            if (! $answer || ((int) $q->type === 2 && (! $answer->graded_at || $answer->user_points === null))) {
                $ready = false;
                continue;
            }
            if ((int) $q->type === 2) {
                $points += max(0, min($this->maximum($q), (float) $answer->user_points));
            } elseif (in_array($answer->user_answers, ['a', 'b', 'c', 'd', 'e'], true) && filled($q->{'option_'.$answer->user_answers})) {
                $points += max(0, min($this->maximum($q), (float) $q->{'point_'.$answer->user_answers}));
            } else {
                $ready = false;
            }
        }
        return ['score' => $ready ? round(100 * $points / $maximum, 2) : null,
            'complete' => $complete, 'maximum' => $maximum, 'points' => $ready ? $points : null,
            'status' => ! $complete ? 'Belum selesai' : ($ready ? 'Dinilai' : 'Menunggu penilaian / konfigurasi soal')];
    }

    public function stage(User $student, string $type, Collection $tests): array
    {
        $results = $tests->map(fn ($test) => $this->test($student, $type, $test));
        $complete = $results->isNotEmpty() && $results->every(fn ($r) => $r['complete']);
        $ready = $complete && $results->every(fn ($r) => $r['score'] !== null);
        return ['complete' => $complete, 'score' => $ready ? round(100 * $results->sum('points') / $results->sum('maximum'), 2) : null];
    }

    public function module(User $student, Module $module): array
    {
        $complete = $student->completed_modules()->where('modules.id', $module->id)->exists();
        if ((int) $module->content === 3) {
            $scenarioId = ConversationScenario::where('module_id', $module->id)->oldest('id')->value('id');
            $session = ConversationSession::where('scenario_id', $scenarioId)->where('user_id', $student->id)
                ->where('status', 'completed')->latest('id')->first();
            $score = $complete && $session?->assessment_status === 'graded' ? data_get($session->assessment, 'score') : null;
            return ['title' => $module->title, 'complete' => $complete, 'score' => $score, 'pre' => null, 'post' => null,
                'session' => $session, 'status' => ! $complete ? 'Belum selesai' : ($score !== null ? 'Dinilai' : 'Menunggu penilaian percakapan')];
        }
        $pre = $this->stage($student, 'pretest', $module->pretests);
        $post = $this->stage($student, 'posttest', $module->posttests);
        $score = $complete && $pre['score'] !== null && $post['score'] !== null ? round(($pre['score'] + $post['score']) / 2, 2) : null;
        return ['title' => $module->title, 'complete' => $complete, 'score' => $score, 'pre' => $pre['score'], 'post' => $post['score'],
            'session' => null, 'status' => ! $complete ? 'Belum selesai' : ($score !== null ? 'Dinilai' : 'Menunggu penilaian / konfigurasi soal')];
    }

    public function subject(User $student, Subject $subject): array
    {
        $modules = $subject->modules->map(fn ($module) => $this->module($student, $module));
        $exam = $subject->exam ? $this->test($student, 'exam', $subject->exam) : ['score' => null, 'complete' => false, 'status' => 'Ujian belum tersedia'];
        $complete = $modules->isNotEmpty() && $modules->every(fn ($r) => $r['complete']) && $exam['complete'];
        $ready = $complete && $modules->every(fn ($r) => $r['score'] !== null) && $exam['score'] !== null;
        return ['modules' => $modules, 'exam' => $exam, 'complete' => $complete, 'ready' => $ready,
            'score' => $ready ? round(($modules->sum('score') + $exam['score']) / ($modules->count() + 1), 2) : null];
    }
}

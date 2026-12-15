<?php

namespace App\Services;

use App\Models\Answer;
use App\Models\ConversationScenario;
use App\Models\ConversationSession;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\Module;
use App\Models\Posttest;
use App\Models\Pretest;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserExam;
use App\Models\UserModul;
use Illuminate\Database\Eloquent\Model;

class LearningProgress
{
    public function authorizeSubject(User $student, int $subjectId): Subject
    {
        abort_unless((int) $student->access_id === 3, 403);
        $subject = Subject::findOrFail($subjectId);
        $schoolId = app(SchoolAccess::class)->schoolId($student);
        abort_unless(Enrollment::where('school_id', $schoolId)->where('subject_id', $subjectId)->exists(), 403);
        return $subject;
    }

    public function authorizeModule(User $student, Module $module, string $step = 'pre'): void
    {
        $this->authorizeSubject($student, (int) $module->subjects_id);
        $previous = Module::where('subjects_id', $module->subjects_id)
            ->where(fn ($q) => $q->where('order_id', '<', $module->order_id)
                ->orWhere(fn ($same) => $same->where('order_id', $module->order_id)->where('id', '<', $module->id)))
            ->pluck('id');
        $completed = $student->completed_modules()->pluck('modules.id');
        abort_if($previous->diff($completed)->isNotEmpty(), 403, 'Selesaikan modul sebelumnya terlebih dahulu.');
        if ((int) $module->content === 3) {
            return;
        }
        if (in_array($step, ['content', 'post'], true)) {
            abort_unless($this->testsCompleted($student, $module, 'pretest'), 403, 'Selesaikan seluruh pretest terlebih dahulu.');
        }
        if ($step === 'post') {
            abort_unless($this->moduleRecord($student, $module)?->content_completed_at, 403, 'Selesaikan materi inti terlebih dahulu.');
        }
    }

    public function moduleRecord(User $student, Module $module): ?UserModul
    {
        return UserModul::where('user_id', $student->id)->where('module_id', $module->id)->latest('id')->first();
    }

    public function testsCompleted(User $student, Module $module, string $type): bool
    {
        $tests = $type === 'pretest' ? $module->pretests : $module->posttests;
        if ($tests->isEmpty()) {
            return false; // An unconfigured module must not silently bypass its assessments.
        }
        $done = UserExam::where('user_id', $student->id)->whereNotNull('completed_at')->pluck($type.'_id');
        return $tests->pluck('id')->diff($done)->isEmpty();
    }

    public function test(string $type, int $id): Model
    {
        return match ($type) {
            'pretest' => Pretest::findOrFail($id),
            'posttest' => Posttest::findOrFail($id),
            'exam' => Exam::findOrFail($id),
            default => abort(404),
        };
    }

    public function authorizeTest(User $student, string $type, Model $test): void
    {
        if ($type === 'exam') {
            $subject = $this->authorizeSubject($student, (int) $test->subject_id);
            abort_unless($this->modulesCompleted($student, $subject), 403, 'Selesaikan seluruh modul sebelum ujian akhir.');
        } else {
            $module = $test->module;
            abort_unless($module && (int) $module->content !== 3, 404);
            $this->authorizeModule($student, $module, $type === 'posttest' ? 'post' : 'pre');
        }
    }

    public function attempt(User $student, string $type, int $testId): ?UserExam
    {
        return UserExam::where('user_id', $student->id)->where($type.'_id', $testId)->latest('id')->first();
    }

    public function modulesCompleted(User $student, Subject $subject): bool
    {
        $ids = $subject->modules()->pluck('modules.id');
        return $ids->isNotEmpty() && $ids->diff($student->completed_modules()->pluck('modules.id'))->isEmpty();
    }

    public function subjectCompleted(User $student, Subject $subject): bool
    {
        return $subject->exam && $this->modulesCompleted($student, $subject)
            && $this->attempt($student, 'exam', $subject->exam->id)?->completed_at !== null;
    }

    public function completeContent(User $student, Module $module): void
    {
        $this->authorizeModule($student, $module, 'content');
        abort_unless(in_array((int) $module->content, [1, 2], true), 422);
        $hasMaterial = (int) $module->content === 1 ? $module->contents()->exists() : $module->videos()->exists();
        abort_unless($hasMaterial, 422, 'Materi modul belum tersedia.');
        if ((int) $module->content === 2) {
            abort_unless(app(YoutubeVideo::class)->embedUrl($module->videos()->first()->link), 422, 'Tautan video belum valid.');
        }
        $record = $this->moduleRecord($student, $module) ?? UserModul::create(['user_id' => $student->id, 'module_id' => $module->id, 'date' => now()->toDateString()]);
        if (! $record->content_completed_at) {
            $record->update(['content_completed_at' => now()]);
        }
    }

    public function completeModuleIfReady(User $student, Module $module): bool
    {
        if ((int) $module->content === 3) {
            $scenario = ConversationScenario::where('module_id', $module->id)->oldest('id')->first();
            $ready = $scenario && ConversationSession::where('scenario_id', $scenario->id)->where('user_id', $student->id)->where('status', 'completed')->exists();
        } else {
            $ready = $this->testsCompleted($student, $module, 'pretest') && $this->testsCompleted($student, $module, 'posttest')
                && $this->moduleRecord($student, $module)?->content_completed_at;
        }
        if ($ready) {
            $record = $this->moduleRecord($student, $module) ?? UserModul::create(['user_id' => $student->id, 'module_id' => $module->id, 'date' => now()->toDateString()]);
            if (! $record->completed_at) {
                $record->update(['completed_at' => now()]);
            }
        }
        return (bool) $ready;
    }

    public function allQuestionsAnswered(User $student, Model $test): bool
    {
        $questions = $test->questions()->get();
        if ($questions->isEmpty()) {
            return false;
        }
        $answers = Answer::where('user_id', $student->id)->whereIn('questions_id', $questions->pluck('id'))->orderBy('id')->get()->keyBy('questions_id');
        return $questions->every(function ($question) use ($answers) {
            $answer = $answers->get($question->id);
            if (! $answer) {
                return false;
            }
            if ((int) $question->type === 2) {
                return trim((string) $answer->essay_answer) !== '';
            }
            return in_array($answer->user_answers, ['a', 'b', 'c', 'd', 'e'], true)
                && filled($question->{'option_'.$answer->user_answers});
        });
    }
}

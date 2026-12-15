<?php

namespace App\Services;

use App\Models\ConversationScenario;
use App\Models\ConversationSession;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserExam;
use App\Models\UserModul;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LegacyProgressReconciler
{
    public function run(CarbonImmutable $before, bool $apply): array
    {
        $counts = ['tests_verified' => 0, 'modules_verified' => 0, 'answers_scored' => 0];
        DB::beginTransaction();
        try {
            User::where('access_id', 3)->with('profile.school')->chunkById(100, function ($students) use ($before, &$counts) {
                foreach ($students as $student) {
                    $school = $student->profile?->school;
                    if (! $school) {
                        continue;
                    }
                    $subjects = Subject::with(['modules.pretests.questions', 'modules.posttests.questions', 'exam.questions'])
                        ->whereHas('enrollments', fn ($q) => $q->where('school_id', $school->id))->get();
                    foreach ($subjects as $subject) {
                        foreach ($subject->modules as $module) {
                            $ready = false;
                            if ((int) $module->content === 3) {
                                $scenario = ConversationScenario::where('module_id', $module->id)->oldest('id')->value('id');
                                $ready = ConversationSession::where('scenario_id', $scenario)->where('user_id', $student->id)
                                    ->where('status', 'completed')->where('updated_at', '<=', $before)
                                    ->whereHas('messages', fn ($q) => $q->where('sender', 'user'))->exists();
                            } else {
                                $ready = $module->pretests->isNotEmpty() && $module->posttests->isNotEmpty();
                                foreach (['pretest' => $module->pretests, 'posttest' => $module->posttests] as $type => $tests) {
                                    foreach ($tests as $test) {
                                        $verified = $this->verifyTest($student, $type, $test, $before, $counts);
                                        $ready = $ready && $verified;
                                    }
                                }
                            }
                            if ($ready) {
                                $record = UserModul::where('user_id', $student->id)->where('module_id', $module->id)->latest('id')->first()
                                    ?? new UserModul(['user_id' => $student->id, 'module_id' => $module->id, 'date' => $before->toDateString()]);
                                if (! $record->completed_at) {
                                    // Complete pre/post answer sets are indirect historical evidence of the material stage.
                                    $record->completed_at = $before;
                                    if ((int) $module->content !== 3) {
                                        $record->content_completed_at ??= $before;
                                    }
                                    $record->save();
                                    $counts['modules_verified']++;
                                }
                            }
                        }
                        if ($subject->exam) {
                            $this->verifyTest($student, 'exam', $subject->exam, $before, $counts);
                        }
                    }
                }
            });
            $apply ? DB::commit() : DB::rollBack();
        } catch (\Throwable $error) {
            DB::rollBack();
            throw $error;
        }
        return $counts;
    }

    private function verifyTest(User $student, string $type, Model $test, CarbonImmutable $before, array &$counts): bool
    {
        $questions = $test->questions;
        $reports = app(LearningReport::class);
        $answers = $reports->answers($student, $questions);
        if ($questions->isEmpty()) {
            return false;
        }
        foreach ($questions as $q) {
            $answer = $answers->get($q->id);
            if (! $answer || ($answer->created_at && $answer->created_at->gt($before)) || ($answer->updated_at && $answer->updated_at->gt($before))) {
                return false;
            }
            if ((int) $q->type === 2) {
                if (trim((string) $answer->essay_answer) === '') {
                    return false;
                }
            } elseif (! in_array($answer->user_answers, ['a', 'b', 'c', 'd', 'e'], true) || blank($q->{'option_'.$answer->user_answers})) {
                return false;
            }
        }
        foreach ($questions as $q) {
            $answer = $answers->get($q->id);
            if ((int) $q->type !== 2 && ! $answer->graded_at) {
                $answer->timestamps = false;
                $answer->forceFill(['user_points' => max(0, min($reports->maximum($q), (float) $q->{'point_'.$answer->user_answers})),
                    'graded_at' => now(), 'graded_by' => null])->save();
                $counts['answers_scored']++;
            }
        }
        $attempt = app(LearningProgress::class)->attempt($student, $type, $test->id)
            ?? new UserExam(['user_id' => $student->id, $type.'_id' => $test->id, 'date' => $before->toDateString()]);
        if (! $attempt->completed_at) {
            $attempt->completed_at = $before;
            $attempt->save();
            $counts['tests_verified']++;
        }
        return true;
    }
}

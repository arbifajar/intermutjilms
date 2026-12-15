<?php

namespace App\Http\Controllers;

use App\Models\ConversationScenario;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\Subject;
use App\Models\UserExam;
use App\Models\UserModul;
use App\Services\LearningProgress;
use Illuminate\Http\Request;

class StudentAreaController extends Controller
{
    public function subject(Request $request)
    {
        $user = $request->user();
        $schoolId = app(\App\Services\SchoolAccess::class)->schoolId($user);
        $completedModules = $user->completed_modules()->pluck('modules.id');
        $completedExams = $user->completed_exams()->pluck('exams.id');
        $subjects = Subject::with(['modules', 'exam'])->whereIn('id', Enrollment::where('school_id', $schoolId)->select('subject_id'))->get();
        foreach ($subjects as $subject) {
            $previousCompleted = true;
            $completedCount = 0;
            foreach ($subject->modules as $module) {
                $done = $completedModules->contains($module->id);
                $module->status = $done ? 'completed' : ($previousCompleted ? 'active' : 'locked');
                $module->status_label = $done ? 'Selesai' : ($previousCompleted ? 'Tersedia' : 'Terkunci');
                $module->status_color = $done ? 'success' : ($previousCompleted ? 'warning' : 'secondary');
                $module->is_accessible = $previousCompleted;
                $completedCount += (int) $done;
                $previousCompleted = $previousCompleted && $done;
            }
            $total = $subject->modules->count();
            if ($subject->exam) {
                $done = $completedExams->contains($subject->exam->id);
                $accessible = $total > 0 && $completedCount === $total;
                $subject->exam->status_label = $done ? 'Selesai' : ($accessible ? 'Siap dikerjakan' : 'Selesaikan seluruh modul');
                $subject->exam->is_accessible = $accessible;
                $subject->exam->btn_class = $done ? 'btn-success' : 'btn-primary';
            }
            $subject->progress_percent = $total ? round(100 * $completedCount / $total) : 0;
        }
        return view('student.subject', compact('subjects'));
    }

    public function module(Request $request, $id, $step = 'pre')
    {
        $module = Module::with(['subject', 'pretests.questions', 'posttests.questions'])->findOrFail($id);
        $progress = app(LearningProgress::class);
        $progress->authorizeModule($request->user(), $module, $step);
        $scenario = null;
        if ((int) $module->content === 3) {
            $scenario = ConversationScenario::with('avatar')->where('module_id', $module->id)->oldest('id')->firstOrFail();
        }
        UserModul::firstOrCreate(['user_id' => $request->user()->id, 'module_id' => $module->id], ['date' => now()->toDateString()]);
        $completedTests = UserExam::where('user_id', $request->user()->id)->whereNotNull('completed_at')->get();
        return view('student.module', [
            'module' => $module, 'scenario' => $scenario, 'step' => $step,
            'preDone' => $progress->testsCompleted($request->user(), $module, 'pretest'),
            'postDone' => $progress->testsCompleted($request->user(), $module, 'posttest'),
            'contentDone' => (bool) $progress->moduleRecord($request->user(), $module)?->content_completed_at,
            'completedPretests' => $completedTests->pluck('pretest_id'),
            'completedPosttests' => $completedTests->pluck('posttest_id'),
        ]);
    }

    public function completeContent(Request $request, $id, LearningProgress $progress)
    {
        $module = Module::findOrFail($id);
        $progress->completeContent($request->user(), $module);
        return redirect()->route('module.step', ['id' => $module->id, 'step' => 'post'])->with('message', 'Materi inti selesai. Lanjutkan ke posttest.');
    }
}

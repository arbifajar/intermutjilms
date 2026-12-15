<?php

namespace App\Http\Controllers;

use App\Exports\ItemAnalysisExport;
use App\Jobs\GradeConversation;
use App\Models\Answer;
use App\Models\ConversationSession;
use App\Models\Exam;
use App\Models\Module;
use App\Models\User;
use App\Services\LearningProgress;
use App\Services\LearningReport;
use App\Services\SchoolAccess;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class AssesmentController extends Controller
{
    public function index(Request $request, SchoolAccess $access)
    {
        $subjects = $access->subjects($request->user())->paginate(10);
        return view('assesment.index', compact('subjects'));
    }

    public function subject(Request $request, int $id, SchoolAccess $access)
    {
        $subject = $access->subjects($request->user())->with('exam')->findOrFail($id);
        $modules = $subject->modules()->paginate(10);
        return view('assesment.subject', compact('subject', 'modules'));
    }

    private function context(Request $request, string $type, int $id): array
    {
        $context = match ($type) {
            'module' => Module::with(['pretests.questions', 'posttests.questions'])->findOrFail($id),
            'exam' => Exam::with('questions')->findOrFail($id),
            default => abort(404),
        };
        $subjectId = $type === 'module' ? $context->subjects_id : $context->subject_id;
        $subject = app(SchoolAccess::class)->subjects($request->user())->findOrFail($subjectId);
        $questions = collect();
        if ($type === 'module') {
            foreach (['pretests' => 'PRE', 'posttests' => 'POST'] as $relation => $label) {
                foreach ($context->$relation as $test) {
                    foreach ($test->questions as $question) {
                        $question->label_type = $label;
                        $questions->push($question);
                    }
                }
            }
        } else {
            $questions = $context->questions;
            $questions->each(fn ($q) => $q->label_type = 'EXAM');
        }
        return [$subject, $context, $questions];
    }

    private function students(Request $request, int $subjectId)
    {
        $access = app(SchoolAccess::class);
        $schools = $access->schools($request->user())->whereHas('enrollments', fn ($q) => $q->where('subject_id', $subjectId));
        if ($request->filled('school_id')) {
            $schools->where('schools.id', $request->integer('school_id'));
            abort_unless((clone $schools)->exists(), 403);
        }
        return $access->students($request->user())->with('profile.school')
            ->whereHas('profile', fn ($q) => $q->whereIn('school_id', $schools->select('schools.id')));
    }

    public function scoreboard(Request $request, string $type, int $id, LearningReport $reports, SchoolAccess $access)
    {
        [$subject, $context] = $this->context($request, $type, $id);
        $contextTitle = $context->title;
        $schools = $access->schools($request->user())->whereHas('enrollments', fn ($q) => $q->where('subject_id', $subject->id))->get();
        $studentsRaw = $this->students($request, $subject->id)->paginate(20);
        foreach ($studentsRaw as $student) {
            $result = $type === 'module' ? $reports->module($student, $context) : $reports->test($student, 'exam', $context);
            $student->calculated_score = $result['score'];
            $student->result_status = $result['status'];
        }
        $scores = $studentsRaw->getCollection()->pluck('calculated_score')->filter(fn ($value) => $value !== null);
        $analytics = ['average' => $scores->avg() ?? 0, 'max' => $scores->max() ?? 0, 'min' => $scores->min() ?? 0, 'count' => $scores->count()];
        return view('assesment.scoreboard', compact('studentsRaw', 'schools', 'contextTitle', 'type', 'id', 'analytics'));
    }

    public function studentDetail(Request $request, string $type, int $contextId, int $studentId, SchoolAccess $access, LearningReport $reports)
    {
        [$subject, $context, $questions] = $this->context($request, $type, $contextId);
        $student = $access->authorizeStudent($request->user(), $studentId, $subject->id);
        $title = $context->title;
        $answers = $reports->answers($student, $questions);
        $session = $type === 'module' && (int) $context->content === 3 ? $reports->module($student, $context)['session'] : null;
        $session?->load('messages');
        return view('assesment.result_detail', compact('student', 'questions', 'answers', 'title', 'session'));
    }

    public function gradeAnswer(Request $request, int $id, LearningProgress $progress, LearningReport $reports, SchoolAccess $access)
    {
        $answer = Answer::with('question')->findOrFail($id);
        $question = $answer->question;
        abort_unless($question && (int) $question->type === 2, 422);
        $type = $question->exam_id ? 'exam' : ($question->pretest_id ? 'pretest' : 'posttest');
        $test = $progress->test($type, (int) $question->{$type.'_id'});
        $subjectId = $type === 'exam' ? $test->subject_id : $test->module?->subjects_id;
        abort_unless($subjectId, 404);
        $student = $access->authorizeStudent($request->user(), $answer->user_id, $subjectId);
        abort_unless($progress->attempt($student, $type, $test->id)?->completed_at, 422, 'Tes belum diselesaikan.');
        abort_unless(Answer::where('user_id', $student->id)->where('questions_id', $question->id)->latest('id')->value('id') === $answer->id, 409);
        $data = $request->validate(['score' => ['required', 'integer', 'min:0', 'max:'.$reports->maximum($question)]]);
        $answer->forceFill(['user_points' => $data['score'], 'graded_by' => $request->user()->id, 'graded_at' => now()])->save();
        return back()->with('success', 'Nilai esai disimpan.');
    }

    private function authorizedSession(Request $request, int $id): ConversationSession
    {
        $session = ConversationSession::with('scenario')->findOrFail($id);
        $module = Module::findOrFail($session->scenario?->module_id);
        app(SchoolAccess::class)->authorizeStudent($request->user(), $session->user_id, $module->subjects_id);
        abort_unless($session->status === 'completed', 422);
        return $session;
    }

    public function gradeConversation(Request $request, int $id)
    {
        $session = $this->authorizedSession($request, $id);
        $data = $request->validate(['score' => 'required|numeric|min:0|max:100', 'feedback' => 'required|string|max:2000']);
        $lock = Cache::lock('conversation:grade:'.$id, 60);
        abort_unless($lock->get(), 409, 'Penilaian sedang diproses. Coba lagi.');
        try {
            $session->update(['assessment_status' => 'graded', 'assessment' => ['score' => (float) $data['score'], 'feedback' => $data['feedback'], 'source' => 'teacher'],
                'graded_by' => $request->user()->id, 'graded_at' => now()]);
        } finally {
            $lock->release();
        }
        return back()->with('success', 'Nilai percakapan disimpan.');
    }

    public function retryConversation(Request $request, int $id)
    {
        $session = $this->authorizedSession($request, $id);
        abort_if($session->assessment_status === 'graded', 409, 'Percakapan sudah dinilai.');
        GradeConversation::dispatch($session->id)->onConnection(config('conversation.assessment_queue'));
        return back()->with('success', 'Penilaian AI dimasukkan ke antrean.');
    }

    public function exportSubjectCertificate(Request $request, int $subjectId, int $studentId, SchoolAccess $access, LearningReport $reports)
    {
        $subject = $access->subjects($request->user())->findOrFail($subjectId);
        $student = $access->authorizeStudent($request->user(), $studentId, $subjectId);
        $report = $reports->subject($student, $subject);
        abort_unless($report['ready'], 403, 'Pembelajaran atau penilaian belum selesai.');
        $kind = 'certificate';
        return Pdf::loadView('exports.learning_document', compact('student', 'subject', 'report', 'kind'))
            ->setPaper('a4', 'landscape')->download('certificate-'.$subjectId.'-'.$studentId.'.pdf');
    }

    public function exportModuleReport(Request $request, int $moduleId, int $studentId, SchoolAccess $access, LearningReport $reports)
    {
        [$subject, $module] = $this->context($request, 'module', $moduleId);
        $student = $access->authorizeStudent($request->user(), $studentId, $subject->id);
        $result = $reports->module($student, $module);
        abort_unless($result['score'] !== null, 403, 'Pembelajaran atau penilaian belum selesai.');
        $report = ['modules' => [$result], 'score' => $result['score']];
        $kind = 'report';
        return Pdf::loadView('exports.learning_document', compact('student', 'subject', 'report', 'kind'))
            ->download('module-report-'.$moduleId.'-'.$studentId.'.pdf');
    }

    public function exportItemAnalysis(Request $request, string $type, int $contextId, LearningReport $reports)
    {
        [$subject, $context, $questions] = $this->context($request, $type, $contextId);
        abort_if($questions->isEmpty(), 422, 'Tidak ada soal untuk dianalisis.');
        $analytics = $questions->mapWithKeys(fn ($q) => [$q->id => ['total_score' => 0, 'total_attempts' => 0]])->all();
        $students = [];
        foreach ($this->students($request, $subject->id)->get() as $student) {
            $answers = $reports->answers($student, $questions);
            $scores = [];
            foreach ($questions as $q) {
                $answer = $answers->get($q->id);
                $score = $answer?->graded_at ? $answer->user_points : null;
                $scores[$q->id] = $score;
                if ($score !== null && $reports->maximum($q) > 0) {
                    $analytics[$q->id]['total_score'] += 100 * $score / $reports->maximum($q);
                    $analytics[$q->id]['total_attempts']++;
                }
            }
            $result = $type === 'module' ? $reports->module($student, $context) : $reports->test($student, 'exam', $context);
            $students[] = ['name' => $student->name, 'school' => $student->profile?->school?->name, 'scores' => $scores, 'score' => $result['score']];
        }
        return Excel::download(new ItemAnalysisExport(['context' => $context->title, 'questions' => $questions, 'students' => $students, 'analytics' => $analytics]), 'analysis-'.$type.'-'.$contextId.'.xlsx');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Services\LearningProgress;
use App\Services\LearningReport;
use App\Services\SchoolAccess;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class StudentResultController extends Controller
{
    public function index(Request $request, LearningReport $reports, SchoolAccess $access)
    {
        $student = $request->user();
        $schoolId = $access->schoolId($student);
        $subjects = Subject::with(['modules.pretests.questions', 'modules.posttests.questions', 'exam.questions'])
            ->whereHas('enrollments', fn ($q) => $q->where('school_id', $schoolId))->get();
        foreach ($subjects as $subject) {
            $subject->report = $reports->subject($student, $subject);
        }
        return view('student.result', compact('subjects'));
    }

    public function certificate(Request $request, LearningReport $reports, SchoolAccess $access)
    {
        return $this->index($request, $reports, $access);
    }

    public function download(Request $request, int $id, LearningProgress $progress, LearningReport $reports)
    {
        return $this->document($request, $id, $progress, $reports, 'certificate');
    }

    public function report(Request $request, int $id, LearningProgress $progress, LearningReport $reports)
    {
        return $this->document($request, $id, $progress, $reports, 'report');
    }

    private function document(Request $request, int $id, LearningProgress $progress, LearningReport $reports, string $kind)
    {
        $student = $request->user();
        $subject = $progress->authorizeSubject($student, $id);
        $report = $reports->subject($student, $subject);
        abort_unless($report['ready'], 403, 'Selesaikan seluruh pembelajaran dan tunggu penilaian guru.');
        return Pdf::loadView('exports.learning_document', compact('student', 'subject', 'report', 'kind'))
            ->setPaper('a4', $kind === 'certificate' ? 'landscape' : 'portrait')
            ->download($kind.'-'.$subject->id.'-'.$student->id.'.pdf');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Exam;
use App\Services\SchoolAccess;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, SchoolAccess $access)
    {
        $actor = $request->user();
        $schools = $access->schools($actor)->get();
        $totalSchools = $schools->count();
        $students = $access->students($actor);
        $totalStudents = (clone $students)->count();
        $subjects = $access->subjects($actor);
        $totalSubjects = (clone $subjects)->count();
        $totalExams = Exam::whereIn('subject_id', $subjects->select('subjects.id'))->count();
        $averagePoints = Answer::whereIn('user_id', $students->select('users.id'))->whereNotNull('graded_at')->avg('user_points') ?? 0;
        foreach ($schools as $school) {
            $school->student_count = $access->students($actor)->whereHas('profile', fn ($q) => $q->where('school_id', $school->id))->count();
        }
        return view('dashboard.index', compact('totalSchools', 'totalStudents', 'totalSubjects', 'totalExams', 'averagePoints', 'schools'));
    }
}

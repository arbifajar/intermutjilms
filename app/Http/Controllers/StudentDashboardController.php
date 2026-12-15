<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\UserModul;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $schoolId = app(\App\Services\SchoolAccess::class)->schoolId($user);
        $quotes = NinjarestapiController::getRandomQuotes()->getData();
        // dd($quotes->quote);
        // 1. Statistik Ringkas
        // Total Mapel yang diikuti (Enrollment sekolahnya)
        $totalSubjects = Enrollment::where('school_id', $schoolId)->count();
        
        // Modul yang sudah diselesaikan (diakses)
        $completedModules = $user->completed_modules()->distinct()->count('modules.id');

        // Rata-rata Nilai Pribadi (Dari tabel Answer)
        // Logic sederhana: Total Poin / Total Soal yang dijawab
        // Idealnya ada tabel khusus 'UserScores' untuk performa, tapi kita hitung manual dulu
        $myAverageScore = Answer::where('user_id', $user->id)->whereNotNull('graded_at')->avg('user_points') ?? 0;

        // 2. Continue Learning (Ambil modul terakhir yang diakses)
        $lastAccessedModule = UserModul::with(['module.subject'])->whereHas('module.subject.enrollments', fn ($q) => $q->where('school_id', $schoolId))
                                ->where('user_id', $user->id)
                                ->orderBy('updated_at', 'desc')
                                ->first();

        // 3. Daftar Mata Pelajaran (Limit 3 untuk widget)
        $mySubjects = \App\Models\Subject::whereHas('enrollments', function($q) use ($schoolId) {
            $q->where('school_id', $schoolId);
        })->take(3)->get();

        return view('student.dashboard', compact(
            'user', 
            'totalSubjects', 
            'completedModules', 
            'myAverageScore', 
            'lastAccessedModule',
            'mySubjects',
            'quotes'
        ));
    }
}
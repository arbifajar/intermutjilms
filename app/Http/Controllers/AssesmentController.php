<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\Module;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // Tambahkan ini di atas
use Maatwebsite\Excel\Facades\Excel; // Tambahkan ini
use App\Exports\ItemAnalysisExport; // Kita buat nanti

class AssesmentController extends Controller
{
    public function index() {
        $subjects = Subject::paginate(10);
        return view('assesment.index', compact('subjects'));
    }

    public function subject($id) {
        $subject = Subject::with(['modules', 'exam'])->findOrFail($id);
        $modules = $subject->modules()->paginate(10);
        return view('assesment.subject', compact('subject', 'modules'));
    }

    // METHOD BARU: Menangani Scoreboard untuk Module maupun Exam
    public function scoreboard(Request $request, $type, $id) {
        // 1. Tentukan Context (Module atau Exam)
        $contextTitle = "";
        $subjectId = null;
        $questionIds = [];

        if ($type == 'module') {
            $context = Module::findOrFail($id);
            $contextTitle = "Module: " . $context->title;
            $subjectId = $context->subjects_id;
            
            // Ambil ID soal dari pretest & posttest di modul ini
            $pretestIds = $context->pretests->pluck('id');
            $posttestIds = $context->posttests->pluck('id');
            $questionIds = Question::whereIn('pretest_id', $pretestIds)
                                   ->orWhereIn('posttest_id', $posttestIds)
                                   ->pluck('id');

        } elseif ($type == 'exam') {
            $context = Exam::findOrFail($id);
            $contextTitle = "Final Exam: " . $context->title;
            $subjectId = $context->subject_id;
            $questionIds = $context->questions->pluck('id');
        }

        // 2. Filter Sekolah & Ambil Siswa
        $schools = School::whereHas('enrollments', function($q) use($subjectId){
            $q->where('subject_id', $subjectId);
        })->get();

        $query = User::where('access_id', '3') // Siswa
                     ->whereHas('profile', function($q) use ($subjectId, $request) {
                         // Filter Sekolah jika dipilih
                         if ($request->has('school_id') && $request->school_id != '') {
                             $q->where('school_id', $request->school_id);
                         } else {
                             // Default: Ambil siswa dari sekolah yang terdaftar di mapel ini
                             $schoolIds = Enrollment::where('subject_id', $subjectId)->pluck('school_id');
                             $q->whereIn('school_id', $schoolIds);
                         }
                     })
                     ->with(['profile.school', 'answers' => function($q) use ($questionIds) {
                         // Eager Load Jawaban hanya untuk soal yang relevan
                         $q->whereIn('questions_id', $questionIds);
                     }]);

        $studentsRaw = $query->paginate(20); // Pagination agar tidak berat

        // 3. Kalkulasi Nilai (Transformasi Data)
        // Kita hitung nilai di sini agar View bersih
        $studentsRaw->getCollection()->transform(function($student) use ($questionIds) {
            $totalScore = $student->answers->sum('user_points'); // Asumsi kolom user_points sudah integer
            $totalQuestions = count($questionIds); // Total soal tersedia
            // Logic sederhana: Total Poin Siswa (Anda bisa sesuaikan rumus nilainya)
            
            $student->calculated_score = $totalScore; 
            return $student;
        });

        // 4. Data Analitik Sederhana (Untuk Chart/Card)
        // Note: Untuk production data besar, query ini harus di-cache atau dioptimalkan
        $allScores = $studentsRaw->pluck('calculated_score');
        $analytics = [
            'average' => $allScores->avg() ?? 0,
            'max' => $allScores->max() ?? 0,
            'min' => $allScores->min() ?? 0,
            'count' => $allScores->count(),
        ];

        return view('assesment.scoreboard', compact('studentsRaw', 'schools', 'contextTitle', 'type', 'id', 'analytics'));
    }

    // METHOD BARU: Detail Jawaban Siswa (Halaman Terpisah)
    public function studentDetail($type, $contextId, $studentId) {
        $student = User::with('profile.school')->findOrFail($studentId);
        $questions = [];
        $title = "";

        if ($type == 'module') {
            $context = Module::with(['pretests.questions', 'posttests.questions'])->findOrFail($contextId);
            $title = "Result: " . $context->title;
            
            // Gabungkan soal pretest dan posttest
            foreach($context->pretests as $test) $questions = array_merge($questions, $test->questions->all());
            foreach($context->posttests as $test) $questions = array_merge($questions, $test->questions->all());

        } elseif ($type == 'exam') {
            $context = Exam::with('questions')->findOrFail($contextId);
            $title = "Result: " . $context->title;
            $questions = $context->questions;
        }

        // Ambil jawaban siswa untuk soal-soal tersebut
        $answers = DB::table('answers')
                    ->where('user_id', $studentId)
                    ->whereIn('questions_id', collect($questions)->pluck('id'))
                    ->get()
                    ->keyBy('questions_id');

        return view('assesment.result_detail', compact('student', 'questions', 'answers', 'title'));
    }

    public function exportCertificate($type, $contextId, $studentId) 
    {
        // 1. Ambil Data Siswa & Sekolah
        $student = User::with('profile.school')->findOrFail($studentId);
        $school = $student->profile->school;

        // 2. Ambil Data Context (Subject/Module/Exam) & Nilai
        // Disini kita asumsikan Sertifikat dikeluarkan per SUBJECT (kumpulan modul)
        // Jadi $contextId disini idealnya adalah Subject ID jika sertifikatnya per mata kuliah.
        // Namun mengikuti alur Anda sebelumnya (per module/exam), kita sesuaikan:
        
        $title = "";
        $grades = []; // Array untuk menampung transkrip nilai
        $finalScore = 0;
        $programDirector = "Dr. John Doe, M.Pd"; // Hardcode dulu
        $instructor = "Jane Smith, S.Kom"; // Hardcode dulu

        if ($type == 'module') {
            $module = Module::with('subject')->findOrFail($contextId);
            $title = $module->title;
            $subjectName = $module->subject->name;
            
            // Hitung Nilai Modul (Pretest + Posttest rata-rata atau bobot)
            // Logic sederhana: Ambil semua soal di modul ini
            // ... (Logic kalkulasi nilai sama seperti di scoreboard) ...
            // Untuk mempersingkat, kita ambil contoh dummy data structure untuk view
            
            $grades[] = [
                'item' => 'Pre-Test',
                'score' => 85 // Sebaiknya ambil dari DB real
            ];
            $grades[] = [
                'item' => 'Post-Test',
                'score' => 90
            ];
            $finalScore = 87.5;

        } elseif ($type == 'exam') {
            $exam = Exam::with('subject')->findOrFail($contextId);
            $title = $exam->title;
            $subjectName = $exam->subject->name;
            
            $grades[] = [
                'item' => 'Final Examination',
                'score' => 95 // Ambil dari DB real
            ];
            $finalScore = 95;
        }

        // 3. Generate PDF
        $data = [
            'student' => $student,
            'school' => $school,
            'subjectName' => $subjectName,
            'title' => $title,
            'grades' => $grades,
            'finalScore' => $finalScore,
            'date' => date('d F Y'),
            'director' => $programDirector,
            'instructor' => $instructor
        ];

        $pdf = Pdf::loadView('exports.certificate', $data);
        
        // Setup ukuran kertas A4 Landscape
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('Certificate-'.$student->name.'.pdf');
    }

    /**
     * Export Sertifikat Level Subject (2 Halaman)
     */
    public function exportSubjectCertificate($subjectId, $studentId)
    {
        $student = User::with('profile.school')->findOrFail($studentId);
        $subject = Subject::with(['modules', 'exam'])->findOrFail($subjectId);
        
        $transcriptItems = [];
        $totalAccumulatedScore = 0;
        $countComponents = 0;

        // 1. Loop Semua Module dalam Subject ini
        foreach ($subject->modules as $module) {
            // Hitung rata-rata Pretest & Posttest untuk modul ini
            // Logic Helper: Kita buat fungsi private biar kodingan rapi
            $moduleScore = $this->calculateModuleScore($module->id, $studentId);
            
            $transcriptItems[] = [
                'name' => 'Module: ' . $module->title,
                'score' => $moduleScore
            ];

            $totalAccumulatedScore += $moduleScore;
            $countComponents++;
        }

        // 2. Ambil Nilai Final Exam
        $examScore = 0;
        if ($subject->exam) {
            $examScore = $this->calculateExamScore($subject->exam->id, $studentId);
            
            // Masukkan Exam di baris paling bawah array
            $transcriptItems[] = [
                'name' => 'FINAL EXAMINATION: ' . $subject->exam->title,
                'score' => $examScore,
                'is_bold' => true // Penanda styling view
            ];

            // Asumsi Exam bobotnya sama dengan 1 modul (bisa disesuaikan bobotnya)
            $totalAccumulatedScore += $examScore;
            $countComponents++;
        }

        // 3. Hitung Nilai Akhir
        $finalGrade = ($countComponents > 0) ? ($totalAccumulatedScore / $countComponents) : 0;

        // 4. Generate PDF
        $data = [
            'student' => $student,
            'school' => $student->profile->school,
            'subject' => $subject,
            'transcript' => $transcriptItems,
            'finalGrade' => $finalGrade,
            'date' => date('d F Y')
        ];

        $pdf = Pdf::loadView('exports.certificate_subject', $data);
        $pdf->setPaper('a4', 'portrait');
        return $pdf->download('Certificate-' . $subject->name . '-' . $student->name . '.pdf');
    }

    /**
     * Export Laporan Nilai Level Module (1 Halaman - Transkrip Saja)
     */
    public function exportModuleReport($moduleId, $studentId)
    {
        $student = User::with('profile.school')->findOrFail($studentId);
        $module = Module::with('subject')->findOrFail($moduleId);

        // Ambil detail nilai Pretest vs Posttest
        $pretestScore = $this->calculateTestScore('pretest', $moduleId, $studentId);
        $posttestScore = $this->calculateTestScore('posttest', $moduleId, $studentId);
        $average = ($pretestScore + $posttestScore) / 2;

        $data = [
            'student' => $student,
            'module' => $module,
            'pretest' => $pretestScore,
            'posttest' => $posttestScore,
            'average' => $average
        ];

        $pdf = Pdf::loadView('exports.report_module', $data);
        return $pdf->download('Report-' . $module->title . '.pdf');
    }

    // --- HELPER FUNCTIONS (Private) ---

    private function calculateModuleScore($moduleId, $studentId) {
        $pre = $this->calculateTestScore('pretest', $moduleId, $studentId);
        $post = $this->calculateTestScore('posttest', $moduleId, $studentId);
        return ($pre + $post) / 2;
    }

    private function calculateExamScore($examId, $studentId) {
        // Ambil total poin jawaban user di exam tsb
        // Asumsi: Exam punya relasi 'questions'
        // Ini versi simplified, idealnya pakai join sql biar cepat
        $exam = Exam::with('questions')->find($examId);
        if(!$exam) return 0;
        
        $questionIds = $exam->questions->pluck('id');
        $score = \App\Models\Answer::where('user_id', $studentId)
                    ->whereIn('questions_id', $questionIds)
                    ->sum('user_points');
        return $score;
    }

    private function calculateTestScore($type, $moduleId, $studentId) {
        // Type: 'pretest' atau 'posttest'
        $questionIds = Question::whereHas($type, function($q) use ($moduleId){
            $q->where('module_id', $moduleId);
        })->pluck('id');

        return \App\Models\Answer::where('user_id', $studentId)
                    ->whereIn('questions_id', $questionIds)
                    ->sum('user_points');
    }

    public function exportItemAnalysis($type, $contextId)
    {
        // 1. Tentukan Context & Ambil Daftar Soal
        $contextTitle = "";
        $questions = collect();
        $studentIds = [];

        if ($type == 'module') {
            $module = Module::with(['pretests.questions', 'posttests.questions'])->findOrFail($contextId);
            $contextTitle = "ANALISIS BUTIR SOAL - MODULE: " . strtoupper($module->title);
            
            // Gabungkan soal Pretest & Posttest, beri label tipe
            foreach($module->pretests as $test) {
                foreach($test->questions as $q) { $q->label_type = "PRE-TEST"; $questions->push($q); }
            }
            foreach($module->posttests as $test) {
                foreach($test->questions as $q) { $q->label_type = "POST-TEST"; $questions->push($q); }
            }
            
            // Ambil ID siswa yang relevan (dari subject modul ini)
            $subjectId = $module->subjects_id;

        } elseif ($type == 'exam') {
            $exam = Exam::with('questions')->findOrFail($contextId);
            $contextTitle = "ANALISIS BUTIR SOAL - EXAM: " . strtoupper($exam->title);
            
            foreach($exam->questions as $q) { $q->label_type = "EXAM"; $questions->push($q); }
            
            $subjectId = $exam->subject_id;
        }

        // 2. Ambil Siswa
        // Mengambil siswa yang terdaftar di subject terkait
        $students = User::where('access_id', '3')
            ->whereHas('profile.school.enrollments', function($q) use ($subjectId) {
                $q->where('subject_id', $subjectId);
            })
            ->with(['profile.school'])
            ->orderBy('name')
            ->get();

        // 3. Bangun Matriks Jawaban
        // Agar query efisien, kita ambil semua jawaban sekaligus, bukan di dalam loop
        $allAnswers = \App\Models\Answer::whereIn('user_id', $students->pluck('id'))
                        ->whereIn('questions_id', $questions->pluck('id'))
                        ->get()
                        ->groupBy('user_id'); // Grouping per siswa

        // 4. Proses Data untuk View
        $analysisData = [];
        $questionStats = []; // Untuk menghitung tingkat kesulitan soal (jumlah benar/salah)

        // Inisialisasi statistik soal
        foreach($questions as $q) {
            $questionStats[$q->id] = [
                'total_attempts' => 0,
                'total_score' => 0,
                'max_score' => ($q->type == 1) ? 100 : 100 // Asumsi skor max per soal jika benar total
                // Note: Sesuaikan max_score ini dengan logika poin soal Anda (misal poin a=5, b=0, dll)
            ];
        }

        foreach ($students as $student) {
            $row = [
                'name' => $student->name,
                'school' => $student->profile->school->name ?? '-',
                'scores' => []
            ];

            $studentAnswers = $allAnswers->get($student->id); // Ambil jawaban siswa ini dari koleksi

            foreach ($questions as $q) {
                // Cari jawaban untuk soal ini
                $ans = $studentAnswers ? $studentAnswers->where('questions_id', $q->id)->first() : null;
                $score = $ans ? $ans->user_points : 0;
                
                $row['scores'][$q->id] = $score;

                // Update Statistik Soal
                if ($ans) {
                    $questionStats[$q->id]['total_attempts']++;
                    $questionStats[$q->id]['total_score'] += $score;
                }
            }
            $analysisData[] = $row;
        }

        // 5. Export
        $exportData = [
            'context' => $contextTitle,
            'questions' => $questions,
            'students' => $analysisData,
            'analytics' => $questionStats
        ];

        return Excel::download(new ItemAnalysisExport($exportData), 'Analisis_Butir_Soal.xlsx');
    }
}
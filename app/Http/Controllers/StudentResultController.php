<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\Module;
use App\Models\Posttest;
use App\Models\Pretest;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserExam;
use App\Models\UserModul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentResultController extends Controller
{
    function index() {
        $student = User::find(Auth::user()->id);
        $completedModuleIds = $student->completed_modules()->pluck('modules.id')->toArray();
        $completedExamIds = $student->completed_exams()->pluck('exams.id')->toArray();
        $subjects = Subject::with(['modules', 'exam'])->whereIn('id', Enrollment::where('school_id', $student->profile->school_id)->select('subject_id')->get('subject_id')->toArray())->get();
        // dd($completedModuleIds);
        $subjects->transform(function ($subject) use ($completedModuleIds, $completedExamIds, $student) {
            $totalModules = $subject->modules->count();
            $completedCount = 0;
            $isPreviousModuleCompleted = true; // Kunci logika sekuensial (Rule No. 2)

            // Loop setiap modul untuk menentukan statusnya
            $modules = $subject->modules;
            $modules->transform(function ($module) use ($student, $completedCount, $completedModuleIds) {
                $module->data = "hehe";
                $isCompleted = in_array($module->id, $completedModuleIds);
                $posttestpoint = 0;
                $pretestpoint  = 0;

                if ($isCompleted) {
                    $pretests = Pretest::where('module_id', $module->id)->get();
                    foreach($pretests as $pretest) {
                        $questions = Question::where('pretest_id', $pretest->id)->get();
                        foreach ($questions as $question) {
                            $answer = Answer::where('questions_id', $question->id)->where('user_id', $student->id)->first();
                            if (isset($answer->user_points)) {
                                $pretestpoint = $pretestpoint + $answer->user_points;
                            }
                        }
                    }

                    $posttests = Posttest::where('module_id', $module->id)->get();
                    foreach($posttests as $posttest) {
                        $questions = Question::where('posttest_id', $posttest->id)->get();
                        foreach ($questions as $question) {
                            $answer = Answer::where('questions_id', $question->id)->where('user_id', $student->id)->first();
                            if (isset($answer->user_points)) {
                                $posttestpoint = $posttestpoint + $answer->user_points;
                            }
                        }
                    }
                    $completedCount++;
                    $module->status = "completed";
                } else {
                    $module->status = "incompleted";
                }
                $module->pretestpoint = $pretestpoint;
                $module->posttestpoint = $posttestpoint;

                return $module;
            });

            $subject->modules = $modules;
            
            $exampoint = 0;
            $isExamCompleted = in_array($subject->exam->id, $completedExamIds);
            if ($isExamCompleted) {
                $subject->exam->status = 'completed';
                $questions = Question::where('exam_id', $subject->exam->id)->get();
                    foreach ($questions as $question) {
                        $answer = Answer::where('questions_id', $question->id)->where('user_id', $student->id)->first();
                        if (isset($answer->user_points)) {
                            $exampoint = $exampoint + $answer->user_points;
                        }
                    }
            }
            $subject->exam->point = $exampoint;
            $subject->exam->status = (isset(UserExam::where('user_id', $student->id)->where('exam_id', $subject->exam->id)->first()->id) ? "Accessed" : "Not Accessed");

            // Rule No. 4: Hitung Progress Bar (Persentase)
            // Jika ingin Exam masuk hitungan progress, tambahkan logika di sini. 
            // Di bawah ini hanya menghitung progress Modul.
            $subject->progress_percent = $totalModules > 0 ? round(($completedCount / $totalModules) * 100) : 0;
            
            return $subject;
        });

        return view('student.result', compact('subjects'));
    }

    function certificate() {
        $subjects = Subject::with(['modules', 'exam'])->whereIn('id', Enrollment::where('school_id', Auth::user()->profile->school_id)->select('subject_id')->get('subject_id')->toArray())->get();
        $student = Auth::user();

        $subjects->transform(function ($subject) use ($student) {
            $status = 1;
            foreach (Module::where('subjects_id', $subject->id)->get() as $module) {
                $userModule = UserModul::where('module_id', $module->id)->where('user_id', $student->id)->first();
                if (!isset($userModule->id)) {
                    $status = 0;
                }

                $exam = Exam::where('subject_id', $subject->id)->first();
                $userExam = UserExam::where('user_id', $student->id)->where('exam_id', $exam->id)->first();
                if (!isset($userExam->id)) {
                    $status = 0;
                }
            }

            $subject->status_student = $status;
            
            return $subject;
        });
        // dd($subjects);
        return view('student.certificate', compact('subjects'));
    }

    function download($id) {
        $subject = Subject::find($id);
        $student = Auth::user();
        $points       = 0;
        $point_module = 0;
        $point_exam   = 0;
        foreach (Module::where('subjects_id', $subject->id)->get() as $module) {
            foreach (Pretest::where('module_id', $module->id)->get() as $pretest) {
                foreach (Question::where('pretest_id', $pretest->id)->get() as $question) {
                    $answer = Answer::where('user_id', $student->id)->where('questions_id', $question->id)->first();
                    if (isset($answer->user_points)) {
                        $point_module = $point_module + $answer->user_points;
                        $points = $points + $answer->user_points;
                    }
                }
            }

            foreach (Posttest::where('module_id', $module->id)->get() as $posttest) {
                foreach (Question::where('posttest_id', $posttest->id)->get() as $question) {
                    $answer = Answer::where('user_id', $student->id)->where('questions_id', $question->id)->first();
                    if (isset($answer->user_points)) {
                        $point_module = $point_module + $answer->user_points;
                        $points = $points + $answer->user_points;
                    }
                }
            }

            $exam = Exam::where('subject_id', $subject->id)->first();
            foreach (Question::where('exam_id', $exam->id)->get() as $question) {
                $answer = Answer::where('user_id', $student->id)->where('questions_id', $question->id)->first();
                if (isset($answer->user_points)) {
                    $point_exam = $point_exam + $answer->user_points;
                    $points = $points + $answer->user_points;
                }
            }
        }
        $data = [
            'nama_peserta' => $student->name,
            'skor_total'   => $points,
            'tanggal'      => date('d F Y'),
            'penyelenggara'=> 'English Mastery Center',
            'platform'     => 'E-Learning Mutji Platform',
            'judul_sertifikat' => $subject->name,
        ];
        $pdf = Pdf::loadView('student.cert', $data);
        
        // Set ukuran kertas (biasanya sertifikat Landscape)
        $pdf->setPaper('a4', 'landscape');

        // Download file
        return $pdf->download('certificates-'.$student->name.'-'.$subject->name.'.pdf');
        return view('student.cert', $data);
    }
}

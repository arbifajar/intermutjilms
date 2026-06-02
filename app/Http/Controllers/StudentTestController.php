<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Exam;
use App\Models\Posttest;
use App\Models\Pretest;
use App\Models\Question;
use App\Models\UserExam;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentTestController extends Controller
{
    public function startTest(Request $request, $type, $id)
    {
        // 1. Tentukan Model berdasarkan Type
        $testObject = null;
        $relationField = ''; // field di tabel answer/userexam (pretest_id, posttest_id, exam_id)

        switch ($type) {
            case 'pretest':
                $testObject = Pretest::find($id);
                $relationField = 'pretest_id';
                break;
            case 'posttest':
                $testObject = Posttest::find($id);
                $relationField = 'posttest_id';
                break;
            case 'exam':
                $testObject = Exam::find($id); // Pastikan Model Exam di-import
                $relationField = 'exam_id';
                break;
            default:
                abort(404);
        }

        // 2. Catat UserExam (Bahwa user mulai mengerjakan) jika belum ada
        $userExam = UserExam::firstOrCreate(
            ['user_id' => Auth::id(), $relationField => $id],
            ['date' => Carbon::now()->format('Y-m-d')]
        );

        // 3. Ambil Soal dengan Pagination (1 Soal per halaman)
        // Kita assume relasi di model Pretest/Posttest/Exam ke Question bernama 'questions'
        $questions = $testObject->questions()->paginate(1);

        // 4. Ambil jawaban yang SUDAH tersimpan (jika user refresh/balik lagi)
        // Ambil ID question yang sedang tampil
        $currentQuestionId = $questions->items()[0]->id;
        $savedAnswer = Answer::where('user_id', Auth::id())
                        ->where('questions_id', $currentQuestionId)
                        ->first();

        return view('student.test_runner', [
            'test' => $testObject,
            'questions' => $questions,
            'savedAnswer' => $savedAnswer,
            'type' => $type,
            'testId' => $id
        ]);
    }

    public function saveAnswer(Request $request)
{
    // Validasi input
    $request->validate([
        'question_id' => 'required',
        'answer' => 'required',
    ]);

    // 1. Cari Soalnya
    $question = Question::find($request->question_id);
    
    // 2. Cari Jawaban Lama atau Buat Objek Baru
    $answer = Answer::where('user_id', Auth::id())
                ->where('questions_id', $question->id)
                ->first();

    // JIKA JAWABAN BELUM ADA, BUAT BARU
    if (!$answer) {
        $answer = new Answer();
        $answer->user_id = Auth::id(); // <--- INI PERBAIKAN UTAMANYA
        $answer->questions_id = $question->id;
    }

    // 3. Logika Penilaian
    // Jika Soal Pilihan Ganda (Type 1 atau null)
    if ((isset($question->type) && $question->type == 1) || !isset($question->type)) { 
        
        $answer->user_answers = $request->answer;
        $answer->essay_answer = null; // Pastikan kolom essay kosong jika PG

        // Switch case dengan null safety (?? 0)
        switch ($request->answer) {
            case 'a': $answer->user_points = $question->point_a ?? 0; break;
            case 'b': $answer->user_points = $question->point_b ?? 0; break;
            case 'c': $answer->user_points = $question->point_c ?? 0; break;
            case 'd': $answer->user_points = $question->point_d ?? 0; break;
            case 'e': $answer->user_points = $question->point_e ?? 0; break;
            default:  $answer->user_points = 0; break;
        }
    } 
    // Jika Soal Essay (Type 2)
    else {
        $answer->user_answers = 'essay'; // Penanda bahwa ini essay
        $answer->essay_answer = $request->answer; // Simpan teks essay
        $answer->user_points = 0; // Poin 0 karena butuh penilaian manual
    }

    // 4. Simpan ke Database
    $answer->save();

    // 5. Redirect Logic
    if ($request->has('finish')) {
        return $this->finishTest($request);
    }

    // Redirect ke halaman berikutnya
    return redirect()->route('student.test.start', [
        'type' => $request->type, 
        'id' => $request->test_id, 
        'page' => $request->page + 1
    ]);
}

    public function finishTest(Request $request)
    {
        // Logic finalisasi (misal hitung total nilai, update status UserExam jadi 'finished')
        
        // Redirect kembali ke modul atau subject list
        if ($request->type == 'exam') {
            return redirect()->route('student.subject')->with('message', 'Exam Finished!');
        } else {
            // Kita butuh ID modul untuk redirect back. 
            // Opsional: Bisa query DB untuk cari module_id dari pretest/posttest_id
            return redirect()->route('student.subject')->with('message', 'Test Completed!');
        }
    }

    public function startTestDirectExam($id)
    {
        // Langsung panggil method startTest dengan type 'exam'
        // Kita mem-passing request kosong karena startTest butuh parameter request
        return $this->startTest(request(), 'exam', $id);
    }
}

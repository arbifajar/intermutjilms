<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExamController extends Controller
{
    function index($id) {
        $test = Exam::find($id);
        $questions = $test->questions()->paginate(10);
        $subject = $test->subject;
        return view('master.exam', compact('test', 'questions', 'subject'));
    }

    function add(Request $request) {
        $data = $request->validate(['title' => 'required|string|max:255', 'subject_id' => 'required|integer|exists:subjects,id']);
        \App\Models\Subject::findOrFail($data['subject_id']);
        $test = $request->filled('id') ? Exam::where('subject_id', $data['subject_id'])->findOrFail($request->id)
            : (Exam::where('subject_id', $data['subject_id'])->first() ?? new Exam());
        $test->forceFill($data)->save();

        return redirect()->back();
        
    }

    function delete($id) {
        $test = Exam::find($id);
        $test->delete();

        return redirect()->back();
    }  

    function addQuestionExam() {
        $test = Exam::find($_GET['exam_id']);
        return view('master.question_form', compact('test'));
    }

    function editQuestionExam($id) {
        $question = Question::find($id);
        $test = Exam::find($question->exam_id);
        return view('master.question_form', compact('question', 'test'));
    }

    function postQuestionExam(Request $request) {
        // dd($request);
        $question = Question::find($request->id);
        $state = "edit";
        if (!isset($question->id)) {
            $question = new Question();
            $state = "create";
        }
        $question->type = $request->type;
        $question->exam_id = $request->exam_id;
        $question->number = $request->number;
        $question->question = $request->question;
        if($request->type == 1) {
        $question->point_a = $request->point_a;
        $question->point_b = $request->point_b;
        $question->point_c = $request->point_c;
        $question->point_d = $request->point_d;
        $question->point_e = $request->point_e;
        $question->option_a = $request->option_a;
        $question->option_b = $request->option_b;
        $question->option_c = $request->option_c;
        $question->option_d = $request->option_d;
        $question->option_e = $request->option_e;
        } elseif ($request->type == 2) {
            $question->keywords = $request->keywords;
        }

        if ($request->hasFile('attachments')) {
            if (isset($question->attachments)) {
                Storage::disk('public')->delete('images/' . $question->attachments);
            }
            $request->file('attachments')->store('images', 'public'); // Saves to storage/app/public/images
            $question->attachments = $request->file('attachments')->getClientOriginalName();
        }

        if ($request->hasFile('attachments')) {
            // Hapus file lama jika ada
            if (!empty($question->attachments)) {
                Storage::disk('public')->delete('images/' . $question->attachments);
            }
            // Ambil nama asli file
            $filename = $request->file('attachments')->getClientOriginalName();
            // Simpan file dengan nama asli
            $request->file('attachments')->storeAs('images', $filename, 'public');
            // Simpan nama file ke database
            $question->attachments = $filename;
        }

        if ($request->hasFile('audios')) {
            // Hapus file lama jika ada
            if (!empty($question->audios)) {
                Storage::disk('public')->delete('audios/' . $question->audios);
            }
            // Ambil nama asli file
            $filename = $request->file('audios')->getClientOriginalName();
            // Simpan file dengan nama asli
            $request->file('audios')->storeAs('audios', $filename, 'public');
            // Simpan nama file ke database
            $question->audios = $filename;
        }

        $question->save();

        if ($state == 'edit') {
            return redirect()->back();
        } elseif ($state == 'create') {
            return redirect('/master/exam/' . $request->exam_id);
        }

    }
}

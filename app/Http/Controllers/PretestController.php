<?php

namespace App\Http\Controllers;

use App\Models\Pretest;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PretestController extends Controller
{
    function index($id) {
        $pretest = Pretest::find($id);
        $questions = $pretest->questions()->paginate(10);
        $module = $pretest->module;

        return view('master.pretest', compact('pretest', 'questions', 'module'));
    }

    function add(Request $request) {
        $pretest = Pretest::find($request->id);
        if (!isset($pretest->id)) {
            $pretest = new Pretest();
        }
        $pretest->module_id = $request->module_id;
        $pretest->title = $request->title;
        $pretest->save();

        return redirect()->back();
        
    }

    function delete($id) {
        $pretest = Pretest::find($id);
        $pretest->delete();

        return redirect()->back();
    }

    function addQuestionPretest() {
        $pretest = Pretest::find($_GET['pretest_id']);
        return view('master.question_form', compact('pretest'));
    }

    function editQuestionPretest($id) {
        $question = Question::find($id);
        $pretest = Pretest::find($question->pretest_id);
        return view('master.question_form', compact('question', 'pretest'));
    }

    function postQuestionPretest(Request $request) {
        $question = Question::find($request->id);
        $state = "edit";
        if (!isset($question->id)) {
            $question = new Question();
            $state = "create";
        }
        $question->type = $request->type;
        $question->pretest_id = $request->pretest_id;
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
            return redirect('/master/pretest/' . $request->pretest_id);
        }

    }
}

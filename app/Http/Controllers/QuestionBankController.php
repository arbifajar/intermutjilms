<?php

namespace App\Http\Controllers;

use App\Models\Pretest;
use App\Models\Posttest;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Module;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuestionBankController extends Controller
{
    // Helper untuk mendapatkan Parent Model (Pretest/Posttest/Exam)
    private function getParentModel($type, $id)
    {
        switch ($type) {
            case 'pretest': return Pretest::with('module')->findOrFail($id);
            case 'posttest': return Posttest::with('module')->findOrFail($id);
            case 'exam': return Exam::with('subject')->findOrFail($id);
            default: abort(404);
        }
    }

    // LIST QUESTIONS (Menggantikan index di 3 controller lama)
    public function index($type, $id)
    {
        $parent = $this->getParentModel($type, $id);
        // dd($parent);
        // Ambil questions berdasarkan relasi polimorfik atau kolom spesifik
        // Asumsi: Di model Question ada scope atau kita filter manual
        $questions = Question::where($type . '_id', $id)->orderBy('number')->paginate(10);

        // Tentukan URL back button
        $backUrl = ($type == 'exam') 
            ? url('/master/subject/' . $parent->subject_id) 
            : url('/master/module/' . $parent->module_id);

        return view('master.question_list', compact('questions', 'parent', 'type', 'backUrl'));
    }

    // FORM ADD/EDIT QUESTION (Menggantikan addQuestion & editQuestion)
    public function form($type, $parentId, $questionId = null)
    {
        $parent = $this->getParentModel($type, $parentId);
        // dd($parent);
        $question = $questionId ? Question::findOrFail($questionId) : new Question();
        
        // Default number (auto increment simple logic)
        if(!$question->id) {
            $lastQ = Question::where($type . '_id', $parentId)->orderBy('number', 'desc')->first();
            $question->number = $lastQ ? $lastQ->number + 1 : 1;
        }

        return view('master.question_form', compact('question', 'parent', 'type'));
    }

    // SAVE QUESTION (Menggantikan postQuestion di 3 controller)
    public function save(Request $request, $type)
    {
        $request->validate([
            'number' => 'required|integer',
            'question' => 'required',
            'type' => 'required|in:1,2' // 1=PG, 2=Essay
        ]);

        $question = $request->id ? Question::find($request->id) : new Question();
        
        // Set Foreign Key Dinamis
        $question->{$type . '_id'} = $request->parent_id;
        
        $question->type = $request->type;
        $question->number = $request->number;
        $question->question = $request->question;

        // Handle Options / Keywords
        if($request->type == 1) {
            foreach(['a','b','c','d','e'] as $opt) {
                $question->{'point_'.$opt} = $request->{'point_'.$opt} ?? 0;
                $question->{'option_'.$opt} = $request->{'option_'.$opt};
            }
        } else {
            $question->keywords = $request->keywords;
        }

        // Handle File Uploads (Refactored & Simplified)
        $this->handleFileUpload($request, $question, 'attachments', 'images');
        $this->handleFileUpload($request, $question, 'audios', 'audios');

        $question->save();

        return redirect('/master/question-bank/' . $type . '/' . $request->parent_id)
               ->with('message', 'Question saved successfully.');
    }

    private function handleFileUpload($request, $question, $inputName, $folder)
    {
        if ($request->hasFile($inputName)) {
            // Delete old file
            if (!empty($question->$inputName)) {
                Storage::disk('public')->delete($folder . '/' . $question->$inputName);
            }
            
            $file = $request->file($inputName);
            $filename = time() . '_' . $file->getClientOriginalName(); // Add timestamp for uniqueness
            $file->storeAs($folder, $filename, 'public');
            $question->$inputName = $filename;
        }
    }

    // DELETE QUESTION
    public function delete($id)
    {
        $question = Question::findOrFail($id);
        
        // Hapus file fisik
        if ($question->attachments) Storage::disk('public')->delete('images/' . $question->attachments);
        if ($question->audios) Storage::disk('public')->delete('audios/' . $question->audios);

        $question->delete();
        return redirect()->back()->with('message', 'Question deleted.');
    }
}
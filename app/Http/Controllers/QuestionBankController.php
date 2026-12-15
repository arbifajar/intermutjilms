<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Posttest;
use App\Models\Pretest;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class QuestionBankController extends Controller
{
    private function parent(string $type, int $id)
    {
        return match ($type) {
            'pretest' => Pretest::with('module')->findOrFail($id),
            'posttest' => Posttest::with('module')->findOrFail($id),
            'exam' => Exam::with('subject')->findOrFail($id),
            default => abort(404),
        };
    }

    public function index(string $type, int $id)
    {
        $parent = $this->parent($type, $id);
        $questions = $parent->questions()->orderBy('number')->orderBy('id')->paginate(10);
        $backUrl = $type === 'exam' ? url('/master/subject/'.$parent->subject_id) : url('/master/module/'.$parent->module_id);
        return view('master.question_list', compact('questions', 'parent', 'type', 'backUrl'));
    }

    public function form(string $type, int $parentId, ?int $questionId = null)
    {
        $parent = $this->parent($type, $parentId);
        $question = $questionId ? $parent->questions()->findOrFail($questionId) : new Question();
        if (! $question->exists) {
            $question->number = ($parent->questions()->max('number') ?? 0) + 1;
        }
        return view('master.question_form', compact('question', 'parent', 'type'));
    }

    public function save(Request $request, string $type)
    {
        $parent = $this->parent($type, $request->integer('parent_id'));
        $rules = ['number' => 'required|integer|min:1', 'question' => 'required|string|max:50000', 'type' => 'required|in:1,2',
            'keywords' => 'nullable|string|max:5000', 'point_essay' => 'required_if:type,2|nullable|integer|min:1|max:1000',
            'attachments' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'audios' => 'nullable|file|mimes:mp3,wav,ogg,m4a|max:20480'];
        foreach (['a', 'b', 'c', 'd', 'e'] as $option) {
            $rules['option_'.$option] = (in_array($option, ['a', 'b'], true) ? 'required_if:type,1|' : '').'nullable|string|max:20000';
            $rules['point_'.$option] = 'nullable|integer|min:0|max:1000';
        }
        $request->validate($rules);
        if ((int) $request->type === 1 && ! collect(['a', 'b', 'c', 'd', 'e'])->contains(fn ($option) =>
            filled($request->input('option_'.$option)) && $request->integer('point_'.$option) > 0)) {
            throw ValidationException::withMessages(['point_a' => 'Minimal satu pilihan yang tersedia harus memiliki nilai lebih dari nol.']);
        }
        $question = $request->filled('id') ? $parent->questions()->findOrFail($request->id) : new Question();
        $question->forceFill([$type.'_id' => $parent->id, 'type' => $request->integer('type'),
            'number' => $request->integer('number'), 'question' => $request->question]);
        foreach (['a', 'b', 'c', 'd', 'e'] as $option) {
            $question->{'option_'.$option} = $request->type == 1 ? $request->input('option_'.$option) : null;
            $question->{'point_'.$option} = $request->type == 1 ? $request->integer('point_'.$option) : null;
        }
        $question->keywords = $request->type == 2 ? $request->keywords : null;
        $question->point_essay = $request->type == 2 ? $request->integer('point_essay') : null;
        foreach (['attachments' => 'images', 'audios' => 'audios'] as $input => $folder) {
            if ($request->hasFile($input)) {
                $question->$input = basename($request->file($input)->store($folder, 'public'));
            }
        }
        $question->save();
        return redirect('/master/question-bank/'.$type.'/'.$parent->id)->with('message', 'Question saved successfully.');
    }

    public function delete(int $id)
    {
        Question::findOrFail($id)->delete();
        return back()->with('message', 'Question deleted.');
    }

    public function legacyForm(Request $request)
    {
        $type = $request->route('type');
        $id = $request->route('id');
        $question = $id ? Question::findOrFail($id) : null;
        return $this->form($type, $question ? (int) $question->{$type.'_id'} : $request->integer($type.'_id'), $id);
    }

    public function legacySave(Request $request)
    {
        $type = $request->route('type');
        $request->merge(['parent_id' => $request->input($type.'_id')]);
        return $this->save($request, $type);
    }
}

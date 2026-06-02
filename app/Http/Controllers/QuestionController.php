<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    function delete($id) {
        $question = Question::find($id);
        $question->delete();
        return redirect()->back();
    }

    public function deleteImage($id)
    {
        $question = Question::findOrFail($id);

        if (!empty($question->attachments)) {
            Storage::disk('public')->delete('images/' . $question->attachments);
            $question->attachments = null;
            $question->save();
        }

        return response()->json(['status' => 'success']);
    }

    public function deleteAudio($id)
    {
        $question = Question::findOrFail($id);

        if (!empty($question->audios)) {
            Storage::disk('public')->delete('audios/' . $question->audios);
            $question->audios = null;
            $question->save();
        }

        return response()->json(['status' => 'success']);
    }
}

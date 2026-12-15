<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\UserExam;
use App\Services\LearningProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudentTestController extends Controller
{
    public function startTest(Request $request, $type, $id, LearningProgress $progress)
    {
        $test = $progress->test($type, (int) $id);
        $progress->authorizeTest($request->user(), $type, $test);
        abort_unless($test->questions()->exists(), 422, 'Soal tes belum tersedia. Hubungi guru.');
        $lock = Cache::lock('test:'.$request->user()->id.':'.$type.':'.$id, 15);
        abort_unless($lock->get(), 409, 'Tes sedang diproses. Coba lagi.');
        try {
            $attempt = $progress->attempt($request->user(), $type, (int) $id)
                ?? UserExam::create(['user_id' => $request->user()->id, $type.'_id' => $id, 'date' => now()->toDateString()]);
            if ($attempt->completed_at) {
                return $this->returnToLearning($type, $test);
            }
        } finally {
            $lock->release();
        }
        $questions = $test->questions()->orderBy('number')->orderBy('id')->paginate(1);
        abort_if($questions->isEmpty(), 404);
        $savedAnswer = Answer::where('user_id', $request->user()->id)->where('questions_id', $questions->first()->id)->latest('id')->first();
        return view('student.test_runner', ['test' => $test, 'questions' => $questions, 'savedAnswer' => $savedAnswer, 'type' => $type, 'testId' => $test->id]);
    }

    public function saveAnswer(Request $request, LearningProgress $progress)
    {
        $data = $request->validate([
            'type' => 'required|in:pretest,posttest,exam', 'test_id' => 'required|integer',
            'question_id' => 'required|integer', 'answer' => 'required|string|max:10000',
        ]);
        $test = $progress->test($data['type'], $data['test_id']);
        $progress->authorizeTest($request->user(), $data['type'], $test);
        $question = $test->questions()->findOrFail($data['question_id']);
        if ((int) $question->type !== 2) {
            $options = collect(['a', 'b', 'c', 'd', 'e'])->filter(fn ($key) => filled($question->{'option_'.$key}))->all();
            $request->validate(['answer' => [Rule::in($options)]]);
        }
        $lock = Cache::lock('test:'.$request->user()->id.':'.$data['type'].':'.$test->id, 15);
        abort_unless($lock->get(), 409, 'Jawaban sebelumnya masih diproses.');
        try {
            $attempt = $progress->attempt($request->user(), $data['type'], $test->id);
            abort_unless($attempt && ! $attempt->completed_at, 403, 'Mulai tes terlebih dahulu. Tes selesai tidak dapat diubah.');
            DB::transaction(function () use ($request, $question) {
                $answer = Answer::where('user_id', $request->user()->id)->where('questions_id', $question->id)->latest('id')->first() ?? new Answer();
                $answer->user_id = $request->user()->id;
                $answer->questions_id = $question->id;
                $essay = (int) $question->type === 2;
                $answer->user_answers = $essay ? 'essay' : $request->answer;
                $answer->essay_answer = $essay ? trim($request->answer) : null;
                $answer->user_points = $essay ? null : (int) ($question->{'point_'.$request->answer} ?? 0);
                $answer->graded_at = $essay ? null : now();
                $answer->graded_by = null;
                $answer->save();
            });
            if ($request->boolean('finish')) {
                $this->finalize($request, $progress, $data['type'], $test, $attempt);
                return $this->returnToLearning($data['type'], $test);
            }
        } finally {
            $lock->release();
        }
        // Derive the next page from the question, never from a client-supplied page number.
        $ids = $test->questions()->orderBy('number')->orderBy('id')->pluck('id');
        $next = min($ids->count(), $ids->search($question->id) + 2);
        return redirect()->route('student.test.start', ['type' => $data['type'], 'id' => $test->id, 'page' => $next]);
    }

    public function finishTest(Request $request, LearningProgress $progress)
    {
        $data = $request->validate(['type' => 'required|in:pretest,posttest,exam', 'test_id' => 'required|integer']);
        $test = $progress->test($data['type'], $data['test_id']);
        $progress->authorizeTest($request->user(), $data['type'], $test);
        $lock = Cache::lock('test:'.$request->user()->id.':'.$data['type'].':'.$test->id, 15);
        abort_unless($lock->get(), 409, 'Tes masih diproses.');
        try {
            $attempt = $progress->attempt($request->user(), $data['type'], $test->id);
            abort_unless($attempt, 403);
            if (! $attempt->completed_at) {
                $this->finalize($request, $progress, $data['type'], $test, $attempt);
            }
            return $this->returnToLearning($data['type'], $test);
        } finally {
            $lock->release();
        }
    }

    private function finalize(Request $request, LearningProgress $progress, string $type, $test, UserExam $attempt): void
    {
        if (! $progress->allQuestionsAnswered($request->user(), $test)) {
            throw ValidationException::withMessages(['answer' => 'Jawab seluruh soal sebelum menyelesaikan tes. Jawaban yang sudah dikirim tetap tersimpan.']);
        }
        DB::transaction(function () use ($request, $progress, $type, $test, $attempt) {
            $attempt->update(['completed_at' => now()]);
            if ($type !== 'exam') {
                $progress->completeModuleIfReady($request->user(), $test->module);
            }
        });
    }

    private function returnToLearning(string $type, $test)
    {
        if ($type === 'exam') {
            return redirect()->route('student.result.index')->with('message', 'Ujian selesai. Jawaban esai menunggu penilaian guru.');
        }
        return redirect()->route('module.step', ['id' => $test->module_id, 'step' => $type === 'pretest' ? 'pre' : 'post'])->with('message', 'Tes telah selesai dan tersimpan.');
    }

    public function startTestDirectExam(Request $request, $id, LearningProgress $progress)
    {
        return $this->startTest($request, 'exam', $id, $progress);
    }
}

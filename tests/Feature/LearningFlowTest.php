<?php

use App\Jobs\GradeConversation;
use App\Models\Answer;
use App\Models\ConversationScenario;
use App\Models\ConversationSession;
use App\Models\Exam;
use App\Models\Module;
use App\Models\Posttest;
use App\Models\Pretest;
use App\Models\Question;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserExam;
use App\Models\UserModul;
use App\Services\ConversationAi;
use App\Services\ConversationAssessment;
use App\Services\LearningReport;
use App\Services\LegacyProgressReconciler;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

function lmsActor(int $role, int $school, string $name): User
{
    $user = User::forceCreate(['access_id' => $role, 'name' => $name, 'username' => $name, 'password' => 'password']);
    DB::table('profiles')->insert(['user_id' => $user->id, 'school_id' => $school, 'first_name' => $name,
        'last_name' => 'Test', 'email' => $name.'@example.test', 'contacts' => '', 'address' => '', 'gender' => 'female']);
    return $user;
}

function lmsQuestion(string $type, int $test, array $extra = []): Question
{
    return Question::forceCreate(array_merge(['number' => 1, 'type' => 1, $type.'_id' => $test,
        'question' => 'Choose the greeting.', 'option_a' => 'Hello', 'option_b' => 'Goodbye', 'point_a' => 10, 'point_b' => 0], $extra));
}

function lmsFinish($case, string $type, $test, string $answer = 'a'): void
{
    $case->get('/student/test/start/'.$type.'/'.$test->id)->assertOk();
    $case->post('/student/test/save-answer', ['type' => $type, 'test_id' => $test->id,
        'question_id' => $test->questions()->first()->id, 'answer' => $answer, 'finish' => 1])->assertRedirect();
}

function lmsRegularComplete($case): void
{
    $case->actingAs($case->student);
    lmsFinish($case, 'pretest', $case->pre);
    $case->post('/student/module/'.$case->module->id.'/complete-content')->assertRedirect();
    lmsFinish($case, 'posttest', $case->post);
}

beforeEach(function () {
    Http::preventStrayRequests();
    Queue::fake();
    DB::table('accesses')->insert([['id' => 1, 'name' => 'Admin'], ['id' => 2, 'name' => 'Teacher'], ['id' => 3, 'name' => 'Student']]);
    $this->school = DB::table('schools')->insertGetId(['name' => 'School Alpha', 'address' => 'Test', 'phone' => '123', 'email' => 'alpha@example.test']);
    $this->otherSchool = DB::table('schools')->insertGetId(['name' => 'School Beta', 'address' => 'Test', 'phone' => '123', 'email' => 'beta@example.test']);
    $this->student = lmsActor(3, $this->school, 'StudentAlpha');
    $this->teacher = lmsActor(2, $this->school, 'TeacherAlpha');
    $this->outsider = lmsActor(3, $this->otherSchool, 'StudentBeta');
    $this->admin = lmsActor(1, $this->school, 'Administrator');
    $this->subject = Subject::create(['name' => 'English', 'description' => 'English practice']);
    DB::table('enrollments')->insert(['school_id' => $this->school, 'subject_id' => $this->subject->id]);
    $this->module = Module::create(['title' => 'Greetings', 'description' => 'Practice', 'content' => '1', 'order_id' => 1, 'subjects_id' => $this->subject->id]);
    DB::table('contents')->insert(['title' => 'Greeting material', 'description' => 'Read', 'text' => 'Hello!', 'modules_id' => $this->module->id]);
    $this->pre = Pretest::forceCreate(['title' => 'Pretest', 'module_id' => $this->module->id]);
    $this->post = Posttest::forceCreate(['title' => 'Posttest', 'module_id' => $this->module->id]);
    $this->exam = Exam::forceCreate(['title' => 'Final exam', 'subject_id' => $this->subject->id]);
    $this->preQuestion = lmsQuestion('pretest', $this->pre->id);
    $this->postQuestion = lmsQuestion('posttest', $this->post->id);
    $this->examQuestion = lmsQuestion('exam', $this->exam->id);
});

test('visits never unlock content posttest exam or certificates', function () {
    $this->actingAs($this->student)->get('/student/module/'.$this->module->id)->assertOk();
    $this->assertDatabaseHas('user_moduls', ['module_id' => $this->module->id, 'completed_at' => null]);
    $this->get('/student/module/'.$this->module->id.'/content')->assertForbidden();
    $this->get('/student/test/start/posttest/'.$this->post->id)->assertForbidden();
    $this->get('/student/test/start/exam/'.$this->exam->id)->assertForbidden();
    $this->get('/student/download/'.$this->subject->id)->assertForbidden();
    $this->get('/student/report/'.$this->subject->id)->assertForbidden();
    $this->actingAs($this->outsider)->get('/student/module/'.$this->module->id)->assertForbidden();
});

test('full regular learning path opens normalized report and certificate', function () {
    lmsRegularComplete($this);
    expect($this->student->completed_modules()->count())->toBe(1);
    lmsFinish($this, 'exam', $this->exam);
    $report = app(LearningReport::class)->subject($this->student, $this->subject->fresh());
    expect($report['ready'])->toBeTrue()->and($report['score'])->toBe(100.0);
    $this->get('/student/result')->assertOk()->assertSee('Unduh rapor');
    $this->get('/student/report/'.$this->subject->id)->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->get('/student/download/'.$this->subject->id)->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->post('/student/test/save-answer', ['type' => 'exam', 'test_id' => $this->exam->id,
        'question_id' => $this->examQuestion->id, 'answer' => 'b'])->assertForbidden();
});

test('later module and tied order cannot be opened before previous completion', function () {
    $next = Module::create(['title' => 'Next', 'description' => 'Next', 'content' => '1', 'order_id' => 1, 'subjects_id' => $this->subject->id]);
    $this->actingAs($this->student)->get('/student/module/'.$next->id)->assertForbidden();
    lmsRegularComplete($this);
    $this->get('/student/module/'.$next->id)->assertOk();
    $this->get('/student/test/start/exam/'.$this->exam->id)->assertForbidden();
});

test('tests reject forged question ids blank options and incomplete submission', function () {
    $second = lmsQuestion('pretest', $this->pre->id, ['number' => 2]);
    $this->actingAs($this->student)->get('/student/test/start/pretest/'.$this->pre->id)->assertOk();
    $payload = ['type' => 'pretest', 'test_id' => $this->pre->id, 'question_id' => $this->preQuestion->id, 'answer' => 'a', 'finish' => 1];
    $this->postJson('/student/test/save-answer', array_replace($payload, ['question_id' => $this->examQuestion->id]))->assertNotFound();
    $this->postJson('/student/test/save-answer', array_replace($payload, ['answer' => 'e']))->assertUnprocessable();
    $this->postJson('/student/test/save-answer', $payload)->assertUnprocessable();
    $this->assertDatabaseHas('answers', ['questions_id' => $this->preQuestion->id, 'user_answers' => 'a']);
    $this->assertDatabaseHas('user_exams', ['pretest_id' => $this->pre->id, 'completed_at' => null]);
    $this->post('/student/test/save-answer', array_replace($payload, ['question_id' => $second->id]))->assertRedirect();
    expect(UserExam::where('pretest_id', $this->pre->id)->first()->completed_at)->not->toBeNull();
    $this->post('/student/test/finish', ['type' => 'pretest', 'test_id' => $this->pre->id])->assertRedirect();
});

test('empty tests and missing material do not silently complete', function () {
    $this->preQuestion->delete();
    $this->actingAs($this->student)->get('/student/test/start/pretest/'.$this->pre->id)->assertUnprocessable();
    $this->postJson('/student/test/finish', ['type' => 'pretest', 'test_id' => $this->pre->id])->assertForbidden();
});

test('teacher access is restricted to their school including exports and writes', function () {
    DB::table('enrollments')->insert(['school_id' => $this->otherSchool, 'subject_id' => $this->subject->id]);
    $this->actingAs($this->teacher)->get('/dashboard')->assertOk()->assertDontSee('School Beta');
    $this->get('/master/student')->assertOk()->assertSee('StudentAlpha')->assertDontSee('StudentBeta');
    $this->get('/master/school?search=beta@example.test')->assertOk()->assertDontSee('School Beta');
    $this->get('/master/school/'.$this->otherSchool)->assertNotFound();
    $this->get('/master/subject')->assertForbidden();
    $this->get('/assesment/scoreboard/module/'.$this->module->id)->assertOk()->assertDontSee('StudentBeta');
    $this->get('/assesment/scoreboard/module/'.$this->module->id.'?school_id='.$this->otherSchool)->assertForbidden();
    $this->get('/assesment/detail/module/'.$this->module->id.'/'.$this->outsider->id)->assertNotFound();
    $this->get('/assesment/export/certificate/'.$this->subject->id.'/'.$this->outsider->id)->assertNotFound();
    $this->delete('/master/student/delete/'.$this->outsider->id)->assertNotFound();
    $this->post('/master/student/add', ['id' => $this->admin->id])->assertNotFound();
    $data = ['firstname' => 'New', 'username' => 'newstudent', 'password' => 'password', 'email' => 'new@example.test', 'school_id' => $this->otherSchool];
    $this->post('/master/student/add', $data)->assertNotFound();
    $this->post('/master/student/add', array_replace($data, ['school_id' => $this->school]))->assertRedirect();
    $this->assertDatabaseHas('users', ['username' => 'newstudent', 'access_id' => 3]);
});

test('role gates and mutation methods reject student administration and GET deletion', function () {
    $this->actingAs($this->student);
    foreach (['/dashboard', '/master/school', '/master/student', '/master/subject', '/enrollment', '/assesment'] as $url) {
        $this->get($url)->assertForbidden();
    }
    $this->actingAs($this->admin)->get('/master/student/delete/'.$this->student->id)->assertStatus(405);
    $this->get('/logout')->assertStatus(405);
    $this->post('/logout')->assertRedirect();
    $this->assertGuest();
});

test('school can have only one active teacher manager', function () {
    $this->actingAs($this->admin)->postJson('/master/teacher/add', [
        'firstname' => 'New', 'username' => 'newteacher', 'password' => 'password', 'email' => 'new@example.test', 'school_id' => $this->school,
    ])->assertUnprocessable()->assertJsonValidationErrors('school_id');
    $this->assertDatabaseMissing('users', ['username' => 'newteacher']);
});

test('essay waits for scoped teacher grading and zero is a valid final grade', function () {
    $this->examQuestion->forceFill(['type' => 2, 'point_essay' => 20])->save();
    lmsRegularComplete($this);
    lmsFinish($this, 'exam', $this->exam, '<script>alert(1)</script> I can greet people.');
    $answer = Answer::where('questions_id', $this->examQuestion->id)->first();
    expect($answer->user_points)->toBeNull();
    $this->get('/student/download/'.$this->subject->id)->assertForbidden();
    $this->actingAs($this->teacher)->get('/assesment/detail/exam/'.$this->exam->id.'/'.$this->student->id)
        ->assertOk()->assertDontSee('<script>alert(1)</script>', false)->assertSee('&lt;script&gt;', false);
    $this->postJson('/assesment/answer/'.$answer->id.'/grade', ['score' => 21])->assertUnprocessable();
    $this->post('/assesment/answer/'.$answer->id.'/grade', ['score' => 0])->assertRedirect();
    expect(app(LearningReport::class)->subject($this->student, $this->subject->fresh())['score'])->toBe(50.0);
    $this->actingAs($this->student)->get('/student/download/'.$this->subject->id)->assertOk();
});

test('historical reconciliation preserves visits verifies complete evidence and is idempotent', function () {
    $before = CarbonImmutable::now()->subDay();
    UserModul::create(['user_id' => $this->student->id, 'module_id' => $this->module->id, 'date' => $before->toDateString()]);
    foreach ([$this->preQuestion, $this->postQuestion] as $question) {
        DB::table('answers')->insert(['user_id' => $this->student->id, 'questions_id' => $question->id,
            'user_answers' => 'a', 'user_points' => 999, 'created_at' => $before->subHour(), 'updated_at' => $before->subHour()]);
    }
    $reconciler = app(LegacyProgressReconciler::class);
    expect($reconciler->run($before, false)['modules_verified'])->toBe(1);
    expect(UserModul::first()->completed_at)->toBeNull();
    expect($reconciler->run($before, true))->toBe(['tests_verified' => 2, 'modules_verified' => 1, 'answers_scored' => 2]);
    expect($reconciler->run($before, true))->toBe(['tests_verified' => 0, 'modules_verified' => 0, 'answers_scored' => 0]);
    expect(Answer::first()->user_points)->toBe(10);
    expect($this->student->completed_exams()->count())->toBe(0);
    $this->assertDatabaseCount('user_moduls', 1);
});

test('historical empty visits partial answers and recent unsent work stay incomplete', function () {
    $before = CarbonImmutable::now()->subDay();
    UserModul::create(['user_id' => $this->student->id, 'module_id' => $this->module->id, 'date' => $before->toDateString()]);
    Answer::forceCreate(['user_id' => $this->student->id, 'questions_id' => $this->preQuestion->id, 'user_answers' => 'a']);
    $counts = app(LegacyProgressReconciler::class)->run($before, true);
    expect($counts['modules_verified'])->toBe(0)->and($counts['tests_verified'])->toBe(0);
    expect(UserModul::first()->completed_at)->toBeNull();
});

test('result page supports subjects without an exam', function () {
    $this->exam->delete();
    $this->actingAs($this->student)->get('/student/result')->assertOk()->assertSee('Ujian belum tersedia');
    $this->get('/student/subject')->assertOk();
    $this->get('/student/dashboard')->assertOk();
});

function lmsConversation($case): ConversationSession
{
    $module = Module::create(['title' => 'Cafe', 'description' => 'Coffee', 'content' => '3', 'order_id' => 2, 'subjects_id' => $case->subject->id]);
    $scenario = ConversationScenario::create(['module_id' => $module->id, 'avatar_id' => 0, 'title' => 'Cafe',
        'situation_description' => 'At the cafe', 'max_turn' => 2, 'bot_role' => 'Barista', 'user_role' => 'Customer',
        'learning_goal' => 'Order coffee', 'difficulty_level' => 'beginner', 'initial_message' => 'Hello!']);
    $session = ConversationSession::create(['user_id' => $case->student->id, 'scenario_id' => $scenario->id, 'status' => 'completed']);
    $session->messages()->create(['sender' => 'user', 'message_text' => 'One coffee, please.']);
    UserModul::create(['user_id' => $case->student->id, 'module_id' => $module->id, 'date' => today()->toDateString(), 'completed_at' => now()]);
    return $session;
}

test('conversation assessment validates rubric and falls back on malformed provider output', function () {
    $session = lmsConversation($this);
    config(['conversation.demo' => false, 'conversation.providers' => ['gemini', 'groq'], 'services.gemini.api_key' => 'test', 'services.groq.api_key' => 'test']);
    $json = json_encode(['goal' => 20, 'relevance' => 23, 'vocabulary' => 18, 'grammar' => 22, 'feedback' => 'Tujuan tercapai. Latih variasi kosakata.']);
    Http::fake(['*generativelanguage*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => '{"score":100}']]]]]]),
        '*api.groq.com*' => Http::response(['choices' => [['message' => ['content' => $json]]]])]);
    (new GradeConversation($session->id))->handle(app(ConversationAssessment::class), app(ConversationAi::class));
    expect($session->fresh()->assessment_status)->toBe('graded')->and($session->fresh()->assessment['score'])->toBe(83);
    Http::assertSentCount(2);
    (new GradeConversation($session->id))->handle(app(ConversationAssessment::class), app(ConversationAi::class));
    Http::assertSentCount(2);
    expect(app(ConversationAssessment::class)->parse('{"goal":26,"relevance":25,"vocabulary":25,"grammar":25,"feedback":"ok"}'))->toBeNull();
});

test('failed AI grading stays pending review and never replaces a teacher grade', function () {
    $session = lmsConversation($this);
    config(['conversation.demo' => false, 'conversation.providers' => []]);
    expect(fn () => (new GradeConversation($session->id))->handle(app(ConversationAssessment::class), app(ConversationAi::class)))->toThrow(RuntimeException::class);
    expect($session->fresh()->assessment_status)->toBe('needs_review')->and($session->fresh()->assessment)->toBeNull();
    $otherTeacher = lmsActor(2, $this->otherSchool, 'TeacherBeta');
    $this->actingAs($otherTeacher)->post('/assesment/conversation/'.$session->id.'/grade', ['score' => 90, 'feedback' => 'Well done'])->assertNotFound();
    $this->actingAs($this->teacher)->post('/assesment/conversation/'.$session->id.'/grade', ['score' => 90, 'feedback' => 'Well done'])->assertRedirect();
    (new GradeConversation($session->id))->handle(app(ConversationAssessment::class), app(ConversationAi::class));
    expect($session->fresh()->assessment['score'])->toBe(90)->and($session->fresh()->graded_by)->toBe($this->teacher->id);
    Http::assertNothingSent();
});

test('final score counts each module and the exam once including conversation grades', function () {
    lmsRegularComplete($this);
    $session = lmsConversation($this);
    $this->actingAs($this->student);
    lmsFinish($this, 'exam', $this->exam, 'b');
    expect(app(LearningReport::class)->subject($this->student, $this->subject->fresh())['ready'])->toBeFalse();
    $this->actingAs($this->teacher)->post('/assesment/conversation/'.$session->id.'/grade', ['score' => 80, 'feedback' => 'Good progress'])->assertRedirect();
    $report = app(LearningReport::class)->subject($this->student, $this->subject->fresh());
    expect($report['score'])->toBe(60.0)->and($report['ready'])->toBeTrue();
});

test('question editor persists essay maximum and scopes questions to their test', function () {
    $this->actingAs($this->admin)->get('/master/pretest/question/add?pretest_id='.$this->pre->id)->assertOk();
    $this->get('/master/exam/question/'.$this->examQuestion->id)->assertOk();
    $this->post('/master/question-bank/save/pretest', ['parent_id' => $this->pre->id, 'number' => 2,
        'type' => 2, 'question' => 'Write a greeting', 'point_essay' => 20])->assertRedirect();
    $this->assertDatabaseHas('questions', ['pretest_id' => $this->pre->id, 'number' => 2, 'point_essay' => 20]);
    $this->post('/master/question-bank/save/pretest', ['parent_id' => $this->pre->id, 'id' => $this->examQuestion->id,
        'number' => 2, 'type' => 2, 'question' => 'Changed', 'point_essay' => 20])->assertNotFound();
    $this->postJson('/master/question-bank/save/pretest', ['parent_id' => $this->pre->id,
        'number' => 2, 'type' => 2, 'question' => 'Write a greeting'])->assertUnprocessable();
});

test('video material accepts youtube links and rejects arbitrary embedded hosts', function () {
    $this->module->update(['content' => '2']);
    DB::table('videos')->insert(['title' => 'Video', 'description' => 'Watch', 'link' => 'https://youtu.be/dQw4w9WgXcQ',
        'modules_id' => $this->module->id]);
    $this->actingAs($this->student);
    lmsFinish($this, 'pretest', $this->pre);
    $this->get('/student/module/'.$this->module->id.'/content')->assertOk()->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', false);
    $this->post('/student/module/'.$this->module->id.'/complete-content')->assertRedirect();
    expect(app(\App\Services\YoutubeVideo::class)->embedUrl('https://evil.test/watch?v=dQw4w9WgXcQ'))->toBeNull();
});

test('duplicate historical answers do not inflate report scores and deleted answers are excluded', function () {
    lmsRegularComplete($this);
    $original = Answer::where('questions_id', $this->preQuestion->id)->first();
    $replacement = Answer::forceCreate(['user_id' => $this->student->id, 'questions_id' => $this->preQuestion->id,
        'user_answers' => 'b', 'user_points' => 999, 'graded_at' => now()]);
    expect(app(LearningReport::class)->module($this->student, $this->module->fresh())['score'])->toBe(50.0);
    $replacement->delete();
    expect(app(LearningReport::class)->module($this->student, $this->module->fresh())['score'])->toBe(100.0);
});

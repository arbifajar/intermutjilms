<?php

use App\Models\ConversationScenario;
use App\Models\ConversationSession;
use App\Models\Module;
use App\Models\User;
use App\Services\ConversationAi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(function () {
    Http::preventStrayRequests();
    config([
        'conversation.demo' => false,
        'conversation.tts_enabled' => false,
        'conversation.providers' => ['gemini', 'groq', 'openai'],
        'services.gemini.api_key' => 'test-gemini',
        'services.groq.api_key' => 'test-groq',
        'services.openai.api_key' => 'test-openai',
    ]);
    DB::table('accesses')->insert(['id' => 3, 'name' => 'Student']);
    $school = DB::table('schools')->insertGetId(['name' => 'School', 'address' => 'Test', 'phone' => '123', 'email' => 'school@example.test']);
    $subject = DB::table('subjects')->insertGetId(['name' => 'English', 'description' => 'Practice']);
    DB::table('enrollments')->insert(['school_id' => $school, 'subject_id' => $subject]);
    $this->student = User::forceCreate(['access_id' => 3, 'name' => 'Learner', 'username' => 'learner', 'password' => 'password']);
    DB::table('profiles')->insert([
        'user_id' => $this->student->id, 'school_id' => $school, 'first_name' => 'Learner', 'last_name' => 'Test',
        'email' => 'student@example.test', 'contacts' => '123', 'address' => 'Test', 'gender' => 'female',
    ]);
    $this->module = Module::create(['title' => 'At a cafe', 'description' => 'Order coffee', 'content' => '3', 'order_id' => 1, 'subjects_id' => $subject]);
    $this->scenario = ConversationScenario::create([
        'module_id' => $this->module->id, 'avatar_id' => 0, 'title' => 'At a cafe', 'situation_description' => 'You are ordering coffee.',
        'max_turn' => 3, 'bot_role' => 'Barista', 'user_role' => 'Customer', 'learning_goal' => 'Order a coffee and pay.',
        'initial_message' => 'Hello, what would you like?', 'difficulty_level' => 'beginner',
    ]);
    $this->actingAs($this->student);
    $this->sessionId = $this->postJson('/conversation/start/'.$this->scenario->id)->assertOk()->json('session_id');
});

function chatPayload(array $overrides = []): array
{
    return array_merge(['message_text' => 'One coffee, please.', 'request_id' => (string) Str::uuid(), 'audio_enabled' => false], $overrides);
}

function chatReply(string $text = 'What size would you like?'): array
{
    return ['choices' => [['message' => ['content' => $text]]], 'usage' => ['prompt_tokens' => 100, 'completion_tokens' => 12, 'total_tokens' => 112]];
}

test('quota failure falls back and briefly skips the unavailable provider', function () {
    Http::fake([
        '*generativelanguage*' => Http::response(['error' => 'quota'], 429),
        '*api.groq.com*' => Http::response(chatReply()),
    ]);
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertOk()->assertJsonPath('turns_used', 1);
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertOk()->assertJsonPath('turns_used', 2);
    Http::assertSentCount(3);
    expect(Http::recorded(fn ($request) => str_contains($request->url(), 'generativelanguage')))->toHaveCount(1);
});

test('connection timeout and empty reply fall through to openai', function () {
    Http::fake([
        '*generativelanguage*' => Http::failedConnection(),
        '*api.groq.com*' => Http::response(chatReply('')),
        '*api.openai.com*' => Http::response(chatReply('Here is your coffee.')),
    ]);
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertOk()->assertJsonPath('reply_text', 'Here is your coffee.');
    Http::assertSent(fn ($request) => str_contains($request->url(), 'api.openai.com') && $request['max_completion_tokens'] === 300);
});

test('all providers failing does not consume or persist a student turn', function () {
    Http::fake(['*' => Http::response([], 503)]);
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertStatus(503);
    $this->assertDatabaseCount('conversation_messages', 1);
    $this->assertDatabaseHas('conversation_sessions', ['id' => $this->sessionId, 'status' => 'active']);
    $this->assertDatabaseCount('user_moduls', 0);
});

test('unconfigured providers are skipped and configured order is honored', function () {
    config(['conversation.providers' => ['openai', 'gemini', 'groq'], 'services.openai.api_key' => null]);
    Http::fake(['*generativelanguage*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => 'Welcome!']]]]]])]);
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertOk()->assertJsonPath('reply_text', 'Welcome!');
    Http::assertSentCount(1);
    Http::assertSent(fn ($request) => $request->hasHeader('x-goog-api-key', 'test-gemini') && !str_contains($request->url(), 'test-gemini'));
});

test('a repeated request returns the stored reply without another charge or turn', function () {
    Http::fake(['*' => Http::response(chatReply('Goodbye! CONVERSATION_END'))]);
    config(['conversation.providers' => ['groq']]);
    $payload = chatPayload();
    $this->postJson('/conversation/send/'.$this->sessionId, $payload)->assertOk()->assertJsonPath('is_completed', true);
    $this->postJson('/conversation/send/'.$this->sessionId, $payload)->assertOk()->assertJsonPath('reply_text', 'Goodbye!');
    Http::assertSentCount(1);
    $this->assertDatabaseCount('conversation_messages', 3);
    $this->assertDatabaseCount('user_moduls', 1);
    $this->assertDatabaseHas('conversation_sessions', ['id' => $this->sessionId, 'score' => null]);
});

test('last allowed turn completes the module even without an end marker', function () {
    \Illuminate\Support\Facades\Queue::fake();
    $this->scenario->update(['max_turn' => 1]);
    config(['conversation.providers' => ['groq']]);
    Http::fake(['*api.groq.com*' => Http::response(chatReply('Thank you. Goodbye!'))]);
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertOk()->assertJsonPath('is_completed', true);
    $this->assertDatabaseHas('user_moduls', ['user_id' => $this->student->id, 'module_id' => $this->module->id]);
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertStatus(409);
    Http::assertSentCount(1);
    \Illuminate\Support\Facades\Queue::assertPushed(\App\Jobs\GradeConversation::class);
});

test('the scripted opening is retained so the first student reply has context', function () {
    $session = ConversationSession::with('scenario')->find($this->sessionId);
    $messages = app(ConversationAi::class)->messages($session, 'A coffee, please.', 2);
    expect(array_column($messages, 'content'))->toContain($this->scenario->initial_message);
});

test('refresh resumes the existing transcript and does not mark a module completed', function () {
    $this->postJson('/conversation/start/'.$this->scenario->id)->assertOk()
        ->assertJsonPath('session_id', $this->sessionId)->assertJsonCount(1, 'messages');
    $this->get('/student/module/'.$this->module->id)->assertOk()->assertSee('conversation-room');
    $this->assertDatabaseCount('conversation_sessions', 1);
    $this->assertDatabaseHas('user_moduls', ['user_id' => $this->student->id, 'module_id' => $this->module->id, 'completed_at' => null]);
});

test('another student cannot send to this session', function () {
    $other = User::forceCreate(['access_id' => 3, 'name' => 'Other', 'username' => 'other', 'password' => 'password']);
    $this->actingAs($other)->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertNotFound();
    Http::assertNothingSent();
});

test('school enrollment and preceding modules are checked on the server', function () {
    DB::table('enrollments')->delete();
    $this->postJson('/conversation/start/'.$this->scenario->id)->assertForbidden();
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertForbidden();
    DB::table('enrollments')->insert(['school_id' => $this->student->profile->school_id, 'subject_id' => $this->module->subjects_id]);
    Module::create(['title' => 'Previous', 'description' => 'Earlier', 'content' => '1', 'order_id' => 0, 'subjects_id' => $this->module->subjects_id]);
    $this->postJson('/conversation/start/'.$this->scenario->id)->assertForbidden();
    Http::assertNothingSent();
});

test('nonstudent users cannot start a student conversation', function () {
    DB::table('accesses')->insert(['id' => 2, 'name' => 'Teacher']);
    $this->student->forceFill(['access_id' => 2])->save();
    $this->postJson('/conversation/start/'.$this->scenario->id)->assertForbidden();
});

test('oversized blank and malformed requests are rejected before calling AI', function () {
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload(['message_text' => str_repeat('a', 1501)]))->assertUnprocessable();
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload(['message_text' => '   ']))->assertUnprocessable();
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload(['request_id' => 'bad']))->assertUnprocessable();
    Http::assertNothingSent();
});

test('concurrent sends are rejected while a session lock is held', function () {
    $lock = Cache::lock('conversation:send:'.$this->sessionId, 60);
    $lock->get();
    try {
        $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertStatus(409);
        Http::assertNothingSent();
    } finally {
        $lock->release();
    }
});

test('prompt history is bounded but the saved transcript remains complete', function () {
    $session = ConversationSession::with('scenario')->find($this->sessionId);
    for ($i = 0; $i < 30; $i++) {
        $session->messages()->create(['sender' => $i % 2 ? 'ai' : 'user', 'message_text' => str_repeat('word ', 1000)]);
    }
    $messages = app(ConversationAi::class)->messages($session, 'My latest reply', 2);
    expect(count($messages))->toBeLessThanOrEqual(14);
    expect(strlen(implode('', array_column(array_slice($messages, 1), 'content'))))->toBeLessThanOrEqual(10000);
    expect(end($messages)['content'])->toBe('My latest reply');
    expect($session->messages()->count())->toBe(31);
});

test('TTS failure leaves the saved text reply available', function () {
    config(['conversation.providers' => ['groq'], 'conversation.tts_enabled' => true, 'services.google_tts.api_key' => 'test-tts']);
    Http::fake(['*api.groq.com*' => Http::response(chatReply()), '*texttospeech*' => Http::response([], 503)]);
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload(['audio_enabled' => true]))
        ->assertOk()->assertJsonPath('audio_url', null)->assertJsonPath('turns_used', 1);
    $this->assertDatabaseCount('conversation_messages', 3);
});

test('public credential diagnostics have been removed', function () {
    $this->get('/debug-openai-env')->assertNotFound();
    $this->get('/test-gemini-models')->assertNotFound();
});

test('unavailable grading queue does not lose a completed conversation or trigger another AI call', function () {
    config(['conversation.providers' => ['groq']]);
    Http::fake(['*api.groq.com*' => Http::response(chatReply('Goodbye! CONVERSATION_END'))]);
    \Illuminate\Support\Facades\Bus::shouldReceive('dispatch')->once()->andThrow(new RuntimeException('Queue unavailable'));
    $payload = chatPayload();
    $this->postJson('/conversation/send/'.$this->sessionId, $payload)->assertOk()->assertJsonPath('is_completed', true);
    $this->assertDatabaseHas('conversation_sessions', ['id' => $this->sessionId, 'status' => 'completed', 'assessment_status' => 'needs_review']);
    $this->postJson('/conversation/send/'.$this->sessionId, $payload)->assertOk();
    Http::assertSentCount(1);
});

test('LM Studio supports a server without an API token and uses its documented payload', function () {
    config(['conversation.providers' => ['lmstudio'], 'services.lmstudio.base_url' => 'https://local-model.test/v1/',
        'services.lmstudio.api_key' => null, 'conversation.models.lmstudio' => 'school-model']);
    Http::fake(['https://local-model.test/v1/chat/completions' => Http::response(chatReply('What size would you like?'))]);
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertOk()->assertJsonPath('reply_text', 'What size would you like?');
    Http::assertSent(fn ($request) => $request->url() === 'https://local-model.test/v1/chat/completions'
        && $request['model'] === 'school-model' && $request['max_tokens'] === 300 && $request['stream'] === false
        && ! isset($request['max_completion_tokens']) && ! isset($request['reasoning_effort']) && ! $request->hasHeader('Authorization'));
});

test('LM Studio can authenticate and replay without a second inference', function () {
    config(['conversation.providers' => ['lmstudio'], 'services.lmstudio.base_url' => 'https://local-model.test/v1',
        'services.lmstudio.api_key' => 'test-local-token', 'conversation.models.lmstudio' => 'school-model']);
    Http::fake(['https://local-model.test/*' => Http::response(chatReply())]);
    $payload = chatPayload();
    $this->postJson('/conversation/send/'.$this->sessionId, $payload)->assertOk();
    $this->postJson('/conversation/send/'.$this->sessionId, $payload)->assertOk();
    Http::assertSentCount(1);
    Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer test-local-token'));
});

test('LM Studio failure falls back and its cooldown is scoped to the configured endpoint', function () {
    config(['conversation.providers' => ['lmstudio', 'groq'], 'services.lmstudio.base_url' => 'https://local-model.test/v1',
        'services.lmstudio.api_key' => null, 'conversation.models.lmstudio' => 'school-model']);
    Http::fake(['https://local-model.test/*' => Http::response([], 503),
        'https://replacement.test/*' => Http::response(chatReply()), '*api.groq.com*' => Http::response(chatReply())]);
    $ai = app(ConversationAi::class);
    $messages = [['role' => 'user', 'content' => 'Hello']];
    $ai->generate($messages, $this->sessionId);
    $ai->generate($messages, $this->sessionId);
    config(['services.lmstudio.base_url' => 'https://replacement.test/v1']);
    $ai->generate($messages, $this->sessionId);
    Http::assertSentCount(4);
    expect(Http::recorded(fn ($request) => str_contains($request->url(), 'local-model.test')))->toHaveCount(1);
    expect(Http::recorded(fn ($request) => str_contains($request->url(), 'replacement.test')))->toHaveCount(1);
});

test('invalid local endpoint is skipped and a token alone does not configure a model', function () {
    config(['conversation.providers' => ['lmstudio', 'groq'], 'services.lmstudio.base_url' => 'file:///etc/passwd',
        'services.lmstudio.api_key' => 'test', 'conversation.models.lmstudio' => 'school-model']);
    Http::fake(['*api.groq.com*' => Http::response(chatReply())]);
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertOk();
    Http::assertSentCount(1);
    config(['services.lmstudio.base_url' => 'https://local-model.test/v1', 'conversation.models.lmstudio' => '']);
    expect(app(ConversationAi::class)->isConfigured('lmstudio'))->toBeFalse();
});

test('shared AI time budget stops fallback after the deadline', function () {
    config(['conversation.providers' => ['lmstudio', 'groq'], 'services.lmstudio.base_url' => 'https://local-model.test/v1',
        'services.lmstudio.api_key' => null, 'conversation.models.lmstudio' => 'school-model', 'conversation.request_budget' => 1]);
    Http::fake(['https://local-model.test/*' => function () { usleep(1100000); return Http::response([], 503); }]);
    $this->postJson('/conversation/send/'.$this->sessionId, chatPayload())->assertStatus(503);
    Http::assertSentCount(1);
    $this->assertDatabaseCount('conversation_messages', 1);
});

test('configuration check accepts an unauthenticated local server and probes only that provider', function () {
    config(['conversation.providers' => ['lmstudio'], 'services.lmstudio.base_url' => 'https://local-model.test/v1',
        'services.lmstudio.api_key' => null, 'conversation.models.lmstudio' => 'school-model']);
    Http::fake(['https://local-model.test/*' => Http::response(chatReply('OK'))]);
    $this->artisan('conversation:check', ['--probe' => true])->assertSuccessful();
    Http::assertSentCount(1);
});

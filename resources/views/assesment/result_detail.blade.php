@extends('index')
@section('title', 'Penilaian Siswa')
@section('content')
<div class="container py-4">
<h4>{{ $title }}</h4><p>{{ $student->name }} · {{ $student->profile?->school?->name }}</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@if($session)
    <div class="card mb-3"><div class="card-body">
        <h5>Riwayat percakapan</h5>
        @foreach($session->messages->sortBy('id') as $message)
            <p><strong>{{ $message->sender === 'user' ? $student->name : 'Tutor' }}:</strong> {{ $message->message_text }}</p>
        @endforeach
        <p>Status nilai: {{ $session->assessment_status }} · {{ data_get($session->assessment, 'score', '—') }}</p>
        <p>{{ data_get($session->assessment, 'feedback') }}</p>
        <form method="POST" action="{{ route('assessment.conversation.grade', $session->id) }}">
            @csrf
            <label for="conversation-score">Nilai guru (0–100)</label>
            <input id="conversation-score" name="score" type="number" step="0.01" min="0" max="100" required class="form-control mb-2" value="{{ data_get($session->assessment, 'score') }}">
            <label for="conversation-feedback">Umpan balik</label>
            <textarea id="conversation-feedback" name="feedback" required maxlength="2000" class="form-control mb-2">{{ data_get($session->assessment, 'feedback') }}</textarea>
            <button class="btn btn-primary">Simpan penilaian guru</button>
        </form>
        @if($session->assessment_status !== 'graded')
        <form method="POST" action="{{ route('assessment.conversation.retry', $session->id) }}" class="mt-2">@csrf<button class="btn btn-outline-primary">Coba penilaian AI kembali</button></form>
        @endif
    </div></div>
@endif
@forelse($questions as $question)
    @php($answer = $answers->get($question->id))
    <div class="card mb-3"><div class="card-body">
        <p>{{ $question->label_type }} · Soal {{ $question->number }}</p>
        <div>{!! $question->question !!}</div>
        <p class="mt-3"><strong>Jawaban siswa:</strong> {{ $question->type == 2 ? $answer?->essay_answer : $answer?->user_answers }}</p>
        <p>Nilai: {{ $answer?->graded_at ? $answer->user_points : 'Belum dinilai / belum dijawab' }} / {{ app(\App\Services\LearningReport::class)->maximum($question) }}</p>
        @if($question->type == 2 && $answer)
            <form method="POST" action="{{ route('assessment.answer.grade', $answer->id) }}" class="d-flex flex-wrap gap-2 align-items-end">
                @csrf
                <div><label for="score-{{ $answer->id }}">Nilai esai</label><input class="form-control" id="score-{{ $answer->id }}" type="number" name="score" min="0" max="{{ $question->point_essay }}" value="{{ $answer->user_points }}" required></div>
                <button class="btn btn-primary">Simpan nilai</button>
            </form>
        @endif
    </div></div>
@empty
    @unless($session)<p>Belum ada jawaban atau percakapan yang selesai.</p>@endunless
@endforelse
</div>
@endsection

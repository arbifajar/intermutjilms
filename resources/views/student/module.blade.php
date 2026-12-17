@extends($module->content == 3 ? 'layouts.conversation' : 'index')
@section('title', 'Student Module')
@section('content')
@if($module->content == 3)
    @include('components.conversation')
@else
<div class="container py-4">
    <h4>{{ $module->title }}</h4>
    <p class="text-muted">{{ $module->subject->name }}</p>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <nav class="d-flex gap-2 flex-wrap mb-4" aria-label="Tahap pembelajaran">
            @foreach(['pre' => '1. Pretest', 'content' => '2. Materi', 'post' => '3. Posttest'] as $key => $label)
                @if($key === 'pre' || ($key === 'content' && $preDone) || ($key === 'post' && $preDone && $contentDone))
                    <a class="btn {{ $step === $key ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('module.step', [$module->id, $key]) }}" @if($step === $key) aria-current="step" @endif>{{ $label }}</a>
                @else
                    <span class="btn btn-light disabled" aria-disabled="true">{{ $label }} · Terkunci</span>
                @endif
            @endforeach
        </nav>
        <div class="card"><div class="card-body">
        @if($step === 'content')
            @php($material = $module->content == 1 ? $module->contents()->first() : $module->videos()->first())
            @if($material)
                <h5>{{ $material->title }}</h5>
                @if($module->content == 1)
                    <div class="learning-material">{!! $material->text !!}</div>
                @else
                    @php($videoUrl = app(\App\Services\YoutubeVideo::class)->embedUrl($material->link))
                    @if($videoUrl)
                        <div class="ratio ratio-16x9"><iframe src="{{ $videoUrl }}" title="{{ $material->title }}" allow="encrypted-media; picture-in-picture" allowfullscreen></iframe></div>
                    @else
                        <p class="alert alert-warning">Tautan video belum valid. Silakan hubungi guru.</p>
                    @endif
                @endif
                @if($module->content == 1 || $videoUrl)
                <form method="POST" action="{{ route('module.complete-content', $module->id) }}" class="mt-4">
                    @csrf
                    <button class="btn btn-success">{{ $contentDone ? 'Lanjut ke posttest' : 'Saya sudah mempelajari materi' }}</button>
                </form>
                @endif
            @else
                <p class="alert alert-warning">Materi belum tersedia. Silakan hubungi guru.</p>
            @endif
        @else
            @php($tests = $step === 'pre' ? $module->pretests : $module->posttests)
            @php($completedTests = $step === 'pre' ? $completedPretests : $completedPosttests)
            @forelse($tests as $test)
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom py-3">
                    <span>{{ $test->title }}</span>
                    @if($completedTests->contains($test->id))
                        <span class="badge bg-success">Selesai</span>
                    @elseif($test->questions->isNotEmpty())
                        <a class="btn btn-primary" href="{{ route('student.test.start', [$step === 'pre' ? 'pretest' : 'posttest', $test->id]) }}">Kerjakan</a>
                    @else
                        <span class="text-muted">Soal belum tersedia. Hubungi guru.</span>
                    @endif
                </div>
            @empty
                <p class="alert alert-warning">Tes belum disiapkan. Silakan hubungi guru.</p>
            @endforelse
            @if($step === 'pre' && $preDone)
                <a class="btn btn-success mt-3" href="{{ route('module.step', [$module->id, 'content']) }}">Lanjut ke materi</a>
            @elseif($step === 'post' && $postDone)
                <p class="alert alert-success mt-3">Modul selesai. Anda dapat melanjutkan pembelajaran.</p>
            @endif
        @endif
        </div></div>
    <a href="{{ route('student.subject') }}" class="btn btn-outline-secondary mt-3">Kembali ke topik</a>
</div>
@endif
@endsection

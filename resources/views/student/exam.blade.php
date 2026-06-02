@extends('index')
@section('title', 'Dashboard')
@section('content')
    <div class="container">
        <form action="{{ url('/student/exam/post') }}" method="post">
            @csrf
            <input type="hidden" name="exam_id" value="{{$exam->id}}">
            <h5 class="fw-bold">{{$exam->title}}</h5>
            @foreach ($exam->questions as $question)
            @php
            $answer = App\Models\Answer::where('user_id', Auth::user()->id)->where('questions_id', $question->id)->first();
            @endphp
            <div class="mb-3">
                <strong>{{$question->number}}. {!!$question->question!!}</strong>
                <div class="mt-1">
                    <div class="form-check">
                        <input type="radio" name="answer[{{ $question->id }}]" class="form-check-input" value="a" {{ isset($answer) && $answer->user_answers == 'a' ? 'checked' : '' }}>
                        <label class="form-check-label">{!!$question->option_a!!}</label>
                    </div>
                </div>
                <div class="mt-1">
                    <div class="form-check">
                        <input type="radio" name="answer[{{ $question->id }}]" class="form-check-input" value="b" {{ isset($answer) && $answer->user_answers == 'b' ? 'checked' : '' }}>
                        <label class="form-check-label">{!!$question->option_b!!}</label>
                    </div>
                </div>
                <div class="mt-1">
                    <div class="form-check">
                        <input type="radio" name="answer[{{ $question->id }}]" class="form-check-input" value="c" {{ isset($answer) && $answer->user_answers == 'c' ? 'checked' : '' }}>
                        <label class="form-check-label">{!!$question->option_c!!}</label>
                    </div>
                </div>
                <div class="mt-1">
                    <div class="form-check">
                        <input type="radio" name="answer[{{ $question->id }}]" class="form-check-input" value="d" {{ isset($answer) && $answer->user_answers == 'd' ? 'checked' : '' }}>
                        <label class="form-check-label">{!!$question->option_d!!}</label>
                    </div>
                </div>
                <div class="mt-1">
                    <div class="form-check">
                        <input type="radio" name="answer[{{ $question->id }}]" class="form-check-input" value="e" {{ isset($answer) && $answer->user_answers == 'e' ? 'checked' : '' }}>
                        <label class="form-check-label">{!!$question->option_e!!}</label>
                    </div>
                </div>
            </div>
            @endforeach
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
@endsection
@section('css')
<style>
    #sidebar.collapsed {
        display: none;
    }

    #sidebar {
        display: block; /* default visible state */
    }

</style>
@endsection
@section('js')
<script>
    // Jalankan segera
    const sidebar = document.querySelector('.pc-sidebar');
    if (sidebar) {
        sidebar.classList.add('pc-sidebar-hide');
    }
</script>
@endsection
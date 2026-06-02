@extends('index')
@section('title', 'Detail Result')

@section('content')
<div class="container mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">{{ $student->name }}</h4>
            <p class="text-muted">{{ $student->profile->school->name }} | {{ $title }}</p>
        </div>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Scoreboard
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="50%">Question</th>
                            <th width="30%">Student Answer</th>
                            <th width="15%" class="text-center">Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalScore = 0; @endphp
                        @foreach($questions as $index => $q)
                            @php 
                                $ans = $answers[$q->id] ?? null; 
                                $score = $ans->user_points ?? 0;
                                $totalScore += $score;
                                
                                // Logic Text Jawaban (Optional: Anda bisa sesuaikan dengan option_a, option_b, dll)
                                $answerText = $ans ? ($ans->user_answers ?? 'No Text') : '-';
                                if($ans && isset($q->type) && $q->type == 1) { // Jika PG
                                    $opt = 'option_' . $ans->user_answers;
                                    $answerText = "Option " . strtoupper($ans->user_answers) . ": " . strip_tags($q->$opt);
                                }
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{!! $q->question !!}</td>
                                <td>
                                    @if(!$ans)
                                        <span class="text-danger fst-italic">Not Answered</span>
                                    @else
                                        {!! $answerText !!}
                                    @endif
                                </td>
                                <td class="text-center fw-bold {{ $score > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $score }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold">TOTAL SCORE</td>
                            <td class="text-center fw-bold fs-5">{{ $totalScore }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
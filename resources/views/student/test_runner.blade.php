@extends('index')
@section('title', 'Exam Running')

@section('content')
<div class="container py-5">@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }} Gunakan tombol Previous untuk melengkapi jawaban yang belum terisi.</div>@endif
    
    {{-- Header Info --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-primary text-uppercase">{{ $type }}</span>
            <h4 class="fw-bold mt-1 mb-0">{{ $test->title }}</h4>
        </div>
        <div class="text-end">
            <span class="text-muted">Question</span>
            <h2 class="fw-bold">{{ $questions->currentPage() }} <span class="fs-6 text-muted">/ {{ $questions->total() }}</span></h2>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="row">
        <div class="col-lg-8 mx-auto">
            
            {{-- Form Wrapper --}}
            <form action="{{ route('student.test.save') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="test_id" value="{{ $testId }}">
                <input type="hidden" name="page" value="{{ $questions->currentPage() }}">
                
                {{-- Loop questions (hanya 1 karena pagination) --}}
                @foreach($questions as $question)
                    <input type="hidden" name="question_id" value="{{ $question->id }}">

                    <div class="card shadow-sm mb-4">
                        <div class="card-body p-4">
                            
                            {{-- Soal --}}
                            <div class="mb-4 fs-5">
                                {!! $question->question !!}
                            </div>

                            {{-- Pilihan Jawaban / Essay Input --}}
                            @if(isset($question->type) && $question->type == 2)
                                {{-- ESSAY --}}
                                <div class="form-group">
                                    <label class="fw-bold mb-2 d-flex justify-content-between align-items-center">
                                        Your Answer:
                                        
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-danger" id="btn-record" onclick="startDictation()">
                                                <i class="fas fa-microphone"></i> Record
                                            </button>
                                            <button type="button" class="btn btn-danger d-none" id="btn-stop" onclick="stopDictation()">
                                                <i class="fas fa-stop"></i> Stop
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary" onclick="resetAnswer()">
                                                <i class="fas fa-undo"></i> Reset
                                            </button>
                                        </div>
                                    </label>
                                    
                                    <textarea name="answer" required maxlength="10000" id="essay-answer" class="form-control" rows="8" placeholder="Type your answer here or use voice recording...">{{ $savedAnswer->essay_answer ?? '' }}</textarea>
                                    
                                    <div id="recording-status" class="text-danger small mt-2 d-none">
                                        <span class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
                                        Listening... Speak now.
                                    </div>
                                    <p class="text-muted small mt-1"><i class="fas fa-info-circle"></i> Click 'Record' to answer by voice. Browser permission required.</p>
                                </div>
                            @else
                                {{-- MULTIPLE CHOICE (Default) --}}
                                <div class="d-grid gap-2">
                                    @foreach(['a','b','c','d','e'] as $opt)
                                        @php $optLabel = "option_" . $opt; @endphp
                                        @if($question->$optLabel)
                                            <input type="radio" required class="btn-check" name="answer" value="{{ $opt }}" id="opt_{{ $opt }}" autocomplete="off"
                                                {{ (isset($savedAnswer) && $savedAnswer->user_answers == $opt) ? 'checked' : '' }}>
                                            
                                            <label class="btn btn-outline-secondary text-start p-3 border-2" for="opt_{{ $opt }}">
                                                <div class="d-flex">
                                                    <span class="fw-bold me-3 text-uppercase">{{ $opt }}.</span>
                                                    <div>{!! $question->$optLabel !!}</div>
                                                </div>
                                            </label>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                        </div>
                    </div>
                @endforeach

                {{-- Navigation Buttons --}}
                <div class="d-flex justify-content-between mt-4">
                    {{-- Previous Button --}}
                    @if(!$questions->onFirstPage())
                        <a href="{{ $questions->previousPageUrl() }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i> Previous
                        </a>
                    @else
                        <div></div> {{-- Spacer --}}
                    @endif

                    {{-- Next / Finish Button --}}
                    @if($questions->hasMorePages())
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            Save & Next <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    @else
                        <button type="submit" name="finish" value="1" class="btn btn-success btn-lg px-5" onclick="return confirm('Are you sure you want to finish the test?')">
                            <i class="fas fa-flag-checkered me-2"></i> Finish Test
                        </button>
                    @endif
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    // Variabel Global untuk Speech Recognition
    let recognition;
    const answerBox = document.getElementById('essay-answer');
    const btnRecord = document.getElementById('btn-record');
    const btnStop = document.getElementById('btn-stop');
    const statusText = document.getElementById('recording-status');

    // Cek Dukungan Browser
    if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        recognition = new SpeechRecognition();
        
        // Konfigurasi
        recognition.continuous = true; // Terus merekam meski ada jeda bicara
        recognition.interimResults = true; // Tampilkan hasil sementara
        recognition.lang = 'en-US'; // Set bahasa (bisa diganti en-US sesuai kebutuhan modul)

        // Event: Saat mulai merekam
        recognition.onstart = function() {
            btnRecord.classList.add('d-none');
            btnStop.classList.remove('d-none');
            statusText.classList.remove('d-none');
            answerBox.placeholder = "Listening...";
        };

        // Event: Saat ada hasil suara
        recognition.onresult = function(event) {
            let finalTranscript = '';
            let interimTranscript = '';

            for (let i = event.resultIndex; i < event.results.length; ++i) {
                if (event.results[i].isFinal) {
                    finalTranscript += event.results[i][0].transcript;
                } else {
                    interimTranscript += event.results[i][0].transcript;
                }
            }

            // Gabungkan teks yang sudah ada dengan teks baru (Append mode)
            // Logic ini bisa disesuaikan apakah mau replace atau append
            // Di sini kita append ke kursor (sederhananya append ke akhir)
            if (finalTranscript) {
                // Tambahkan spasi jika belum ada
                let currentText = answerBox.value;
                if(currentText.length > 0 && !currentText.endsWith(' ')) {
                    currentText += ' ';
                }
                answerBox.value = currentText + finalTranscript;
            }
        };

        // Event: Saat error
        recognition.onerror = function(event) {
            console.error("Speech Error: ", event.error);
            stopDictation();
            alert("Error accessing microphone: " + event.error);
        };

        // Event: Saat berhenti
        recognition.onend = function() {
            stopDictation();
        };

    } else {
        // Fallback jika browser tidak support
        if(btnRecord) {
            btnRecord.disabled = true;
            btnRecord.innerHTML = "Voice Not Supported";
            alert("Your browser does not support Speech-to-Text. Please use Chrome or Edge.");
        }
    }

    // Fungsi Mulai
    function startDictation() {
        if (recognition) {
            recognition.start();
        }
    }

    // Fungsi Berhenti
    function stopDictation() {
        if (recognition) {
            recognition.stop();
            btnRecord.classList.remove('d-none');
            btnStop.classList.add('d-none');
            statusText.classList.add('d-none');
            answerBox.placeholder = "Type your answer here...";
        }
    }

    // Fungsi Reset
    function resetAnswer() {
        if(confirm("Are you sure you want to clear your answer?")) {
            answerBox.value = "";
            stopDictation();
        }
    }
</script>
@endsection
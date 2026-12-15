@extends('index')
@section('title', 'Add/Edit Question')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">{{ $question->id ? 'Edit' : 'Add' }} Question</h3>
            <p class="text-muted mb-0">
                Type: <span class="badge bg-primary text-uppercase">{{ $type }}</span> 
                on <strong>{{ $parent->title ?? 'Untitled' }}</strong>
            </p>
        </div>

        {{-- 
            PERBAIKAN TOMBOL KEMBALI:
            Langsung arahkan ke halaman 'Question List' berdasarkan $type dan $parent->id.
            Tidak perlu logic if/else rumit.
        --}}
        <a href="{{ url('/master/question-bank/' . $type . '/' . $parent->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>

    {{-- 
               PERBAIKAN UTAMA: 
               Langsung gunakan route QuestionBankController.
               Tidak perlu if/else rumit karena $type sudah menampung 'pretest', 'posttest', atau 'exam'.
            --}}
            <form id="questionForm" action="{{ url('/master/question-bank/save/' . $type) }}" method="post" enctype="multipart/form-data">
                @csrf
                
                {{-- Kirim Parent ID sebagai 'parent_id' agar ditangkap Controller --}}
                <input type="hidden" name="parent_id" value="{{ $parent->id }}">

                {{-- Kirim Question ID jika sedang mode Edit --}}
                @if($question->id) 
                    <input type="hidden" name="id" value="{{ $question->id }}"> 
                @endif

    <div class="row">
        <div class="col-lg-8 col-md-12 mb-4">
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-question-circle me-2"></i>Question Content</h5>
                </div>
                <div class="card-body">
                    <div id="question_editor" style="height: 200px;">@if(isset($question->question)){!! $question->question !!}@endif</div>
                    <input type="hidden" name="question" id="question_input" @if(isset($question->question)) value="{{ $question->question }}" @endif/>
                </div>
            </div>

            <div id="multiple_choice_section" style="display: block;">
                <div class="card shadow-sm border-primary">
                    <div class="card-header bg-light">
                        <ul class="nav nav-tabs card-header-tabs" id="optionsTab" role="tablist">
                            @foreach(['a', 'b', 'c', 'd', 'e'] as $opt)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $opt == 'a' ? 'active' : '' }}" id="tab-{{ $opt }}" data-bs-toggle="tab" data-bs-target="#content-{{ $opt }}" type="button" role="tab">
                                    <strong>Option {{ strtoupper($opt) }}</strong>
                                </button>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="optionsTabContent">
                            @foreach(['a', 'b', 'c', 'd', 'e'] as $opt)
                            @php 
                                $pointKey = "point_$opt"; 
                                $optionKey = "option_$opt";
                                $editorId = "option_{$opt}_editor";
                                $inputId = "option_{$opt}_input";
                            @endphp
                            <div class="tab-pane fade {{ $opt == 'a' ? 'show active' : '' }}" id="content-{{ $opt }}" role="tabpanel">
                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-3">
                                        <label class="fw-bold text-success"><i class="fas fa-star me-1"></i> Points ({{ strtoupper($opt) }})</label>
                                    </div>
                                    <div class="col-md-9">
                                        <input type="number" min="0" name="{{ $pointKey }}" class="form-control" placeholder="Point value for this option"
                                            @if(isset($question->$pointKey)) value="{{ $question->$pointKey }}" @endif>
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label text-muted">Answer Content for Option {{ strtoupper($opt) }}</label>
                                    <div id="{{ $editorId }}" style="height: 150px;">@if(isset($question->$optionKey)){!! $question->$optionKey !!}@endif</div>
                                    <input type="hidden" name="{{ $optionKey }}" id="{{ $inputId }}" @if(isset($question->$optionKey)) value="{{ $question->$optionKey }}" @endif/>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div id="essay_section" style="display: none;">
                <div class="card shadow-sm border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-key me-2"></i>Essay Answer Key</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="keywords" class="form-label fw-bold">Keywords / Short Answer</label>
                            <label for="point_essay" class="form-label">Nilai maksimal esai</label>
                            <input type="number" id="point_essay" name="point_essay" min="1" max="1000" value="{{ old('point_essay', $question->point_essay ?? 100) }}" class="form-control mb-3">
                            <textarea name="keywords" id="keywords" rows="6" class="form-control" placeholder="Enter answer keywords or grading criteria here...">@if(isset($question->keywords)){{ $question->keywords }}@endif</textarea>
                            <small class="text-muted">Use commas or new lines to separate multiple keywords.</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-lg-4 col-md-12">
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Settings</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="type_selector" class="form-label fw-bold">Question Type</label>
                        <select name="type" id="type_selector" class="form-select form-select-lg mb-3">
                            <option value="1" @if(isset($question->type) && $question->type == 1) selected @endif>Multiple Choice</option>
                            <option value="2" @if(isset($question->type) && $question->type == 2) selected @endif>Essay</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="number" class="form-label fw-bold">Question Number</label>
                        <input type="number" min="1" name="number" id="number" class="form-control"
                            @if(isset($question->number)) value="{{ $question->number }}" @endif required />
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Save Question
                        </button>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-photo-video me-2"></i>Media Attachment</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label for="attachments" class="form-label fw-bold"><i class="fas fa-image me-1"></i> Image</label>
                        <input type="file" name="attachments" id="attachments" class="form-control mb-2">
                        
                        @if(isset($question->attachments) && $question->attachments != "")
                            <div class="alert alert-light border text-center p-2">
                                <img src="{{ asset('storage/images/' . $question->attachments) }}" class="img-thumbnail mb-2" style="max-height: 150px;">
                                <button type="button" class="btn btn-danger btn-sm w-100" onclick="deleteImage({{ $question->id }})">
                                    <i class="fas fa-trash me-1"></i> Remove Image
                                </button>
                            </div>
                        @endif
                    </div>
                    <hr>
                    <div class="mb-2">
                        <label for="audios" class="form-label fw-bold"><i class="fas fa-volume-up me-1"></i> Audio</label>
                        <input type="file" name="audios" id="audios" class="form-control mb-2">

                        @if(isset($question->audios) && $question->audios != "")
                            @php 
                                $audioPath = asset('storage/audios/' . $question->audios); 
                                $extension = pathinfo($question->audios, PATHINFO_EXTENSION);
                            @endphp
                            <div class="alert alert-light border p-2 text-center">
                                <audio controls class="w-100 mb-2">
                                    <source src="{{ $audioPath }}" type="audio/{{ $extension }}">
                                    Your browser does not support the audio element.
                                </audio>
                                <button type="button" class="btn btn-danger btn-sm w-100" onclick="deleteAudio({{ $question->id }})">
                                    <i class="fas fa-trash me-1"></i> Remove Audio
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div> </div>
    </form>
</div>
@endsection

@section('js')
<script>
    // 1. Initialize Quill
    const toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'],
        ['blockquote', 'code-block'],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        [{ 'script': 'sub'}, { 'script': 'super' }],
        ['image', 'formula'],
        ['clean']
    ];
    const quillConfig = { modules: { toolbar: toolbarOptions }, theme: 'snow' };

    // Init Editors
    const question = new Quill('#question_editor', quillConfig);
    
    // Simpan referensi editor opsi dalam object
    const optionEditors = {};
    ['a', 'b', 'c', 'd', 'e'].forEach(opt => {
        optionEditors[opt] = new Quill('#option_' + opt + '_editor', quillConfig);
    });

    // 2. Logic & Submit Handler (Dijalankan setelah DOM siap)
    document.addEventListener("DOMContentLoaded", function() {
        
        const typeSelector = document.getElementById('type_selector');
        const mcSection = document.getElementById('multiple_choice_section');
        const essaySection = document.getElementById('essay_section');
        
        // Selector Form menggunakan ID yang baru kita buat
        const form = document.getElementById('questionForm'); 

        // Toggle Logic
        function toggleQuestionType() {
            const selectedValue = typeSelector.value;
            if (selectedValue == '1') {
                mcSection.style.display = 'block';
                essaySection.style.display = 'none';
            } else {
                mcSection.style.display = 'none';
                essaySection.style.display = 'block';
            }
        }

        // Init Toggle
        if(typeSelector) {
            typeSelector.addEventListener('change', toggleQuestionType);
            toggleQuestionType();
        }

        // --- PERBAIKAN UTAMA DI SINI ---
        if (form) {
            form.addEventListener("submit", function (e) {
                // Debugging: Cek apakah event listener berjalan
                console.log("Form submitting...");

                // 1. Ambil Konten Soal
                const qContent = question.root.innerHTML;
                document.querySelector("#question_input").value = qContent;

                // 2. Cek apakah Mode Multiple Choice (Value 1)
                if (typeSelector && typeSelector.value == '1') {
                    ['a', 'b', 'c', 'd', 'e'].forEach(opt => {
                        // Ambil value dari editor opsi
                        const optContent = optionEditors[opt].root.innerHTML;
                        const inputField = document.querySelector("#option_" + opt + "_input");
                        
                        if(inputField) {
                            inputField.value = optContent;
                        } else {
                            console.error("Input field not found for option: " + opt);
                        }
                    });
                }
                
                // Form akan lanjut submit secara normal ke server...
            });
        } else {
            console.error("FORM ELEMENT NOT FOUND! Cek apakah tag <form id='questionForm'> ter-render di HTML.");
            alert("Error Sistem: Form tidak ditemukan. Silakan refresh atau hubungi admin.");
        }
    });

    // 3. Delete Functions (Tetap sama)
    function deleteImage(id) {
        if (!confirm("Are you sure you want to delete this image?")) return;
        fetch(`/master/question/${id}/delete-image`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        }).then(() => location.reload());
    }

    function deleteAudio(id) {
        if (!confirm("Are you sure you want to delete this audio?")) return;
        fetch(`/master/question/${id}/delete-audio`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        }).then(() => location.reload());
    }
</script>
@endsection

@extends('index')
@section('title', 'Student Module')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h4 class="fw-bold">{{ $module->title }}</h4>
        <p class="text-muted">Subject: {{ $module->subjects->name }}</p>
    </div>

    {{-- LOGIC BRANCHING: Type 3 (Conversation) vs Type 1/2 (Wizard) --}}
    
    @if($module->content == 3)
        <div class="card shadow-sm mb-4">
            <div class="card-body p-0">
                @include('components.conversation')
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <a href="{{ url('/student/subject') }}" class="btn btn-success btn-lg">
                <i class="fas fa-check-circle me-2"></i> Finish Module
            </a>
        </div>

    @else
        <div class="card mb-4 border-0">
            <div class="card-body p-0">
                <div class="d-flex w-100 wizard-container">
                    <div class="wizard-step {{ $step == 'pre' ? 'wizard-active' : '' }}">
                        <span class="d-block small text-uppercase text-muted">Step 1</span>
                        Pre-test
                    </div>
                    <div class="wizard-step {{ $step == 'content' ? 'wizard-active' : '' }}">
                        <span class="d-block small text-uppercase text-muted">Step 2</span>
                        Main Content
                    </div>
                    <div class="wizard-step {{ $step == 'post' ? 'wizard-active' : '' }}">
                        <span class="d-block small text-uppercase text-muted">Step 3</span>
                        Post-test
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">

                {{-- STEP 1: PRE-TEST (LOBBY) --}}
                @if ($step == 'pre')
                    <div class="row">
                        @foreach ($module->pretests as $pretest)
                            @php
                                // Cek apakah user sudah mengerjakan
                                $isDone = App\Models\UserExam::where('user_id', Auth::id())
                                        ->where('pretest_id', $pretest->id)->exists();
                            @endphp
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 shadow-sm border-start border-4 {{ $isDone ? 'border-success' : 'border-primary' }}">
                                    <div class="card-body">
                                        <h5 class="fw-bold">{{ $pretest->title }}</h5>
                                        <p class="text-muted mb-3"><i class="fas fa-list-ol me-1"></i> {{ $pretest->questions->count() }} Questions</p>
                                        
                                        @if($isDone)
                                            <button class="btn btn-success w-100" disabled>
                                                <i class="fas fa-check me-1"></i> Completed
                                            </button>
                                        @else
                                            <a href="{{ route('student.test.start', ['type' => 'pretest', 'id' => $pretest->id]) }}" 
                                            class="btn btn-primary w-100">
                                                <i class="fas fa-play me-1"></i> Start Pre-test
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    {{-- Logic Tombol Next Module (Hanya muncul jika semua pretest selesai) --}}
                    {{-- Anda bisa menambahkan logic PHP di controller module() untuk mengirim variable $allPretestDone --}}
                @endif

                {{-- STEP 2: CONTENT --}}
                @if ($step == 'content')
                    @if($module->content == 1)
                        {{-- Type 1: Text Thread --}}
                        @php
                            $content = App\Models\Content::where('modules_id', $module->id)->first();
                        @endphp
                        <div class="content-text">
                            {!! $content->text ?? '<p class="text-muted">No content available.</p>' !!}
                        </div>

                    @elseif($module->content == 2)
                        {{-- Type 2: Video --}}
                        @php
                            $content = App\Models\Video::where('modules_id', $module->id)->first();
                        @endphp
                        <div class="video-container text-center">
                            <h5 class="mb-3">Watch the Video</h5>
                            <div class="custom-yt-frame" id="myYoutubeVideo" data-url="{{ $content->link ?? '' }}"></div>
                            @if(!$content) <p class="text-danger">Video content not found.</p> @endif
                        </div>
                    @endif
                @endif

                {{-- STEP 3: POST-TEST --}}
                @if ($step == 'post')
                    <div class="row">
                        @foreach ($module->posttests as $posttest)
                            @php
                                // Cek apakah user sudah mengerjakan
                                $isDone = App\Models\UserExam::where('user_id', Auth::id())
                                        ->where('posttest_id', $posttest->id)->exists();
                            @endphp
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 shadow-sm border-start border-4 {{ $isDone ? 'border-success' : 'border-primary' }}">
                                    <div class="card-body">
                                        <h5 class="fw-bold">{{ $posttest->title }}</h5>
                                        <p class="text-muted mb-3"><i class="fas fa-list-ol me-1"></i> {{ $posttest->questions->count() }} Questions</p>
                                        
                                        @if($isDone)
                                            <button class="btn btn-success w-100" disabled>
                                                <i class="fas fa-check me-1"></i> Completed
                                            </button>
                                        @else
                                            <a href="{{ route('student.test.start', ['type' => 'posttest', 'id' => $posttest->id]) }}" 
                                            class="btn btn-primary w-100">
                                                <i class="fas fa-play me-1"></i> Start Pre-test
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    {{-- Logic Tombol Next Module (Hanya muncul jika semua pretest selesai) --}}
                    {{-- Anda bisa menambahkan logic PHP di controller module() untuk mengirim variable $allPretestDone --}}
                @endif

            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            @if($step == 'pre')
                <button class="btn btn-secondary disabled" disabled>
                    <i class="fas fa-arrow-left me-1"></i> Previous
                </button>
            @else
                <a href="{{ route('module.step', [$module->id, $prevStep]) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Previous
                </a>
            @endif

            @if ($step == 'post')
                <a href="{{ url('/student/subject') }}" class="btn btn-success btn-lg">
                    <i class="fas fa-check-circle me-1"></i> Finish Module
                </a>
            @else
                <a href="{{ route('module.step', [$module->id, $nextStep]) }}" class="btn btn-primary btn-lg">
                    Next <i class="fas fa-arrow-right ms-1"></i>
                </a>
            @endif
        </div>
    @endif

</div>
@endsection

@section('css')
<style>
    /* Wizard Styles */
    .wizard-container {
        background-color: #f8f9fa;
        border-radius: 8px;
        overflow: hidden;
    }

    .wizard-step {
        flex: 1;
        text-align: center;
        padding: 15px 10px;
        border-bottom: 4px solid #dee2e6;
        font-weight: 600;
        color: #6c757d;
        transition: all 0.3s ease;
    }

    .wizard-active {
        border-bottom: 4px solid #0d6efd;
        color: #0d6efd;
        background-color: #fff;
    }

    /* Video Frame Styles */
    .custom-yt-frame {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
        height: 0;
        overflow: hidden;
        background-color: #000;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .custom-yt-frame iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }

    /* Chat Styles (If needed for conversation component) */
    .chat-container {
        height: 80vh; /* Fixed height for chat */
        display: flex;
        flex-direction: column;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
    }
    .chat-header {
        padding: 15px;
        background-color: #0d6efd;
        color: white;
    }
    .chat-box {
        flex-grow: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 15px;
        background-color: #f8f9fa;
    }
    .message {
        max-width: 80%;
        padding: 10px 15px;
        border-radius: 15px;
        font-size: 0.95rem;
        line-height: 1.4;
        position: relative;
        word-wrap: break-word;
    }
    .message-in {
        align-self: flex-start;
        background-color: #e9ecef;
        color: #212529;
        border-bottom-left-radius: 2px;
    }
    .message-out {
        align-self: flex-end;
        background-color: #0d6efd;
        color: white;
        border-bottom-right-radius: 2px;
    }
    .time {
        display: block;
        font-size: 0.7rem;
        margin-top: 5px;
        opacity: 0.7;
        text-align: right;
    }
    .chat-input-area {
        padding: 15px;
        background-color: white;
        border-top: 1px solid #dee2e6;
    }
</style>
@endsection

@section('js')
<script>
    // Delete Confirmation Logic
    function deleteMessage(id) {
        if (confirm('Are you sure you want to delete this response?')) {
            window.location.href = "{{url('/student/conversation/delete/')}}/" + id;
        }
    }

    // YouTube Parser Logic (Run only if element exists)
    document.addEventListener("DOMContentLoaded", function() {
        var wrapper = document.getElementById('myYoutubeVideo');
        if (wrapper) {
            var rawLink = wrapper.getAttribute('data-url');

            // Function to extract Video ID
            function getId(url) {
                if(!url) return null;
                var regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
                var match = url.match(regExp);
                return (match && match[2].length === 11) ? match[2] : null;
            }

            var videoId = getId(rawLink);

            if (videoId) {
                var iframe = document.createElement('iframe');
                iframe.src = "https://www.youtube.com/embed/" + videoId;
                iframe.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture";
                iframe.allowFullscreen = true;
                wrapper.appendChild(iframe);
            } else {
                wrapper.innerHTML = "<div class='d-flex align-items-center justify-content-center h-100 text-white'><p>Invalid Video Link</p></div>";
            }
        }
    });
</script>
@endsection
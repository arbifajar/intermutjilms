<style>
    /* --- LAYOUT RESPONSIVE (DESKTOP vs MOBILE) --- */
    
    /* 1. Desktop Mode (Layar Lebar) */
    @media (min-width: 768px) {
        .avatar-pane {
            height: 100vh;
            overflow: hidden;
        }
        .avatar-img-responsive {
            max-height: 50vh !important;
            width: auto;
        }
        .chat-pane {
            height: 100vh;
        }
    }

    /* 2. Mobile Mode (Layar HP) */
    @media (max-width: 767.98px) {
        .main-container {
            height: 100dvh; /* Dynamic Viewport Height */
        }
        .avatar-pane {
            height: 40vh; /* Avatar ambil 40% layar atas */
            flex-shrink: 0;
        }
        .avatar-img-responsive {
            max-height: 160px !important; 
        }
        .chat-pane {
            height: 60vh; /* Chat ambil 60% sisa layar */
        }
    }

    /* --- UI ELEMENTS STYLING --- */
    .glass-effect {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .chat-bubble-user {
        background-color: #0d6efd;
        color: white;
        border-radius: 15px 15px 0 15px;
    }
    
    .chat-bubble-ai {
        background-color: #f8f9fa;
        color: #212529;
        border: 1px solid #dee2e6;
        border-radius: 15px 15px 15px 0;
    }

    /* Animasi Halus */
    .transition-all { transition: all 0.2s ease-in-out; }
    #avatar-img { transition: transform 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
</style>
<div class="container-fluid p-0 overflow-hidden bg-white main-container">
    <div class="row g-0 h-100">
        
        <div class="col-md-5 col-lg-4 d-flex flex-column position-relative text-white avatar-pane" 
             style="background: radial-gradient(circle at center, #2d3748 0%, #1a202c 100%); z-index: 10;">
            
            {{-- Status Indicator --}}
            <div class="position-absolute top-0 start-0 m-3">
                <span id="status-indicator" class="badge bg-success bg-opacity-75 glass-effect rounded-pill px-3 py-2">
                    <i class="fa fa-wifi me-1"></i> Connecting...
                </span>
            </div>

            <div class="flex-grow-1 d-flex flex-column justify-content-center align-items-center p-3 text-center">
                
                {{-- 1. Avatar Image --}}
                <div class="mb-3 position-relative">
                    <img id="avatar-img" 
                         src="{{ $scenario->avatar ? asset('storage/' . $scenario->avatar->path_idle) : asset('images/default-avatar.png') }}"
                         alt="AI Avatar" 
                         class="img-fluid avatar-img-responsive"
                         style="object-fit: contain; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.5));">
                </div>

                {{-- 2. Nametag & Gender --}}
                <div class="mb-3">
                    <span class="badge glass-effect rounded-pill px-4 py-2 fs-6 text-white">
                        @if($scenario->avatar && $scenario->avatar->gender == 'male')
                            <i class="fa fa-mars text-info me-2"></i>
                        @elseif($scenario->avatar && $scenario->avatar->gender == 'female')
                            <i class="fa fa-venus text-danger me-2"></i>
                        @else
                            <i class="fa fa-robot me-2"></i>
                        @endif
                        <span class="fw-bold tracking-wide">
                            {{ $scenario->avatar->name ?? $scenario->bot_role ?? 'AI Assistant' }}
                        </span>
                    </span>
                </div>

                {{-- 3. Scenario Context --}}
                <div class="w-100 px-3" style="max-width: 400px;">
                    <h3 class="fw-bold mb-3 text-white text-shadow text-uppercase" style="letter-spacing: 1px;">
                        {{ $scenario->title }}
                    </h3>
                    <div class="bg-black bg-opacity-25 rounded-3 p-3 border border-white border-opacity-10 text-start">
                        <small class="text-uppercase text-white-50 fw-bold d-block mb-1" style="font-size: 0.7rem;">SITUATION</small>
                        <p class="small mb-0 text-white-50 lh-sm">
                            {{ $scenario->situation_description }}
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <div class="col-md-7 col-lg-8 d-flex flex-column bg-light position-relative chat-pane">
            
            {{-- Chat History --}}
            <div id="chat-box" class="flex-grow-1 overflow-y-auto p-4" style="scroll-behavior: smooth;">
                <div class="d-flex justify-content-center mb-4">
                    <span class="badge bg-secondary bg-opacity-10 text-secondary fw-normal px-3 py-1 rounded-pill">
                        Session Started
                    </span>
                </div>
                {{-- Chat Bubbles akan dimasukkan di sini oleh JS --}}
            </div>

            {{-- Input Area --}}
            <div class="p-3 bg-white border-top shadow-lg z-2">
                
                {{-- Recording Status Feedback --}}
                <div id="recording-status" class="text-center text-danger fw-bold small mb-2 d-none">
                    <span class="spinner-grow spinner-grow-sm me-1"></span> Listening...
                </div>

                <div class="input-group input-group-lg bg-light rounded-pill border overflow-hidden p-1">
                    
                    {{-- Tombol Mic --}}
                    <button id="btn-record" class="btn btn-danger-subtle text-danger rounded-circle shadow-sm m-1 d-flex align-items-center justify-content-center transition-all" 
                            style="width: 50px; height: 50px;">
                        <i class="fa fa-microphone fs-5"></i>
                    </button>

                    {{-- Text Input --}}
                    <input type="text" id="text-input" 
                           class="form-control border-0 bg-transparent shadow-none px-3" 
                           placeholder="Type or speak..." autocomplete="off">

                    {{-- Tombol Kirim --}}
                    <button id="btn-send" class="btn btn-primary rounded-circle shadow-sm m-1 d-flex align-items-center justify-content-center transition-all" 
                            style="width: 50px; height: 50px;">
                        <i class="fa fa-paper-plane fs-5 ps-1"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
{{-- 
    CONFIGURATION SCRIPT 
    Disimpan di bawah agar tidak memblokir rendering HTML awal
--}}
<script>
    const submitButton = document.getElementById("sidebar-hide");
    submitButton.click();
    // alert('sidebar-closed');
</script>
<script>
    // 1. Data Dasar
    const SCENARIO_ID = {{ $scenario->id }};
    const CSRF_TOKEN  = '{{ csrf_token() }}';

    // 2. Data Avatar (Dynamic)
    // Menggunakan Blade PHP untuk mencetak string JS
    @if($scenario->avatar)
        const AVATAR_GENDER = "{{ $scenario->avatar->gender }}";
        const AVATAR_IDLE   = "{{ asset('storage/' . $scenario->avatar->path_idle) }}";
        const AVATAR_TALK   = "{{ asset('storage/' . $scenario->avatar->path_talking) }}";
    @else
        // Fallback jika tidak ada avatar
        const AVATAR_GENDER = "female";
        const AVATAR_IDLE   = "{{ asset('images/default-avatar.png') }}";
        const AVATAR_TALK   = "{{ asset('images/default-avatar.png') }}";
    @endif

    // 3. Routes URL
    // Mengganti placeholder :id dengan ID Skenario yang asli
    const URL_START = "{{ route('conversation.start', ':id') }}".replace(':id', SCENARIO_ID);
    const URL_SEND  = "{{ route('conversation.send', ':id') }}"; 
</script>
<script src="{{ asset('js/conversation-engine.js') }}"></script>
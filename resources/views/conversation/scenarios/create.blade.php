@extends('index')
@section('title', 'Add Scenario')

@section('css')
<style>
    /* Custom Style untuk Radio Button Avatar */
    .avatar-radio-input:checked + .avatar-radio-card {
        border-color: #0d6efd; /* Bootstrap Primary */
        background-color: #f0f8ff;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    .avatar-radio-card {
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .avatar-radio-card:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
    }
</style>
@endsection

@section('content')
<div class="container py-4" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-dark">Create New Scenario</h1>
        <a href="{{ url('/master/conversation/scenario/' . $module->id) }}" class="btn btn-secondary">Back</a>
    </div>

    {{-- Error Alert (Optional jika pakai cara Cara 1 sebelumnya) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ url('/master/conversation/scenario/store') }}" method="POST">
                @csrf
                <input type="hidden" name="module_id" value="{{$module->id}}">
                <div class="mb-3"><label class="form-label">Speaking speed override (optional)</label>
                <input class="form-control" type="number" name="tts_speed_override" min="0.7" max="1.3" step="0.05" value="{{ old('tts_speed_override', $scenario->tts_speed_override ?? '') }}" placeholder="Inherit avatar speed">
                @error('tts_speed_override') <div class="text-danger">{{ $message }}</div> @enderror</div>

                {{-- SECTION 1: BASIC INFO --}}
                <h5 class="fw-bold text-primary mb-3">1. Basic Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-8">
                        <label class="form-label">Topic Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Ordering Coffee" value="{{ old('title') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Difficulty</label>
                        <select name="difficulty_level" class="form-select" required>
                            <option value="beginner">Beginner (A1-A2)</option>
                            <option value="intermediate">Intermediate (B1-B2)</option>
                            <option value="advanced">Advanced (C1-C2)</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Situation Description</label>
                        <textarea name="situation_description" class="form-control" rows="2" placeholder="Describe the context..." required>{{ old('situation_description') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Max Turns</label>
                        <input type="number" name="max_turn" class="form-control" value="10">
                    </div>
                </div>

                <hr>

                {{-- SECTION 2: AVATAR & ROLE --}}
                <h5 class="fw-bold text-primary mb-3">2. Choose Your AI Character</h5>
                
                {{-- AVATAR SELECTOR GRID --}}
                <div class="mb-4">
                    <label class="form-label mb-2 fw-bold text-muted small text-uppercase">Select an Avatar</label>
                    
                    @if($avatars->isEmpty())
                        <div class="alert alert-warning">
                            <i class="fa fa-triangle-exclamation me-2"></i>
                            No avatars found. Please <a href="{{ route('avatar.create') }}">create an avatar</a> first.
                        </div>
                    @else
                        <div class="row row-cols-2 row-cols-md-4 g-3">
                            @foreach($avatars as $av)
                            <div class="col">
                                <label class="w-100 h-100">
                                    {{-- Hidden Radio --}}
                                    <input type="radio" name="avatar_id" value="{{ $av->id }}" class="avatar-radio-input d-none" required 
                                        onchange="autoFillRole('{{ $av->name }}')" {{ $loop->first ? 'checked' : '' }}>
                                    
                                    {{-- Visual Card --}}
                                    <div class="card h-100 border avatar-radio-card text-center p-2">
                                        <div class="d-flex align-items-center justify-content-center bg-light rounded mb-2" style="height: 100px;">
                                            <img src="{{ asset('storage/' . $av->path_idle) }}" class="mh-100 mw-100">
                                        </div>
                                        <div class="fw-bold small text-dark">{{ $av->name }}</div>
                                        <div class="text-xs text-muted" style="font-size: 0.75rem;">
                                            {{ $av->gender == 'male' ? '♂ Male' : '♀ Female' }}
                                        </div>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- ROLES INPUT --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">AI Role Name</label>
                        {{-- ID 'ai_role_input' dipakai JS untuk autofill --}}
                        <input type="text" name="ai_role" id="ai_role_input" class="form-control" placeholder="e.g. Barista" required>
                        <div class="form-text">You can rename the role (e.g., change "Officer Budi" to "Security Guard").</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Student Role</label>
                        <input type="text" name="user_role" class="form-control" placeholder="e.g. Customer" required>
                    </div>
                </div>

                {{-- SECTION 3: GOALS & START --}}
                <h5 class="fw-bold text-primary mb-3">3. Interaction Details</h5>
                <div class="mb-3">
                    <label class="form-label">Learning Goal (Objective)</label>
                    <input type="text" name="ai_goal" class="form-control" placeholder="e.g. Order a coffee and pay" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Initial Message (Greeting)</label>
                    <input type="text" name="initial_message" class="form-control" placeholder="e.g. Hi there! What can I get you?" required>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-success btn-lg px-5">Create Scenario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Fitur: Saat Avatar dipilih, otomatis isi nama Role AI dengan nama Avatar
    // Tapi user tetap bisa mengeditnya jika mau.
    function autoFillRole(name) {
        const input = document.getElementById('ai_role_input');
        // Hanya isi otomatis jika input masih kosong atau user belum mengetik custom
        // (Sederhananya: kita timpa saja biar cepat, user bisa edit lagi)
        input.value = name;
    }
</script>
@endsection
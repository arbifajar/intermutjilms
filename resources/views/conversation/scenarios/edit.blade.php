@extends('index')
@section('title', 'Edit Scenario')

@section('css')
<style>
    .avatar-radio-input:checked + .avatar-radio-card {
        border-color: #0d6efd;
        background-color: #f0f8ff;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    .avatar-radio-card { cursor: pointer; transition: all 0.2s ease; }
    .avatar-radio-card:hover { background-color: #f8f9fa; transform: translateY(-2px); }
</style>
@endsection

@section('content')
<div class="container py-4" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-dark">Edit Scenario</h1>
        <a href="{{ url('/master/conversation/scenario/' . $module->id) }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ url('/master/conversation/scenario/update/' . $scenario->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="module_id" value="{{$module->id}}">
                <div class="mb-3"><label class="form-label">Speaking speed override (optional)</label>
                <input class="form-control" type="number" name="tts_speed_override" min="0.7" max="1.3" step="0.05" value="{{ old('tts_speed_override', $scenario->tts_speed_override ?? '') }}" placeholder="Inherit avatar speed">
                @error('tts_speed_override') <div class="text-danger">{{ $message }}</div> @enderror</div>

                {{-- BASIC INFO --}}
                <h5 class="fw-bold text-primary mb-3">1. Basic Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-8">
                        <label class="form-label">Topic Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $scenario->title) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Difficulty</label>
                        <select name="difficulty_level" class="form-select" required>
                            <option value="beginner" {{ $scenario->difficulty_level == 'beginner' ? 'selected' : '' }}>Beginner</option>
                            <option value="intermediate" {{ $scenario->difficulty_level == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                            <option value="advanced" {{ $scenario->difficulty_level == 'advanced' ? 'selected' : '' }}>Advanced</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="situation_description" class="form-control" rows="2">{{ old('situation_description', $scenario->situation_description) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Max Turns</label>
                        <input type="number" name="max_turn" class="form-control" value="{{ old('max_turn', $scenario->max_turn) }}">
                    </div>
                </div>

                <hr>

                {{-- AVATAR SELECTION --}}
                <h5 class="fw-bold text-primary mb-3">2. AI Character</h5>
                <div class="mb-4">
                    <label class="form-label mb-2 fw-bold text-muted small text-uppercase">Selected Avatar</label>
                    <div class="row row-cols-2 row-cols-md-4 g-3">
                        @foreach($avatars as $av)
                        <div class="col">
                            <label class="w-100 h-100">
                                <input type="radio" name="avatar_id" value="{{ $av->id }}" class="avatar-radio-input d-none" 
                                    {{ $scenario->avatar_id == $av->id ? 'checked' : '' }}
                                    onchange="autoFillRole('{{ $av->name }}')">
                                
                                <div class="card h-100 border avatar-radio-card text-center p-2">
                                    <div class="d-flex align-items-center justify-content-center bg-light rounded mb-2" style="height: 100px;">
                                        <img src="{{ asset('storage/' . $av->path_idle) }}" class="mh-100 mw-100">
                                    </div>
                                    <div class="fw-bold small text-dark">{{ $av->name }}</div>
                                    <div class="text-xs text-muted">{{ $av->gender }}</div>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">AI Role Name</label>
                        <input type="text" name="ai_role" id="ai_role_input" class="form-control" value="{{ old('ai_role', $scenario->bot_role) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Student Role</label>
                        <input type="text" name="user_role" class="form-control" value="{{ old('user_role', $scenario->user_role) }}" required>
                    </div>
                </div>

                {{-- INTERACTION --}}
                <h5 class="fw-bold text-primary mb-3">3. Interaction</h5>
                <div class="mb-3">
                    <label class="form-label">Learning Goal</label>
                    <input type="text" name="ai_goal" class="form-control" value="{{ old('ai_goal', $scenario->learning_goal) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Initial Message</label>
                    <input type="text" name="initial_message" class="form-control" value="{{ old('initial_message', $scenario->initial_message) }}" required>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-lg px-5">Update Scenario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function autoFillRole(name) {
        document.getElementById('ai_role_input').value = name;
    }
</script>
@endsection
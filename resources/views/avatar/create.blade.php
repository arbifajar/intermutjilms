@extends('index')
@section('title', 'Add New Avatar')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-dark">Upload New Avatar</h1>
        <a href="{{ route('avatar.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('avatar.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Row 1: Basic Info --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Avatar Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Officer Budi" value="{{ old('name') }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Gender (Voice Type)</label>
                        <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                            <option value="" disabled selected>Select Gender</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male (Deep Voice)</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female (Normal Voice)</option>
                        </select>
                        <div class="form-text text-muted">Gender determines the AI voice pitch.</div>
                        @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    @include('avatar.voice-settings')
                    <div class="col-12">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Brief description of this character...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <hr class="my-4">

                {{-- Row 2: File Uploads with Preview --}}
                <div class="row g-4">
                    {{-- IDLE GIF --}}
                    <div class="col-md-6 text-center">
                        <label class="form-label fw-bold mb-3">Idle Animation (GIF)</label>
                        
                        <div class="card bg-light border-dashed mb-2 d-flex align-items-center justify-content-center" style="height: 200px; border: 2px dashed #ced4da;">
                            {{-- Placeholder --}}
                            <div id="placeholder-idle" class="text-muted">
                                <i class="fa-regular fa-image fa-3x mb-2"></i>
                                <p class="small mb-0">No file chosen</p>
                            </div>
                            {{-- Preview Image --}}
                            <img id="preview-idle" src="#" class="d-none h-100 w-auto p-2 object-fit-contain">
                        </div>

                        <input type="file" name="file_idle" class="form-control @error('file_idle') is-invalid @enderror" accept="image/gif, image/webp, image/png" required onchange="previewImage(this, 'idle')">
                        <div class="form-text">Shown when AI is listening.</div>
                        @error('file_idle') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- TALKING GIF --}}
                    <div class="col-md-6 text-center">
                        <label class="form-label fw-bold mb-3">Talking Animation (GIF)</label>
                        
                        <div class="card bg-light border-dashed mb-2 d-flex align-items-center justify-content-center" style="height: 200px; border: 2px dashed #ced4da;">
                            <div id="placeholder-talking" class="text-muted">
                                <i class="fa fa-microphone-lines fa-3x mb-2"></i>
                                <p class="small mb-0">No file chosen</p>
                            </div>
                            <img id="preview-talking" src="#" class="d-none h-100 w-auto p-2 object-fit-contain">
                        </div>

                        <input type="file" name="file_talking" class="form-control @error('file_talking') is-invalid @enderror" accept="image/gif, image/webp, image/png" required onchange="previewImage(this, 'talking')">
                        <div class="form-text">Shown when AI is speaking.</div>
                        @error('file_talking') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-5">
                    <button type="submit" class="btn btn-success px-5">
                        <i class="fa fa-save me-2"></i>Save Avatar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Simple JS for Preview --}}
<script>
    function previewImage(input, type) {
        const preview = document.getElementById('preview-' + type);
        const placeholder = document.getElementById('placeholder-' + type);
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                placeholder.classList.add('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
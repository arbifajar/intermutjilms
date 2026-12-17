@extends('index')
@section('title', 'Edit Avatar')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold text-dark">Edit Avatar</h1>
        <a href="{{ route('avatar.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i>Back
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('avatar.update', $avatar->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Avatar Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $avatar->name) }}" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="male" {{ $avatar->gender == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ $avatar->gender == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>

                    @include('avatar.voice-settings')
                    <div class="col-12">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description', $avatar->description) }}</textarea>
                    </div>
                </div>

                <hr class="my-4">

                <div class="row g-4">
                    {{-- IDLE GIF --}}
                    <div class="col-md-6 text-center">
                        <label class="form-label fw-bold mb-3">Idle Animation</label>
                        <div class="card bg-light mb-2 d-flex align-items-center justify-content-center" style="height: 200px;">
                             {{-- Tampilkan gambar lama secara default --}}
                            <img id="preview-idle" src="{{ asset('storage/' . $avatar->path_idle) }}" class="h-100 w-auto p-2 object-fit-contain">
                        </div>
                        <input type="file" name="file_idle" class="form-control" accept="image/*" onchange="previewImage(this, 'idle')">
                        <div class="form-text text-muted">Leave empty to keep current image.</div>
                    </div>

                    {{-- TALKING GIF --}}
                    <div class="col-md-6 text-center">
                        <label class="form-label fw-bold mb-3">Talking Animation</label>
                        <div class="card bg-light mb-2 d-flex align-items-center justify-content-center" style="height: 200px;">
                            <img id="preview-talking" src="{{ asset('storage/' . $avatar->path_talking) }}" class="h-100 w-auto p-2 object-fit-contain">
                        </div>
                        <input type="file" name="file_talking" class="form-control" accept="image/*" onchange="previewImage(this, 'talking')">
                        <div class="form-text text-muted">Leave empty to keep current image.</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-5">
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="fa fa-save me-2"></i>Update Avatar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Gunakan script JS yang sama dengan Create --}}
<script>
    function previewImage(input, type) {
        const preview = document.getElementById('preview-' + type);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) { preview.src = e.target.result; }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
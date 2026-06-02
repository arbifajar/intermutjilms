@extends('index')
@section('title', 'Edit Profile')

@section('content')
<div class="container-fluid mt-4">
{{-- Debugging: Tampilkan semua error mentah --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0"><i class="fas fa-user-cog me-2"></i>My Profile</h3>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/profile/update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Account Settings</h5>
                    </div>
                    <div class="card-body text-center">
                        
                        <div class="mb-4">
                            @if($user->avatar)
                                <img src="{{ asset('storage/avatars/' . $user->avatar) }}" class="rounded-circle img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" class="rounded-circle img-thumbnail" style="width: 150px; height: 150px;">
                            @endif
                            <div class="mt-3">
                                <label for="avatar" class="form-label btn btn-sm btn-outline-primary">
                                    <i class="fas fa-camera me-1"></i> Change Photo
                                </label>
                                <input type="file" name="avatar" id="avatar" class="d-none" accept="image/*" onchange="previewImage(this)">
                                <p class="text-muted small mt-1">Allowed: JPG, PNG. Max: 2MB</p>
                            </div>
                        </div>

                        <div class="text-start">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Display Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Username</label>
                                <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Access Level (Role)</label>
                                <input type="text" class="form-control bg-light" value="{{ $user->access_id == 1 ? 'Administrator' : ($user->access_id == 2 ? 'Teacher' : 'Student') }}" disabled readonly>
                                <small class="text-muted"><i class="fas fa-lock me-1"></i> Cannot be changed</small>
                            </div>

                            <hr>
                            <h6 class="text-muted mb-3">Change Password (Optional)</h6>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-user-edit me-2"></i>Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">First Name</label>
                                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $user->profile->first_name ?? '') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Last Name</label>
                                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $user->profile->last_name ?? '') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->profile->email ?? '') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Phone / Contacts</label>
                                <input type="text" name="contacts" class="form-control" value="{{ old('contacts', $user->profile->contacts ?? '') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">School / Institution</label>
                            {{-- READ ONLY SCHOOL ID --}}
                            <input type="text" class="form-control bg-light" 
                                   value="{{ $user->profile && $user->profile->school ? $user->profile->school->name : 'Not Assigned' }}" 
                                   disabled readonly>
                            <small class="text-muted"><i class="fas fa-lock me-1"></i> Contact Admin to change school</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="male" {{ (old('gender', $user->profile->gender ?? '') == 'male') ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ (old('gender', $user->profile->gender ?? '') == 'female') ? 'selected' : '' }}>Female</option>
                                <option value="mechanics" {{ (old('gender', $user->profile->gender ?? '') == 'mechanics') ? 'selected' : '' }}>Mechanics</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Address</label>
                            <textarea name="address" class="form-control" rows="4">{{ old('address', $user->profile->address ?? '') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-save me-2"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@section('js')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                // Cari elemen img di dekat input file dan update src-nya
                $(input).closest('.mb-4').find('img').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
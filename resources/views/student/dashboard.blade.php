@extends('index')
@section('title', 'Student Dashboard')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white shadow-sm border-0" style="background: linear-gradient(45deg, #0d6efd, #0a58ca);">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="fw-bold mb-1">Welcome back, {{ explode(' ', $user->name)[0] }}! 👋</h2>
                        <p class="mb-0 opacity-75">You have made great progress. Keep it up!</p>
                    </div>
                    <div class="d-none d-md-block">
                        <i class="fas fa-graduation-cap fa-4x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="avatar bg-light-primary text-primary rounded-circle me-3 d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-book-open fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Enrolled Subjects</h6>
                        <h3 class="mb-0 fw-bold">{{ $totalSubjects }}</h3>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="avatar bg-light-success text-success rounded-circle me-3 d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-check-circle fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Modules Completed</h6>
                        <h3 class="mb-0 fw-bold">{{ $completedModules }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="avatar bg-light-warning text-warning rounded-circle me-3 d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-star fa-lg"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Average Score</h6>
                        <h3 class="mb-0 fw-bold">{{ number_format($myAverageScore, 1) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <h5 class="fw-bold mb-3">Continue Learning</h5>
            
            @if($lastAccessedModule)
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            @if($lastAccessedModule->module->content == 2) 
                                <img src="https://img.icons8.com/color/48/000000/youtube-play.png" alt="Video" width="48">
                            @else
                                <img src="https://img.icons8.com/color/48/000000/google-docs.png" alt="Doc" width="48">
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <small class="text-uppercase text-muted fw-bold">{{ $lastAccessedModule->module->subject->name ?? 'Subject' }}</small>
                            <h5 class="fw-bold mb-1">{{ $lastAccessedModule->module->title }}</h5>
                            <p class="text-muted small mb-0">Last accessed: {{ \Carbon\Carbon::parse($lastAccessedModule->updated_at)->diffForHumans() }}</p>
                        </div>
                        <div>
                            {{-- Ganti URL ini ke route detail modul siswa nanti --}}
                            <a href="{{ route('student.subject') }}" class="btn btn-primary rounded-pill px-4">Resume <i class="fas fa-play ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="card shadow-sm border-0 border-start border-4 border-info bg-light">
                <div class="card-body">
                    <p class="mb-0 text-muted"><i class="fas fa-info-circle me-2"></i> You haven't started any module yet. Pick a subject to start!</p>
                </div>
            </div>
            @endif

            <h5 class="fw-bold mb-3 mt-4">My Subjects</h5>
            <div class="card shadow-sm border-0">
                <div class="list-group list-group-flush">
                    @foreach($mySubjects as $subject)
                    <div class="list-group-item p-3 d-flex justify-content-between align-items-center action-hover">
                        <div class="d-flex align-items-center">
                            <div class="avatar bg-light rounded me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <span class="fw-bold text-primary">{{ substr($subject->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $subject->name }}</h6>
                                <small class="text-muted">{{ Str::limit($subject->description, 50) }}</small>
                            </div>
                        </div>
                        <a href="{{ url('/student/subject/' . $subject->id) }}" class="btn btn-sm btn-outline-secondary">View Modules</a>
                    </div>
                    @endforeach
                </div>
                <div class="card-footer bg-white text-center py-2">
                    <a href="{{ url('/student/my-learning') }}" class="text-decoration-none small fw-bold">View All Subjects</a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center pt-5 pb-4">
                    @php
                        $avatarUrl = $user->avatar ? asset('storage/avatars/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name);
                    @endphp
                    <img src="{{ $avatarUrl }}" class="rounded-circle mb-3 border shadow-sm" width="80" height="80" style="object-fit: cover;">
                    <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
                    <p class="text-muted small">{{ $user->profile->school->name ?? 'Student' }}</p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary rounded-pill px-4">Edit Profile</a>
                </div>
            </div>

            <div class="card bg-warning text-dark border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="fas fa-lightbulb me-2"></i>Quote of the Day</h6>
                    <p class="small mb-0 fst-italic">"{{$quotes->quote}}" - {{$quotes->author}}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('index')
@section('title', 'Enrollment Management')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Enrollment Management</h3>
            <p class="text-muted mb-0">Manage subject access for partner schools.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-book-reader me-2"></i>Select Subject</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="10%">ID</th>
                            <th width="30%">Subject Name</th>
                            <th width="40%">Description</th>
                            <th width="20%" class="text-end">Enrolled Schools</th>
                            <th width="10%" class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $subject)
                        <tr>
                            <td class="text-muted">#{{$subject->id}}</td>
                            <td class="fw-bold">{{$subject->name}}</td>
                            <td class="text-muted small">{{ Str::limit($subject->description, 60) ?: '-' }}</td>
                            <td class="text-end">
                                <span class="badge bg-info text-dark rounded-pill px-3">
                                    {{ $subject->enrollments_count }} Schools
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{url('/enrollment/subject/' . $subject->id)}}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                    Manage <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No subjects found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-3">
                {{$subjects->links('pagination::bootstrap-5')}}
            </div>
        </div>
    </div>
</div>
@endsection
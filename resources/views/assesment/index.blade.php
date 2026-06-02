@extends('index')
@section('title', 'Assessment Management')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Assessment Management</h3>
            <p class="text-muted mb-0">Monitor student performance per subject.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-book me-2"></i>Select Subject</h5>
        </div>
        <div class="card-body">
            
            {{-- Search Bar (Optional, jika controller mendukung filter) --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <form action="" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search subject..." disabled>
                            <button class="btn btn-outline-secondary" type="button"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="10%" class="text-center">ID</th>
                            <th width="30%">Subject Name</th>
                            <th width="40%">Description</th>
                            <th width="20%" class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $subject)
                        <tr>
                            <td class="text-center text-muted">#{{$subject->id}}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-light-primary text-primary rounded me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                        <i class="fas fa-book-open"></i>
                                    </div>
                                    <span class="fw-bold">{{$subject->name}}</span>
                                </div>
                            </td>
                            <td class="text-muted small">
                                {{ Str::limit($subject->description, 80) ?: '-' }}
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ url('/assesment/subject/' . $subject->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                    Open Assessment <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">No subjects found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination jika controller menggunakan paginate --}}
            <div class="d-flex justify-content-end mt-3">
                @if(method_exists($subjects, 'links'))
                    {{ $subjects->links('pagination::bootstrap-5') }}
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
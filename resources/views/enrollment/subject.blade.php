@extends('index')
@section('title', 'Manage Subject Enrollment')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Enrollment: {{ $subject->name }}</h3>
            <p class="text-muted mb-0">List of schools authorized to access this subject.</p>
        </div>
        <div>
            <a href="{{url('/enrollment')}}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEnrollmentModal">
                <i class="fas fa-plus me-1"></i> Add School
            </button>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="30%">School Name</th>
                            <th width="25%">Contact Email</th>
                            <th width="20%">Phone</th>
                            <th width="20%" class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enrollments as $enrollment)
                        <tr>
                            <td class="text-muted">#{{$enrollment->school->id}}</td>
                            <td class="fw-bold">
                                <i class="fas fa-school text-secondary me-2"></i>{{$enrollment->school->name}}
                            </td>
                            <td>{{$enrollment->school->email}}</td>
                            <td>{{$enrollment->school->phone}}</td>
                            <td class="text-end">
                                <button class="btn btn-light btn-sm text-danger" onclick="confirmDelete('{{url('/enrollment/delete/' . $enrollment->id)}}')" title="Revoke Access">
                                    <i class="fas fa-trash-alt me-1"></i> Revoke
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-school fa-2x mb-3 opacity-50"></i>
                                <p>No schools enrolled in this subject yet.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addEnrollmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Enroll New School</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/enrollment/add')}}">
                @csrf
                <input type="hidden" name="subject_id" value="{{$subject->id}}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select School <span class="text-danger">*</span></label>
                        <select class="form-select select2-school" name="school_id" required style="width: 100%;">
                            <option value="">Choose a school...</option>
                            @foreach($schoolsAvailable as $school)
                                <option value="{{$school->id}}">{{$school->name}}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Only showing schools not yet enrolled.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Enroll School</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    // Init Select2 inside modal
    $('.select2-school').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#addEnrollmentModal')
    });

    @if(session('message'))
        Swal.fire({ icon: 'success', title: 'Success!', text: "{{ session('message') }}", timer: 2000, showConfirmButton: false });
    @endif
    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Error!', text: "{{ session('error') }}" });
    @endif

    function confirmDelete(url) {
        Swal.fire({
            title: 'Revoke Access?',
            text: "This school will lose access to this subject immediately.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, revoke it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
</script>
@endsection
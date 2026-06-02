@extends('index')
@section('title', 'Subject Management')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Subject Data</h3>
            <p class="text-muted mb-0">Manage courses and learning topics.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Add New Subject
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            
            <div class="row justify-content-between mb-3">
                <div class="col-md-4">
                    <form action="{{url('/master/subject')}}" method="get">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search subject..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="10%" class="text-center">ID</th>
                            <th width="25%">Subject Name</th>
                            <th width="15%" class="text-center">Modules</th>
                            <th width="30%">Description</th>
                            <th class="text-end" width="20%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $subject)
                        <tr>
                            <td class="text-center text-muted">#{{$subject->id}}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-light-primary text-primary rounded me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <span class="fw-bold">{{$subject->name}}</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">
                                    {{ count($subject->modules) ?? 0 }} Modules
                                </span>
                            </td>
                            <td class="text-muted small">
                                {{ Str::limit($subject->description, 60) ?: '-' }}
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    
                                    <a href="{{ url('/master/subject/' . $subject->id) }}" class="btn btn-light btn-sm text-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <button class="btn btn-light btn-sm text-warning btn-edit" 
                                        data-id="{{$subject->id}}"
                                        data-name="{{$subject->name}}"
                                        data-description="{{$subject->description}}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editModal"
                                        title="Edit Subject">
                                        <i class="fas fa-pen"></i>
                                    </button>

                                    <button class="btn btn-light btn-sm text-danger" onclick="confirmDelete({{$subject->id}})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-book-open fa-2x mb-3 opacity-50"></i>
                                <p>No subjects found.</p>
                            </td>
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

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/subject/add')}}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Subject Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" required placeholder="e.g. Mathematics">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Brief description of the subject..."></textarea>
                    </div>
                    <div class="alert alert-info py-2 small">
                        <i class="fas fa-info-circle me-1"></i> A default Exam will be created automatically.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/subject/add')}}">
                @csrf
                <input type="hidden" name="id" id="edit-id">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Subject Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit-name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="edit-description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    @if(session('message'))
        Swal.fire({ icon: 'success', title: 'Success!', text: "{{ session('message') }}", timer: 3000, showConfirmButton: false });
    @endif
    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Error!', text: "{{ session('error') }}" });
    @endif

    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('edit-id').value = this.dataset.id;
                document.getElementById('edit-name').value = this.dataset.name;
                document.getElementById('edit-description').value = this.dataset.description;
            });
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "All modules and exams within this subject will also be affected!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{url('/master/subject/delete/')}}/" + id;
            }
        });
    }
</script>
@endsection
@extends('index')
@section('title', 'School Management')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Schools Data</h3>
            <p class="text-muted mb-0">Manage partner schools and their information.</p>
        </div>
        @if(auth()->user()->access_id == 1)<button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Add New School
        </button>@endif
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            
            <div class="row justify-content-between mb-3">
                <div class="col-md-4">
                    <form action="{{url('/master/school')}}" method="get">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">ID</th>
                            <th width="25%">School Name</th>
                            <th width="20%">Contact Info</th>
                            <th width="30%">Address</th>
                            <th class="text-end" width="20%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schools as $school)
                        <tr>
                            <td class="text-center text-muted">#{{$school->id}}</td>
                            <td>
                                <div class="fw-bold">{{$school->name}}</div>
                                <small class="text-muted">Registered: {{$school->created_at->format('d M Y')}}</small>
                            </td>
                            <td>
                                <div><i class="fas fa-envelope me-1 text-muted small"></i> {{$school->email}}</div>
                                <div><i class="fas fa-phone me-1 text-muted small"></i> {{$school->phone}}</div>
                            </td>
                            <td>{{$school->address}}</td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button class="btn btn-light btn-sm text-primary" onclick="preview({{$school->id}})" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <button class="btn btn-light btn-sm text-warning btn-edit" 
                                        data-id="{{$school->id}}"
                                        data-name="{{$school->name}}"
                                        data-email="{{$school->email}}"
                                        data-phone="{{$school->phone}}"
                                        data-address="{{$school->address}}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editModal"
                                        title="Edit School">
                                        <i class="fas fa-pen"></i>
                                    </button>

                                    @if(auth()->user()->access_id == 1)<button class="btn btn-light btn-sm text-danger" onclick="confirmDelete({{$school->id}})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>@endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-school fa-2x mb-3 opacity-50"></i>
                                <p>No schools found.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{$schools->links('pagination::bootstrap-5')}}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New School</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/school/add')}}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">School Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save School</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit School</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/school/add')}}">
                @csrf
                <input type="hidden" name="id" id="edit-id">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">School Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit-name" name="name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="edit-email" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" id="edit-phone" name="phone">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" id="edit-address" name="address" rows="3"></textarea>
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
    // SweetAlert Notification from Controller using Session Flash
    @if(session('message'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('message') }}",
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: "{{ session('error') }}",
        });
    @endif

    // Handle Edit Button Click (Populate Modal)
    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Ambil data dari attribute tombol
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const email = this.getAttribute('data-email');
                const phone = this.getAttribute('data-phone');
                const address = this.getAttribute('data-address');

                // Isi form modal
                document.getElementById('edit-id').value = id;
                document.getElementById('edit-name').value = name;
                document.getElementById('edit-email').value = email;
                document.getElementById('edit-phone').value = phone;
                document.getElementById('edit-address').value = address;
            });
        });
    });

    function preview(id) {
        window.location.href = "{{url('/master/school/')}}/" + id;
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this! All associated students will be affected.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                submitDelete("{{url('/master/school/delete/')}}/" + id);
            }
        });
    }
</script>
@endsection
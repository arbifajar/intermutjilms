@extends('index')
@section('title', 'Administrator Management')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Administrator Data</h3>
            <p class="text-muted mb-0">Manage system administrators and access.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Add New Admin
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            
            <div class="row justify-content-between mb-3">
                <div class="col-md-4">
                    <form action="{{url('/master/admin')}}" method="get">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Find by name or username..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="15%">Admin ID</th>
                            <th width="30%">Name</th>
                            <th width="25%">Username</th>
                            <th width="15%" class="text-center">Role</th>
                            <th class="text-end" width="15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td class="text-muted font-monospace">ADM{{ date('Y', strtotime($user->created_at)) }}{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="fw-bold">{{$user->name}}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="fas fa-user me-1 text-muted"></i> {{$user->username}}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary">Administrator</span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button class="btn btn-light btn-sm text-warning btn-edit" 
                                        data-id="{{$user->id}}"
                                        data-name="{{$user->name}}"
                                        data-username="{{$user->username}}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editModal"
                                        title="Edit Admin">
                                        <i class="fas fa-pen"></i>
                                    </button>

                                    <button class="btn btn-light btn-sm text-danger" onclick="confirmDelete({{$user->id}})" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-users-slash fa-2x mb-3 opacity-50"></i>
                                <p>No administrators found.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{$users->links('pagination::bootstrap-5')}}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Administrator</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/admin/add')}}">
                @csrf
                <input type="hidden" name="access_id" value="1">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" name="password" required>
                        <small class="text-muted">Minimum 6 characters.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Administrator</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Administrator</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/admin/add')}}">
                @csrf
                <input type="hidden" name="id" id="edit-id">
                <input type="hidden" name="access_id" value="1">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit-name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit-username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" id="edit-password" name="password" placeholder="Leave blank to keep current password">
                        <small class="text-muted">Fill only if you want to change the password.</small>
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
    // SweetAlert Notification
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

    // Handle Edit Button (Populate Modal)
    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const username = this.getAttribute('data-username');

                document.getElementById('edit-id').value = id;
                document.getElementById('edit-name').value = name;
                document.getElementById('edit-username').value = username;
                document.getElementById('edit-password').value = ''; // Reset password field
            });
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{url('/master/admin/delete/')}}/" + id;
            }
        });
    }
</script>
@endsection
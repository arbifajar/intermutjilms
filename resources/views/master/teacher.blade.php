@extends('index')
@section('title', 'Teacher Management')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Teacher Data</h3>
            <p class="text-muted mb-0">Manage instructors and their profiles.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Add New Teacher
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            
            <div class="row justify-content-between mb-3">
                <div class="col-md-4">
                    <form action="{{url('/master/teacher')}}" method="get">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search by name or username..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="15%">Teacher ID</th>
                            <th width="25%">Full Name</th>
                            <th width="20%">School</th>
                            <th width="20%">Username / Contact</th>
                            <th class="text-end" width="20%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td class="text-muted font-monospace">TCH{{ date('Y', strtotime($user->created_at)) }}{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="fw-bold">{{$user->name}}</div>
                                <small class="text-muted">{{ ucfirst($user->profile->gender ?? '-') }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="fas fa-school me-1 text-muted"></i> 
                                    {{ $user->profile->school->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <div><i class="fas fa-user me-1 text-muted small"></i> {{$user->username}}</div>
                                <div class="small text-muted"><i class="fas fa-phone me-1 text-muted small"></i> {{$user->profile->contacts ?? '-'}}</div>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button class="btn btn-light btn-sm text-warning btn-edit" 
                                        data-id="{{$user->id}}"
                                        data-username="{{$user->username}}"
                                        data-firstname="{{$user->profile?->first_name ?? 'N/A' }}"
                                        data-lastname="{{$user->profile?->last_name ?? 'N/A' }}"
                                        data-email="{{$user->profile->email ?? 'N/A' }}"
                                        data-contact="{{$user->profile?->contacts ?? 'N/A' }}"
                                        data-address="{{$user->profile->address ?? 'N/A' }}"
                                        data-gender="{{$user->profile->gender ?? 'N/A' }}"
                                        data-pin="{{$user->profile->pin ?? 'N/A' }}"
                                        data-school="{{$user->profile->school_id ?? 'N/A' }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editModal"
                                        title="Edit Teacher">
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
                                <i class="fas fa-chalkboard-teacher fa-2x mb-3 opacity-50"></i>
                                <p>No teachers found.</p>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Teacher</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/teacher/add')}}">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="firstname" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="lastname">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Number</label>
                            <input type="text" class="form-control" name="contact">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">School <span class="text-danger">*</span></label>
                            <select class="form-select school-select" name="school_id" required style="width: 100%;">
                                <option value="">Select School...</option>
                                @foreach($schools as $school)
                                <option value="{{$school->id}}">{{$school->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Registration Number (NIP/NIK)</label>
                            <input type="text" class="form-control" name="pin">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Gender</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" value="male" checked>
                                    <label class="form-check-label">Male</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" value="female">
                                    <label class="form-check-label">Female</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Teacher</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Teacher</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/teacher/add')}}">
                @csrf
                <input type="hidden" name="id" id="edit-id">
                
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit-firstname" name="firstname" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="edit-lastname" name="lastname">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit-username" name="username" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="edit-email" name="email" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Leave blank to keep current">
                            <small class="text-muted">Fill only to change password</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Number</label>
                            <input type="text" class="form-control" id="edit-contact" name="contact">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">School <span class="text-danger">*</span></label>
                            <select class="form-select school-select" id="edit-school" name="school_id" required style="width: 100%;">
                                @foreach($schools as $school)
                                <option value="{{$school->id}}">{{$school->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Registration Number</label>
                            <input type="text" class="form-control" id="edit-pin" name="pin">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Gender</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="gender-male" value="male">
                                    <label class="form-check-label">Male</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="gender" id="gender-female" value="female">
                                    <label class="form-check-label">Female</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" id="edit-address" name="address" rows="2"></textarea>
                        </div>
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
    // Init Select2 for Schools (if using Bootstrap 5 Theme)
    $('.school-select').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('.modal') // Important for Select2 inside Modal
    });

    // Notifications
    @if(session('message'))
        Swal.fire({ icon: 'success', title: 'Success!', text: "{{ session('message') }}", timer: 3000, showConfirmButton: false });
    @endif
    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Error!', text: "{{ session('error') }}" });
    @endif

    // Handle Edit
    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Populate basic fields
                document.getElementById('edit-id').value = this.dataset.id;
                document.getElementById('edit-firstname').value = this.dataset.firstname;
                document.getElementById('edit-lastname').value = this.dataset.lastname;
                document.getElementById('edit-username').value = this.dataset.username;
                document.getElementById('edit-email').value = this.dataset.email;
                document.getElementById('edit-contact').value = this.dataset.contact;
                document.getElementById('edit-address').value = this.dataset.address;
                document.getElementById('edit-pin').value = this.dataset.pin;

                // Handle Gender Radio
                if(this.dataset.gender === 'male') {
                    document.getElementById('gender-male').checked = true;
                } else if (this.dataset.gender === 'female') {
                    document.getElementById('gender-female').checked = true;
                }

                // Handle Select2 Value Update
                $('#edit-school').val(this.dataset.school).trigger('change');
            });
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{url('/master/teacher/delete/')}}/" + id;
            }
        });
    }
</script>
@endsection
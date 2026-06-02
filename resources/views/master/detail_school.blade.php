@extends('index')
@section('title', 'Data Student')
@section('content')
    <div class="container mt-5">
    <h3 class="text-center mb-4">Data Student</h3>

    <!-- Filter, Sorting, Pagination -->
    <div class="d-flex justify-content-between mb-3">
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Import Student</button>
      <a href="{{url('/master/school')}}" class="btn btn-danger">Back</a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Student Name</th>
            <th>Username</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="guru-table-body">
          @foreach($students as $user)
          <tr>
            <td>ADM20251001{{$user->id}}</td>
            <td>{{$user->name}}</td>
            <td>{{$user->username}}</td>
            <td>
              <div class="btn-group">
                <!-- <button class="btn btn-info btn-sm" id="preview-btn" disabled><i class="fas fa-eye"></i> Preview</button> -->
                <button class="btn btn-warning btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#editModal" onclick="editMurid({{$user->id}}, '{{$user->name}}', '{{$user->username}}', '{{$user->profile->first_name}}', '{{$user->profile->last_name}}', '{{$user->profile->email}}', '{{$user->profile->contacts}}', '{{$user->profile->address}}', '{{$user->profile->gender}}', '{{$user->profile->pin}}', '{{$user->profile->school_id}}')"><i class="fas fa-pencil-alt"></i> Edit</button>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    {{$students->links('pagination::bootstrap-5')}}
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="registrationModalLabel">Edit Student 📝</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="registrationFormEdit" action="{{url('/master/student/add')}}" method="post">
            @csrf
            <input type="hidden" name="id" id="edit-id">
            <input type="hidden" name="name" id="edit-name">
            <input type="hidden" name="access_id" value="3">
            <input type="hidden" name="school_id" value="{{$school->id}}">
            <input type="hidden" name="edit_detail" value="{{$school->id}}">
            <div class="container-fluid">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="firstname-edit" class="form-label">First Name</label>
                    <input type="text" class="form-control" name="firstname" id="firstname-edit" placeholder="Insert First Name" required>
                  </div>
                  <div class="mb-3">
                    <label for="username-edit" class="form-label">Username</label>
                    <div class="input-group">
                      <span class="input-group-text">👤</span>
                      <input type="text" class="form-control" name="username" id="edit-username" placeholder="Insert Username" required>
                    </div>
                  </div>
                  <div class="mb-3">
                    <label for="email-edit" class="form-label">Email</label>
                    <div class="input-group">
                      <span class="input-group-text">✉️</span>
                      <input type="email" class="form-control" name="email" id="email-edit" placeholder="Insert Email" required>
                    </div>
                  </div>
                  <div class="mb-3">
                      <label class="form-label">Gender</label>
                      <div class="d-flex">
                          <div class="form-check me-3">
                              <input class="form-check-input" type="radio" name="gender" id="male-edit" value="male" checked>
                              <label class="form-check-label" for="male-edit">Male</label>
                          </div>
                          <div class="form-check me-3">
                              <input class="form-check-input" type="radio" name="gender" id="female-edit" value="female">
                              <label class="form-check-label" for="female-edit">Female</label>
                          </div>
                          <div class="form-check">
                              <input class="form-check-input" type="radio" name="gender" id="mechanics-edit" value="mechanics">
                              <label class="form-check-label" for="mechanics-edit">Mechanics</label>
                          </div>
                      </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="lastname-edit" class="form-label">Last Name</label>
                    <input type="text" class="form-control" name="lastname" id="lastname-edit" placeholder="Insert Last Name" required>
                  </div>
                  <div class="mb-3">
                    <label for="password-edit" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password-edit" placeholder="Insert Password" name="password">
                  </div>
                  <div class="mb-3">
                      <label for="contact-edit" class="form-label">Contact</label>
                      <input type="text" class="form-control" id="contact-edit" placeholder="Insert Contact Number" name="contact">
                  </div>
                  <div class="mb-3">
                      <label for="pin-edit" class="form-label">Registration Number</label>
                      <input type="text" class="form-control" id="pin-edit" placeholder="Insert Personal Registration Number" name="pin">
                  </div>
                </div>
                  <div class="mb-3">
                    <label for="address-edit" class="form-label">Address</label>
                    <textarea class="form-control" id="address-edit" rows="3" placeholder="Insert Address" name="address"></textarea>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="registrationFormEditButton">Submit</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Modal -->
  <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="registrationModalLabel">Import Student 📝</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="registrationFormAdd" action="{{url('/master/student/import')}}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="access_id" value="3">
            <input type="hidden" name="school_id" value="{{$school->id}}">
            <input type="hidden" name="import_detail" value="{{$school->id}}">
            <div class="container-fluid">
              <div class="row g-3">
                <div class="col-md-12">
                  <div class="mb-3">
                    <label for="firstname-add" class="form-label">File</label>
                    <input type="file" class="form-control" name="file" id="file-add" placeholder="Pick a file" required>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="registrationFormAddButton">Submit</button>
          <a href="{{url('/master/student/export')}}" class="btn btn-secondary">Download Templates</a>
        </div>
      </div>
    </div>
  </div>
@endsection
@section('js')
    @if(isset($_GET['message']))
      <script>
        Swal.fire(
          'Ok!',
          'Data {{$_GET["message"]}}!',
          'info'
        )
      </script>
    @endif
    <script>
        function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = "{{url('/master/student/delete/')}}/" + id;
            } else {
              Swal.fire(
                  'Batal!',
                  'Data teacher batal dihapus.',
                  'error'
              )
            }
        })
        }

        function editMurid(id, name, username, first_name, last_name, email, contacts, address, gender, pin, school_id) {
          const form_id = document.getElementById('edit-id');
          const form_name = document.getElementById('edit-name');
          const form_username = document.getElementById('edit-username');
          const form_firstname = document.getElementById('firstname-edit');
          const form_lastname = document.getElementById('lastname-edit');
          const form_email = document.getElementById('email-edit');
          const form_contact = document.getElementById('contact-edit');
          const form_address = document.getElementById('address-edit');
          const form_gender_male = document.getElementById('male-edit');
          const form_gender_female = document.getElementById('female-edit');
          const form_gender_mechanics = document.getElementById('mechanics-edit');
          const form_pin = document.getElementById('pin-edit');
          const form_school = document.getElementById('school-id-edit');

          form_id.value = id;
          form_name.value = name;
          form_username.value = username;
          form_firstname.value = first_name;
          form_lastname.value = last_name;
          form_email.value = email;
          form_contact.value = contacts;
          form_address.value = address;
          form_pin.value = pin;
          form_school.value = school_id;
          switch (gender) {
            case 'male':
              form_gender_male.checked = true;
              break;
            case 'female':
              form_gender_female.checked = true;
              break;
            case 'mechanics':
              form_gender_mechanics.checked = true;
              break;
            }
        }
  </script>
  <script>
    $( '#school-id-add' ).select2( {
        theme: 'bootstrap-5',
        dropdownParent: $('#addModal')
    } );
    $( '#school-id-edit' ).select2( {
        theme: 'bootstrap-5',
        dropdownParent: $('#editModal')
    } );
  </script>
  <script>
    $('#registrationFormAddButton').on('click', function() {
        $('#registrationFormAdd').submit();
    });
    $('#registrationFormEditButton').on('click', function() {
        $('#registrationFormEdit').submit();
    });
  </script>
@endsection
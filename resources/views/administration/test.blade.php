@extends('index')
@section('title', 'Data Ujian')
@section('content')
    <div class="container mt-5">
    <h3 class="text-center mb-4">Data Ujian</h3>

    <!-- Filter, Sorting, Pagination -->
    <div class="d-flex justify-content-between mb-3">
      <input type="text" id="search-input" class="form-control w-25" placeholder="Cari Ujian...">
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Ujian</button>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Subjek</th>
            <th>Guru/Dosen</th>
            <th>Mulai</th>
            <th>Selesai</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="guru-table-body">
          <!-- Data Guru (Random Data) -->
          <tr>
            <td>1</td>
            <td>Subjek 1</td>
            <td>John Doe</td>
            <td>12-12-2025 12:30:00</td>
            <td>12-12-2025 14:30:00</td>
            <td>
              <button class="btn btn-info btn-sm" id="preview-btn" disabled><i class="fas fa-eye"></i> Preview</button>
              <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" onclick="editGuru(1)"><i class="fas fa-pencil-alt"></i> Edit</button>
              <button class="btn btn-danger btn-sm" onclick="confirmDelete(1)"><i class="fas fa-trash"></i> Hapus</button>
            </td>
          </tr>
          <!-- Data Guru lainnya -->
          <tr>
            <td>2</td>
            <td>Subjek 2</td>
            <td>Jane Smith</td>
            <td>12-12-2025 12:30:00</td>
            <td>12-12-2025 14:30:00</td>
            <td>
              <button class="btn btn-info btn-sm" id="preview-btn" disabled><i class="fas fa-eye"></i> Preview</button>
              <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" onclick="editGuru(2)"><i class="fas fa-pencil-alt"></i> Edit</button>
              <button class="btn btn-danger btn-sm" onclick="confirmDelete(2)"><i class="fas fa-trash"></i> Hapus</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <nav aria-label="Page navigation">
      <ul class="pagination justify-content-center">
        <li class="page-item"><a class="page-link" href="#">Previous</a></li>
        <li class="page-item"><a class="page-link" href="#">1</a></li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">Next</a></li>
      </ul>
    </nav>
  </div>

  <!-- Edit Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Ujian</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="edit-guru-form">
            <div class="mb-3">
                <label for="edit-kontak" class="form-label">Subject Pembelajaran</label>
                <select class="form-select" id="aaa" data-placeholder="Pilih Subjek">
                    <option></option>
                    <option selected="selected">Subject 1</option>
                    <option>Subject 2</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="edit-kontak" class="form-label">Guru/Dosen</label>
                <select class="form-select" id="aab" data-placeholder="Pilih Guru">
                    <option></option>
                    <option selected="selected">John Doe</option>
                    <option>Jane Doe</option>
                    <option>Fulan</option>
                    <option>Samyid</option>
                    <option>MR. Dick</option>
                </select>
            </div>
            <div class="mb-3">
              <label for="add-nama" class="form-label">Mulai</label>
              <input type="date" class="form-control" id="add-c" required>
            </div>
            <div class="mb-3">
              <label for="add-nama" class="form-label">Selesai</label>
              <input type="date" class="form-control" id="add-d" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Modal -->
  <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addModalLabel">Tambah Ujian</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="add-guru-form">
            <div class="mb-3">
                <label for="edit-kontak" class="form-label">Subject Pembelajaran</label>
                <select class="form-select" id="aac" data-placeholder="Pilih Subjek">
                    <option></option>
                    <option>Subject 1</option>
                    <option>Subject 2</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="edit-kontak" class="form-label">Guru/Dosen</label>
                <select class="form-select" id="aad" data-placeholder="Pilih Guru">
                    <option></option>
                    <option>John Doe</option>
                    <option>Jane Doe</option>
                    <option>Fulan</option>
                    <option>Samyid</option>
                    <option>MR. Dick</option>
                </select>
            </div>
            <div class="mb-3">
              <label for="add-nama" class="form-label">Mulai</label>
              <input type="date" class="form-control" id="add-a" required>
            </div>
            <div class="mb-3">
              <label for="add-nama" class="form-label">Selesai</label>
              <input type="date" class="form-control" id="add-b" required>
            </div>
            <button type="submit" class="btn btn-primary">Tambah</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
@section('js')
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
            Swal.fire(
                'Dihapus!',
                'Data administrator telah dihapus.',
                'success'
            )
            }
        })
        }

        function editGuru(id) {
        // Simulate loading data into the modal form (In real scenario, load from DB)
        if (id === 1) {
            document.getElementById('edit-nama').value = 'John Doe';
            document.getElementById('edit-kontak').value = '081234567890';
        } else if (id === 2) {
            document.getElementById('edit-nama').value = 'Jane Smith';
            document.getElementById('edit-kontak').value = '082345678901';
        }
        }

        // Add New Guru
        $('#add-guru-form').submit(function(event) {
        event.preventDefault();
        // Add new guru logic (e.g. send to DB)
        Swal.fire('Sukses!', 'Guru baru telah ditambahkan.', 'success');
        $('#addModal').modal('hide');
        });

        // Edit Guru
        $('#edit-guru-form').submit(function(event) {
        event.preventDefault();
        // Update guru logic (e.g. send to DB)
        Swal.fire('Sukses!', 'Data guru telah diperbarui.', 'success');
        $('#editModal').modal('hide');
        });
  </script>
  <script>
    $( '#aaa' ).select2( {
        theme: 'bootstrap-5'
    } );
  </script>
  <script>
    $( '#aab' ).select2( {
        theme: 'bootstrap-5'
    } );
  </script>
  <script>
    $( '#aac' ).select2( {
        theme: 'bootstrap-5'
    } );
  </script>
  <script>
    $( '#aad' ).select2( {
        theme: 'bootstrap-5'
    } );
  </script>
@endsection
@extends('index')
@section('title', 'Data Modul Pembelajaran')
@section('content')
    <div class="container mt-5">
    <h3 class="text-center mb-4">Data Modul Pembelajaran</h3>

    <!-- Filter, Sorting, Pagination -->
    <div class="d-flex justify-content-between mb-3">
      <input type="text" id="search-input" class="form-control w-25" placeholder="Cari Modul Pembelajaran...">
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Modul Pembelajaran</button>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Nama Modul Pembelajaran</th>
            <th>Guru/Dosen</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="guru-table-body">
          <!-- Data Guru (Random Data) -->
          <tr>
            <td>1</td>
            <td>Modul Pembelajaran 1</td>
            <td>John Doe</td>
            <td>
              <button class="btn btn-info btn-sm" id="preview-btn" disabled><i class="fas fa-eye"></i> Preview</button>
              <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" onclick="editGuru(1)"><i class="fas fa-pencil-alt"></i> Edit</button>
              <button class="btn btn-danger btn-sm" onclick="confirmDelete(1)"><i class="fas fa-trash"></i> Hapus</button>
            </td>
          </tr>
          <!-- Data Guru lainnya -->
          <tr>
            <td>2</td>
            <td>Modul Pembelajaran 2</td>
            <td>Jane Smith</td>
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
          <h5 class="modal-title" id="editModalLabel">Edit Modul Pembelajaran</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="edit-guru-form">
            <div class="mb-3">
              <label for="edit-nama" class="form-label">Nama Modul Pembelajaran</label>
              <input type="text" class="form-control" id="edit-nama" required>
            </div>
            <div class="mb-3">
                <label for="edit-kontak" class="form-label">Guru/Dosen</label>
                <select class="form-select" id="select-guru-edit" data-placeholder="Pilih Guru">
                    <option></option>
                    <option selected="selected">John Doe</option>
                    <option>Jane Doe</option>
                    <option>Fulan</option>
                    <option>Samyid</option>
                    <option>MR. Dick</option>
                </select>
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
          <h5 class="modal-title" id="addModalLabel">Tambah Modul Pembelajaran</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="add-guru-form">
            <div class="mb-3">
              <label for="add-nama" class="form-label">Nama Modul Pembelajaran</label>
              <input type="text" class="form-control" id="add-nama" required>
            </div>
            <div class="mb-3">
              <label for="add-kontak" class="form-label">Guru/Dosen</label>
                <select class="form-select" id="select-guru-add" data-placeholder="Pilih Guru">
                    <option></option>
                    <option>John Doe</option>
                    <option>Jane Doe</option>
                    <option>Fulan</option>
                    <option>Samyid</option>
                    <option>MR. Dick</option>
                </select>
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
    $( '#select-guru-edit' ).select2( {
        theme: 'bootstrap-5'
    } );
  </script>
  <script>
    $( '#select-guru-add' ).select2( {
        theme: 'bootstrap-5'
    } );
  </script>
@endsection
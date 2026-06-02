@extends('index')
@section('title', 'Data Penilaian Mahasiswa')
@section('content')
    <div class="container mt-5">
    <h3 class="text-center mb-4">Data Penilaian Mahasiswa</h3>

    <!-- Filter, Sorting, Pagination -->
    <div class="d-flex justify-content-between mb-3">
      <input type="text" id="search-input" class="form-control w-25" placeholder="Cari Mahasiswa...">
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Nama Mahasiswa</th>
            <th>NIM</th>
            <th>Kontak</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="guru-table-body">
          <!-- Data Guru (Random Data) -->
          <tr>
            <td>1</td>
            <td>John Doe</td>
            <td>1987123456789</td>
            <td>081234567890</td>
            <td>
              <button class="btn btn-info btn-sm" id="preview-btn" disabled><i class="fas fa-pencil-alt"></i> Nilai</button>
            </td>
          </tr>
          <!-- Data Guru lainnya -->
          <tr>
            <td>2</td>
            <td>Jane Smith</td>
            <td>1987654321098</td>
            <td>082345678901</td>
            <td>
              <button class="btn btn-info btn-sm" id="preview-btn" disabled><i class="fas fa-pencil-alt"></i> Nilai</button>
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
@endsection
@section('js')
    
@endsection
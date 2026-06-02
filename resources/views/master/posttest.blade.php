@extends('index')
@section('title', 'Data Questions')
@section('content')
<div class="container mt-5">
  <h3 class="text-center mb-4">Data Questions</h3>

  <!-- Filter, Sorting, Pagination -->
  <div class="d-flex justify-content-between mb-3">
    <div class="btn-group">
      <a href="{{url('/master/module/' . $module->id)}}" class="btn btn-danger btn-secondary">Back</a>
      <a href="{{url('/master/posttest/question/add?posttest_id=' . $posttest->id)}}" class="btn btn-success btn-secondary">Add</a>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Number</th>
          <th>Question</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="school-table-body">
        @foreach($questions as $question)
        <tr>
          <td>{{$question->id}}</td>
          <td>{{$question->number}}</td>
          <td>{!!  $question->question !!}</td>
          <td>
            <div class="btn-group">
              <button class="btn btn-warning btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#editModal" onclick="editModule({{$question->id}})"><i class="fas fa-pencil-alt"></i> Edit</button>
              <button class="btn btn-danger btn-sm btn-secondary" onclick="confirmDelete({{$question->id}})"><i class="fas fa-trash"></i> Delete</button>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  {{$questions->links('pagination::bootstrap-5')}}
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
        window.location.href = "{{url('/master/question/delete/')}}/" + id;
      } else {
        Swal.fire(
          'Batal!',
          'Data administrator batal dihapus.',
          'error'
        )
      }
    })
  }

  function editModule(id) {
    window.location.href = "{{url('/master/posttest/question/')}}/" + id;
  }
</script>
@endsection
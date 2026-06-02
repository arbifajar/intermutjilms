@extends('index')
@section('title', 'Certificates')
@section('content')
<div class="container mt-5">
  <h3 class="text-center mb-4">Certificates</h3>

  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Subject</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="school-table-body">
        @foreach($subjects as $subject)
        <tr>
          <td>{{$subject->id}}</td>
          <td>{{$subject->name}}</td>
          <td>@if($subject->status == '1') completed @else incomplete @endif</td>
          <td>
            <div class="btn-group">
                <button class="btn btn-info btn-sm btn-secondary" id="preview-btn" @if($subject->status_student == '1') onclick="download({{$subject->id}})" @else disabled @endif >
                    <i class="fas fa-arrow-down"></i> Download
                </button>
            </div>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
@section('js')
    <Script>
        function download(id) {
            window.location.href = "{{url('/student/download/')}}/" + id;
        }
    </Script> 
@endsection
@extends('index')
@section('title', 'Learning Reports')
@section('content')
<div class="container mt-5">
  <h3 class="text-center mb-4">Learning Reports</h3>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Item</th>
          <th>Points</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody id="school-table-body">
        @php
            $number = 1;
            $points = 0;
            $exams  = 0;
            $modules= 0;
        @endphp
        @foreach($subjects as $subject)
        <tr>
            <td colspan="4">{{$subject->name}}</td>
        </tr>
            @foreach($subject->modules as $module)
                <tr>
                    <td>{{$number++}}</td>
                    <td>Pretest {{$module->title}}</td>
                    <td>{{$module->pretestpoint}}</td>
                    <td>{{$module->status}}</td>
                </tr>
                <tr>
                    <td>{{$number++}}</td>
                    <td>Posttest {{$module->title}}</td>
                    <td>{{$module->posttestpoint}}</td>
                    <td>{{$module->status}}</td>
                </tr>
                @php
                    $points = $points + $module->posttestpoint + $module->pretestpoint;
                    $modules= $modules + $module->posttestpoint + $module->pretestpoint;
                @endphp
            @endforeach
            <tr>
                <td>{{$number++}}</td>
                <td>Exam {{$subject->name}}</td>
                <td>{{$subject->exam->point}}</td>
                <td>{{$subject->exam->status}}</td>
            </tr>
            @php
                $points = $points + $subject->exam->point;
                $exams = $exams + $subject->exam->point;
            @endphp
        @endforeach
        <tr>
            <td colspan="2">Point Modules</td>
            <td colspan="2">{{$modules}}</td>
        </tr>
        <tr>
            <td colspan="2">Point Exam</td>
            <td colspan="2">{{$exams}}</td>
        </tr>
        <tr>
            <td colspan="2">Point Total</td>
            <td colspan="2">{{$points}}</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
@section('js')
    <script>
        function preview(id) {
            window.location.href = '{{url("/assesment/module/")}}/' + id;
        }
    </script>
@endsection
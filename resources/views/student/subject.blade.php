@extends('index')
@section('title', 'Data Subjects')
@section('content')
<div class="container mt-5">
    <h3 class="text-center mb-4">Data Subjects</h3>
    <div class="accordion" id="subjectAccordion">
        @foreach($subjects as $index => $subject)
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading{{ $subject->id }}">
                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $subject->id }}">
                    <div class="d-flex w-100 justify-content-between me-3 align-items-center">
                        <strong>{{ $subject->name }}</strong>
                        <div class="progress w-25" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                style="width: {{ $subject->progress_percent }}%">
                            </div>
                        </div>
                    </div>
                </button>
            </h2>

            <div id="collapse{{ $subject->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#subjectAccordion">
                <div class="accordion-body">

                    @foreach($subject->modules as $module)
                    <div class="card mb-2 {{ $module->status == 'locked' ? 'bg-light text-muted' : '' }}">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-1">
                                    {{ $module->title }} 
                                    @if($module->status == 'locked') <i class="bi bi-lock-fill"></i> @endif
                                </h6>
                                <small>Status:
                                    <span class="badge bg-{{ $module->status_color }} text-dark">
                                        {{ $module->status_label }}
                                    </span>
                                </small>
                            </div>

                            @if($module->is_accessible)
                                <a href="{{ url('/student/module/' . $module->id) }}" class="btn btn-primary btn-sm">
                                    Open Module
                                </a>
                            @else
                                <button class="btn btn-secondary btn-sm" disabled>
                                    Locked
                                </button>
                            @endif
                        </div>
                    </div>
                    @endforeach

                    @if($subject->exam)
                    <hr>
                    <div class="card mb-2 border-info">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-1">
                                    <i class="bi bi-trophy"></i> Exam: {{ $subject->exam->title }}
                                </h6>
                                <small>Status: {{ $subject->exam->status_label }}</small>
                            </div>
                            
                            @if($subject->exam->is_accessible)
                                <a href="{{ url('/student/exam/' . $subject->exam->id) }}" class="btn {{ $subject->exam->btn_class }} btn-sm">
                                    Buka Ujian
                                </a>
                            @else
                                <button class="btn btn-secondary btn-sm" disabled>
                                    <i class="bi bi-lock"></i> Locked
                                </button>
                            @endif
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
        @endforeach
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
        function preview(id) {
          window.location.href = "{{url('/student/subject/')}}/" + id;
        }
  </script>
@endsection
@extends('index')
@section('title', 'Subject Assessment')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Assessment: {{ $subject->name }}</h3>
            <p class="text-muted mb-0">Select a module or exam to view student scores.</p>
        </div>
        <a href="{{url('/assesment')}}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-layer-group me-2 text-primary"></i>Learning Modules</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="10%" class="text-center">Order</th>
                            <th width="30%">Module Title</th>
                            <th width="15%">Type</th>
                            <th width="30%">Description</th>
                            <th width="15%" class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($modules as $module)
                        <tr>
                            <td class="text-center fw-bold text-muted">{{ $module->order_id }}</td>
                            <td>{{ $module->title }}</td>
                            <td>
                                @if($module->content == 1)
                                    <span class="badge bg-info text-dark"><i class="fas fa-align-left me-1"></i> Thread</span>
                                @elseif($module->content == 2)
                                    <span class="badge bg-danger"><i class="fas fa-video me-1"></i> Video</span>
                                @elseif($module->content == 3)
                                    <span class="badge bg-success"><i class="fas fa-comments me-1"></i> Conversation</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ Str::limit($module->description, 50) }}</td>
                            <td class="text-end pe-4">
                                {{-- Link ke Scoreboard Module --}}
                                <a href="{{ url('/assesment/scoreboard/module/' . $module->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-chart-bar me-1"></i> Scores
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No modules available in this subject.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            @if(method_exists($modules, 'links'))
                {{ $modules->links('pagination::bootstrap-5') }}
            @endif
        </div>
    </div>

    @if($subject->exam)
    <div class="card shadow-sm border-0 border-start border-4 border-warning">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="avatar bg-light-warning text-warning rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-trophy fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Final Exam</h5>
                    <p class="mb-0 text-muted">{{ $subject->exam->title }}</p>
                </div>
            </div>
            <div>
                {{-- Link ke Scoreboard Exam --}}
                <a href="{{ url('/assesment/scoreboard/exam/' . $subject->exam->id) }}" class="btn btn-warning text-dark fw-bold px-4">
                    <i class="fas fa-chart-pie me-1"></i> View Exam Scores
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-secondary d-flex align-items-center" role="alert">
        <i class="fas fa-info-circle me-2"></i> No Final Exam configured for this subject yet.
    </div>
    @endif

</div>
@endsection
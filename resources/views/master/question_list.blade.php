@extends('index')
@section('title', 'Question Bank')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Question Bank</h3>
            <p class="text-muted mb-0">
                Managing questions for: <span class="badge bg-primary text-uppercase">{{ $type }}</span> 
                <strong>{{ $parent->title }}</strong>
            </p>
        </div>
        <div>
            <a href="{{ $backUrl }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            <a href="{{ url('/master/question-bank/' . $type . '/' . $parent->id . '/add') }}" class="btn btn-success">
                <i class="fas fa-plus me-1"></i> Add Question
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="10%">Type</th>
                            <th width="50%">Question Content</th>
                            <th width="15%" class="text-center">Media</th>
                            <th width="20%" class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($questions as $question)
                        <tr>
                            <td class="text-center fw-bold">{{ $question->number }}</td>
                            <td>
                                @if($question->type == 1)
                                    <span class="badge bg-info text-dark">Multiple Choice</span>
                                @else
                                    <span class="badge bg-warning text-dark">Essay</span>
                                @endif
                            </td>
                            <td>
                                <div class="text-wrap" style="max-height: 100px; overflow: hidden;">
                                    {!! $question->question !!}
                                </div>
                            </td>
                            <td class="text-center">
                                @if($question->attachments) <i class="fas fa-image text-success me-1" title="Has Image"></i> @endif
                                @if($question->audios) <i class="fas fa-volume-up text-danger" title="Has Audio"></i> @endif
                                @if(!$question->attachments && !$question->audios) <span class="text-muted">-</span> @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ url('/master/question-bank/' . $type . '/' . $parent->id . '/edit/' . $question->id) }}" 
                                       class="btn btn-light btn-sm text-warning" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <button class="btn btn-light btn-sm text-danger" 
                                            onclick="confirmDelete('{{ url('/master/question-bank/delete/' . $question->id) }}')" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-clipboard-list fa-2x mb-3 opacity-50"></i>
                                <p>No questions added yet.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-3">
                {{ $questions->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    function confirmDelete(url) {
        Swal.fire({
            title: 'Delete Question?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    }
    
    @if(session('message'))
        Swal.fire({ icon: 'success', title: 'Success', text: '{{ session('message') }}', timer: 2000, showConfirmButton: false });
    @endif
</script>
@endsection
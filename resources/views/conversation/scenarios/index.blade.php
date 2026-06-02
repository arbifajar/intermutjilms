@extends('index')
@section('title', 'Manage Conversation Scenarios')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Conversation Module</h3>
            <p class="text-muted mb-0">
                Module: <strong>{{ $module->title }}</strong> | Subject: {{ $module->subject->name ?? 'Unknown Subject' }}
            </p>
        </div>
        <div>
            <a href="{{ url('/master/subject/' . ($module->subjects_id ?? '#')) }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            
            {{-- Logic: Jika belum ada skenario, tampilkan tombol Add --}}
            @if($scenarios->count() == 0)
            <a href="{{ url('/master/conversation/scenario/add/' . $module->id) }}" class="btn btn-success">
                <i class="fas fa-plus me-1"></i> Create Scenario
            </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-comments me-2"></i>Scenario List</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="40%" class="ps-4">Topic / Title</th>
                            <th width="15%">Difficulty Level</th>
                            <th width="25%">AI Role</th>
                            <th width="20%" class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($scenarios as $scenario)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $scenario->title }}</div>
                                <small class="text-muted">ID: {{ $scenario->id }}</small>
                            </td>
                            <td>
                                @php
                                    $badgeColor = 'secondary';
                                    if(strtolower($scenario->difficulty_level) == 'easy') $badgeColor = 'success';
                                    if(strtolower($scenario->difficulty_level) == 'medium') $badgeColor = 'warning';
                                    if(strtolower($scenario->difficulty_level) == 'hard') $badgeColor = 'danger';
                                @endphp
                                <span class="badge bg-{{ $badgeColor }} text-uppercase px-3 py-2 rounded-pill">
                                    {{ ucfirst($scenario->difficulty_level) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-light-info text-info rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                        <i class="fas fa-robot"></i>
                                    </div>
                                    <span>{{ $scenario->bot_role ?? 'Default Assistant' }}</span>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="{{ url('/master/conversation/scenario/edit/' . $scenario->id) }}" class="btn btn-light btn-sm text-warning" title="Edit Scenario">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    
                                    <form action="{{ url('/master/conversation/scenario/delete/' . $scenario->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this scenario? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm text-danger" title="Delete Scenario">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-state-2130362-1800926.png" alt="Empty" style="width: 150px; opacity: 0.5;">
                                <p class="mt-2">No conversation scenario created yet.</p>
                                <a href="{{ url('/master/conversation/scenario/add/' . $module->id) }}" class="btn btn-sm btn-primary mt-2">Create One Now</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($scenarios->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-end">
                {{ $scenarios->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('css')
<style>
    .avatar {
        display: inline-flex;
    }
</style>
@endsection

@section('js')
<script>
    // Optional: Auto hide alert after 3 seconds
    window.setTimeout(function() {
        $(".alert").fadeTo(500, 0).slideUp(500, function(){
            $(this).remove(); 
        });
    }, 3000);
</script>
@endsection
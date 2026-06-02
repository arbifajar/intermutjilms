@extends('index')
@section('title', 'Manage Modules')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Modules: {{ $subject->name }}</h3>
            <p class="text-muted mb-0">Manage learning content and exams for this subject.</p>
        </div>
        <div>
            <a href="{{url('/master/subject')}}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus me-1"></i> Add Module
            </button>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-layer-group me-2"></i>Learning Modules</h5>
        </div>
        <div class="card-body">
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <form action="{{url('/master/subject/' . $subject->id)}}" method="get">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search module title..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">#</th>
                            <th width="25%">Module Title</th>
                            <th width="35%">Description</th>
                            <th width="15%">Type</th>
                            <th width="20%" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($modules as $module)
                        <tr>
                            <td class="text-center fw-bold">{{$module->order_id}}</td>
                            <td>{{$module->title}}</td>
                            <td class="small text-muted">{{ Str::limit($module->description, 60) }}</td>
                            <td>
                                @if($module->content == 1)
                                    <span class="badge bg-info text-dark"><i class="fas fa-align-left me-1"></i> Thread</span>
                                @elseif($module->content == 2)
                                    <span class="badge bg-danger"><i class="fas fa-video me-1"></i> Video</span>
                                @elseif($module->content == 3)
                                    <span class="badge bg-success"><i class="fas fa-comments me-1"></i> Conversation</span>
                                @else
                                    <span class="badge bg-secondary">Unknown</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    
                                    @if($module->content == '3')
                                        <a href="{{url('/master/conversation/scenario/' . $module->id)}}" class="btn btn-light btn-sm text-info" title="Manage Scenario">
                                            <i class="fas fa-cog"></i>
                                        </a>
                                    @else
                                        <a href="{{url('/master/module/' . $module->id)}}" class="btn btn-light btn-sm text-primary" title="Edit Content">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif

                                    <button class="btn btn-light btn-sm text-warning btn-edit" 
                                        data-id="{{$module->id}}"
                                        data-order="{{$module->order_id}}"
                                        data-title="{{$module->title}}"
                                        data-description="{{$module->description}}"
                                        data-content="{{$module->content}}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editModal"
                                        title="Edit Meta">
                                        <i class="fas fa-pen"></i>
                                    </button>

                                    <button class="btn btn-light btn-sm text-danger" onclick="confirmDelete('{{url('/master/module/delete/' . $module->id)}}')" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No modules created yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-end mt-3">
                {{$modules->links('pagination::bootstrap-5')}}
            </div>
        </div>
    </div>

    @if($subject->exam)
    <div class="card shadow-sm border-0 border-start border-4 border-warning">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1"><i class="fas fa-trophy text-warning me-2"></i>Final Exam</h5>
                <p class="mb-0 text-muted">{{ $subject->exam->title }} | {{ $subject->exam->questions->count() }} Questions</p>
            </div>
            <div>
              <a href="{{ url('/master/question-bank/exam/' . $subject->exam->id) }}" 
                class="btn btn-outline-primary btn-sm me-2">
                  <i class="fas fa-eye me-1"></i> View Questions
              </a>
                <button class="btn btn-outline-warning btn-sm me-2" onclick="alert('Feature to edit exam meta coming soon!')">
                    <i class="fas fa-pen"></i>
                </button>
            </div>
        </div>
    </div>
    @endif

</div>

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Module</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/module/add')}}">
                @csrf
                <input type="hidden" name="subject_id" value="{{$subject->id}}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Order Number <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="order_id" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Module Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content Type <span class="text-danger">*</span></label>
                        <select class="form-select" name="content" required>
                            <option value="1">Text Thread / Article</option>
                            <option value="2">Video Learning</option>
                            <option value="3">Interactive Conversation</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Module</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Module Meta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/module/add')}}">
                @csrf
                <input type="hidden" name="id" id="edit-id">
                <input type="hidden" name="subject_id" value="{{$subject->id}}">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Order Number</label>
                        <input type="number" class="form-control" id="edit-order" name="order_id" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Module Title</label>
                        <input type="text" class="form-control" id="edit-title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="edit-description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content Type</label>
                        <select class="form-select" id="edit-content" name="content" required>
                            <option value="1">Text Thread / Article</option>
                            <option value="2">Video Learning</option>
                            <option value="3">Interactive Conversation</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    // Notifications
    @if(session('message'))
        Swal.fire({ icon: 'success', title: 'Success!', text: "{{ session('message') }}", timer: 3000, showConfirmButton: false });
    @endif
    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Error!', text: "{{ session('error') }}" });
    @endif

    // Handle Edit Button
    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('edit-id').value = this.dataset.id;
                document.getElementById('edit-order').value = this.dataset.order;
                document.getElementById('edit-title').value = this.dataset.title;
                document.getElementById('edit-description').value = this.dataset.description;
                document.getElementById('edit-content').value = this.dataset.content;
            });
        });
    });

    function confirmDelete(url) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This module and all its content (Pretest, Posttest, Materials) will be deleted!",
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
</script>
@endsection
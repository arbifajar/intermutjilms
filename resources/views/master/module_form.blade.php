@extends('index')
@section('title', 'Manage Module Content')

@section('content')
<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Module Content: {{ $module->title }}</h3>
            <p class="text-muted mb-0">Subject: {{ $subject->name }} | Type: <span class="badge bg-primary">{{ $type }}</span></p>
        </div>
        <a href="{{url('/master/subject/' . $subject->id)}}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Modules
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-pen-nib me-2 text-primary"></i>Main Content Material</h5>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" action="{{url('/master/content/post')}}">
                @csrf
                <input type="hidden" name="id" value="{{ $content->id ?? '' }}">
                <input type="hidden" name="module_id" value="{{ $module->id }}">
                
                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $content->title ?? '' }}" required>
                        </div>
                        
                        @if($type == 'Threads')
                            <div class="mb-3">
                                <label class="form-label fw-bold">Article Content</label>
                                <div id="editor" style="height: 300px; background:white;">{!! $content->text ?? '' !!}</div>
                                <input type="hidden" name="content" id="hidden_content">
                            </div>
                        @elseif($type == 'Videos')
                            <div class="mb-3">
                                <label class="form-label fw-bold">Youtube Link</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fab fa-youtube text-danger"></i></span>
                                    <input type="text" name="link" id="video_link" class="form-control" value="{{ $content->link ?? '' }}" placeholder="https://www.youtube.com/watch?v=...">
                                </div>
                                <small class="text-muted">Paste the full YouTube URL.</small>
                            </div>
                        @else
                            <div class="alert alert-warning">Content type not recognized or handled separately.</div>
                        @endif
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Description / Summary</label>
                            <textarea name="description" class="form-control" rows="5">{{ $content->description ?? '' }}</textarea>
                        </div>

                        @if($type == 'Videos')
                            <div class="card bg-light border-0">
                                <div class="card-body p-2">
                                    <label class="small text-muted fw-bold mb-2">VIDEO PREVIEW</label>
                                    @if(isset($content->link) && $content->link != "")
                                        <div class="custom-yt-frame rounded overflow-hidden" id="myYoutubeVideo" data-url="{{ $content->link }}"></div>
                                    @else
                                        <div class="text-center py-4 text-muted border rounded bg-white">
                                            <i class="fas fa-film fa-2x mb-2"></i><br>No video linked
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-3 pt-3 border-top">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-save me-1"></i> Save Content
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-primary">1. Pre-Test (Opening)</h6>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addPretestModal">
                        <i class="fas fa-plus"></i> Add
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-borderless align-middle mb-0">
                            <thead class="text-muted small border-bottom">
                                <tr>
                                    <th class="ps-3">Title</th>
                                    <th class="text-center">Q's</th>
                                    <th class="text-end pe-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pretests as $pretest)
                                <tr>
                                    <td class="ps-3 fw-bold">{{ $pretest->title }}</td>
                                    <td class="text-center"><span class="badge bg-secondary rounded-pill">{{ $pretest->questions()->count() }}</span></td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group">
                                            <a href="{{ url('/master/question-bank/pretest/' . $pretest->id) }}" 
                                            class="btn btn-light btn-sm text-info" title="Manage Questions">
                                                <i class="fas fa-list"></i>
                                            </a>
                                            <button class="btn btn-light btn-sm text-warning btn-edit-test" 
                                                data-id="{{ $pretest->id }}" 
                                                data-title="{{ $pretest->title }}" 
                                                data-type="pretest"
                                                data-bs-toggle="modal" data-bs-target="#editTestModal"><i class="fas fa-pen"></i></button>
                                            <button class="btn btn-light btn-sm text-danger" onclick="confirmDelete('{{url('/master/pretest/delete/' . $pretest->id)}}')"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted small">No pre-tests available.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-success">2. Post-Test (Closing)</h6>
                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addPosttestModal">
                        <i class="fas fa-plus"></i> Add
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-borderless align-middle mb-0">
                            <thead class="text-muted small border-bottom">
                                <tr>
                                    <th class="ps-3">Title</th>
                                    <th class="text-center">Q's</th>
                                    <th class="text-end pe-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($posttests as $posttest)
                                <tr>
                                    <td class="ps-3 fw-bold">{{ $posttest->title }}</td>
                                    <td class="text-center"><span class="badge bg-secondary rounded-pill">{{ $posttest->questions()->count() }}</span></td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group">
                                            <a href="{{ url('/master/question-bank/posttest/' . $posttest->id) }}" 
                                            class="btn btn-light btn-sm text-info" title="Manage Questions">
                                                <i class="fas fa-list"></i>
                                            </a>
                                            <button class="btn btn-light btn-sm text-warning btn-edit-test" 
                                                data-id="{{ $posttest->id }}" 
                                                data-title="{{ $posttest->title }}" 
                                                data-type="posttest"
                                                data-bs-toggle="modal" data-bs-target="#editTestModal"><i class="fas fa-pen"></i></button>
                                            <button class="btn btn-light btn-sm text-danger" onclick="confirmDelete('{{url('/master/posttest/delete/' . $posttest->id)}}')"><i class="fas fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted small">No post-tests available.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="addPretestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Pre-Test</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/pretest/add')}}">
                @csrf
                <input type="hidden" name="module_id" value="{{ $module->id }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" required placeholder="e.g. Initial Assessment">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addPosttestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Post-Test</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{url('/master/posttest/add')}}">
                @csrf
                <input type="hidden" name="module_id" value="{{ $module->id }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" required placeholder="e.g. Final Evaluation">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editTestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Test</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editTestForm" method="post" action="">
                @csrf
                <input type="hidden" name="id" id="edit_test_id">
                <input type="hidden" name="module_id" value="{{ $module->id }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" id="edit_test_title" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('css')
<style>
    .custom-yt-frame {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%; /* 16:9 */
        height: 0;
        background-color: #000;
    }
    .custom-yt-frame iframe {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;
    }
</style>
@endsection

@section('js')
<script>
    // 1. Setup Quill (Only if element exists)
    const editorElement = document.getElementById('editor');
    if (editorElement) {
        const toolbarOptions = [
            ['bold', 'italic', 'underline', 'strike'],
            ['blockquote', 'code-block'],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'align': [] }],
            ['link', 'image', 'video'],
            ['clean']
        ];
        
        const quill = new Quill('#editor', {
            modules: { toolbar: toolbarOptions },
            theme: 'snow'
        });

        // Sync Quill to Hidden Input on Submit
        document.querySelector("form").addEventListener("submit", function () {
            document.querySelector("#hidden_content").value = quill.root.innerHTML;
        });
    }

    // 2. Setup YouTube Preview
    document.addEventListener("DOMContentLoaded", function() {
        const wrapper = document.getElementById('myYoutubeVideo');
        if(wrapper) {
            const rawLink = wrapper.getAttribute('data-url');
            const videoId = (rawLink.match(/^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/) && RegExp.$2.length === 11) ? RegExp.$2 : null;

            if (videoId) {
                wrapper.innerHTML = `<iframe src="https://www.youtube.com/embed/${videoId}" allowfullscreen></iframe>`;
            }
        }
    });

    // 3. Dynamic Edit Modal Script (Merger Pretest/Posttest logic)
    const editButtons = document.querySelectorAll('.btn-edit-test');
    editButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const title = this.dataset.title;
            const type = this.dataset.type; // 'pretest' or 'posttest'

            document.getElementById('edit_test_id').value = id;
            document.getElementById('edit_test_title').value = title;
            
            // Switch Form Action URL dynamically
            const form = document.getElementById('editTestForm');
            form.action = `{{ url('/master/') }}/${type}/add`;
        });
    });

    // 4. Notifications & Delete
    @if(session('message'))
        Swal.fire({ icon: 'success', title: 'Saved!', text: "{{ session('message') }}", timer: 2000, showConfirmButton: false });
    @endif

    function confirmDelete(url) {
        Swal.fire({
            title: 'Delete this item?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) window.location.href = url;
        });
    }
</script>
@endsection
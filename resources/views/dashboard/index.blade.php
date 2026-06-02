@extends('index')
@section('title', 'Dashboard Overview')

@section('content')
<div class="row">
    
    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2 f-w-400 text-muted">Partner Schools</h6>
                        <h4 class="mb-0 fw-bold">{{ $totalSchools }}</h4>
                    </div>
                    <div class="text-primary">
                        <i class="fas fa-school fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2 f-w-400 text-muted">Active Students</h6>
                        <h4 class="mb-0 fw-bold">{{ $totalStudents }}</h4>
                    </div>
                    <div class="text-success">
                        <i class="fas fa-users fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2 f-w-400 text-muted">Total Subjects</h6>
                        <h4 class="mb-0 fw-bold">{{ $totalSubjects }}</h4>
                    </div>
                    <div class="text-warning">
                        <i class="fas fa-book fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-2 f-w-400 text-muted">Total Assessments</h6>
                        <h4 class="mb-0 fw-bold">{{ $totalExams }}</h4>
                    </div>
                    <div class="text-danger">
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12 col-xl-4">
        <h5 class="mb-3 fw-bold">Academic Performance</h5>
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="mb-2 f-w-400 text-muted">Average Score (All Time)</h6>
                <h3 class="mb-3 text-primary">{{ number_format($averagePoints, 2) }}</h3>
                
                <div id="income-overview-chart" style="height: 300px;"></div>
                <p class="text-muted text-center mt-2 small">Weekly points distribution</p>
            </div>
        </div>
    </div>

    <div class="col-md-12 col-xl-8">
        <h5 class="mb-3 fw-bold">Recent Partners</h5>
        <div class="card shadow-sm tbl-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>School Name</th>
                                <th class="text-center">Participants</th>
                                <th class="text-end pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($schools as $school)
                                <tr>
                                    <td class="ps-4 text-muted">#{{ $school->id }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm bg-light-primary text-primary rounded-circle me-2 d-flex justify-content-center align-items-center" style="width: 30px; height: 30px;">
                                                <i class="fas fa-university fa-xs"></i>
                                            </div>
                                            <span class="fw-bold">{{ $school->name }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border">
                                            {{ $school->student_count ?? 0 }} Students
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="badge bg-success rounded-pill">Active</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        No partners found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('css')
<style>
    /* Optional: Custom style agar card terlihat lebih modern */
    .card {
        border-radius: 12px;
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-2px);
    }
    .avatar {
        display: inline-flex;
    }
</style>
@endsection

@section('js')
<script>
    // Placeholder untuk inisialisasi chart jika library chart (seperti ApexCharts) digunakan
    document.addEventListener("DOMContentLoaded", function() {
        // Cek apakah elemen chart ada
        if(document.querySelector("#income-overview-chart")) {
            // Logic chart disini
        }
    });
</script>
@endsection
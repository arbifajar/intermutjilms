@extends('index')
@section('title', 'Assessment Scoreboard')

@section('content')
<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Scoreboard</h3>
            <p class="text-muted mb-0">{{ $contextTitle }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ url('/assesment/export/analysis/' . $type . '/' . $id) }}" class="btn btn-success">
                <i class="fas fa-file-excel me-1"></i> Analysis (Excel)
            </a>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-uppercase mb-1">Average Score</h6>
                    <h2 class="mb-0 fw-bold">{{ number_format($analytics['average'], 1) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-uppercase mb-1">Highest Score</h6>
                    <h2 class="mb-0 fw-bold">{{ number_format($analytics['max'], 0) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-uppercase mb-1">Lowest Score</h6>
                    <h2 class="mb-0 fw-bold">{{ number_format($analytics['min'], 0) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-uppercase mb-1">Participants</h6>
                    <h2 class="mb-0 fw-bold">{{ $analytics['count'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <form action="" method="GET">
                <div class="row g-2 align-items-center">
                    <div class="col-auto">
                        <label class="fw-bold"><i class="fas fa-filter me-1"></i> Filter:</label>
                    </div>
                    <div class="col-md-4">
                        <select name="school_id" class="form-select select2" onchange="this.form.submit()">
                            <option value="">-- All Schools --</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" {{ request('school_id') == $school->id ? 'selected' : '' }}>
                                    {{ $school->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Student Name</th>
                            <th>School</th>
                            <th class="text-center">Total Score</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($studentsRaw as $student)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">{{ $student->name }}</div>
                                <small class="text-muted">ID: {{ $student->username }}</small>
                            </td>
                            <td>{{ $student->profile->school->name ?? '-' }}</td>
                            <td class="text-center">
                                <h5 class="fw-bold mb-0 text-primary">{{ $student->calculated_score }}</h5>
                            </td>
                            <td class="text-center">
                                @if($student->calculated_score >= 70) 
                                    <span class="badge bg-success">Passed</span>
                                @elseif($student->calculated_score > 0)
                                    <span class="badge bg-warning">Remedial</span>
                                @else
                                    <span class="badge bg-secondary">Not Attempted</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="{{ url('/assesment/detail/' . $type . '/' . $id . '/' . $student->id) }}" class="btn btn-sm btn-outline-info" title="View Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($type == 'module')
                                        {{-- Jika sedang lihat Scoreboard Modul -> Download Report Modul --}}
                                        <a href="{{ url('/assesment/export/module-report/' . $id . '/' . $student->id) }}" class="btn btn-sm btn-outline-secondary" title="Download Module Report">
                                            <i class="fas fa-file-alt"></i>
                                        </a>
                                    @elseif($type == 'exam')
                                        {{-- Jika sedang lihat Scoreboard Exam -> Download Sertifikat Subject --}}
                                        {{-- Note: $id disini adalah Exam ID. Kita butuh Subject ID. --}}
                                        {{-- Di controller scoreboard(), $id adalah $exam->id. Kita perlu passing subjectId ke view atau ambil dari relasi --}}
                                        
                                        {{-- Cara cepat: Asumsikan di controller scoreboard() kita pass variabel $subjectId atau $context --}}
                                        {{-- Mari kita update sedikit controller scoreboard agar mengirim subject_id --}}
                                        <a href="{{ url('/assesment/export/certificate/' . \App\Models\Exam::find($id)->subject_id . '/' . $student->id) }}" class="btn btn-sm btn-outline-warning" title="Download Certificate">
                                            <i class="fas fa-certificate"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No student data found for this filter.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3">
            {{ $studentsRaw->appends(request()->input())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    // Init select2 jika ada library nya
    $('.select2').select2({ theme: 'bootstrap-5' });
</script>
@endsection
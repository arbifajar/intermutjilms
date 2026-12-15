@extends('index')
@section('title', 'Hasil Belajar & Sertifikat')
@section('content')
<div class="container py-4">
<h4>Hasil belajar, rapor, dan sertifikat</h4>
<p>Nilai menggunakan skala 0–100. Esai dan percakapan yang belum dinilai ditampilkan sebagai menunggu penilaian.</p>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@forelse($subjects as $subject)
    @php($report = $subject->report)
    <div class="card mb-4"><div class="card-body">
        <h5>{{ $subject->name }}</h5>
        <div class="table-responsive"><table class="table">
            <thead><tr><th>Komponen</th><th>Nilai</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($report['modules'] as $row)
                <tr><td>{{ $row['title'] }}</td><td>{{ $row['score'] ?? '—' }}</td><td>{{ $row['status'] }}</td></tr>
            @endforeach
            <tr><td>Ujian akhir</td><td>{{ $report['exam']['score'] ?? '—' }}</td><td>{{ $report['exam']['status'] }}</td></tr>
            <tr><th>Nilai akhir</th><th>{{ $report['score'] ?? '—' }}</th><td></td></tr>
            </tbody>
        </table></div>
        @if($report['ready'])
            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-primary" href="{{ route('student.report.download', $subject->id) }}">Unduh rapor</a>
                <a class="btn btn-success" href="{{ route('student.certificate.download', $subject->id) }}">Unduh sertifikat</a>
            </div>
        @else
            <p class="text-muted mb-0">{{ $report['complete'] ? 'Pembelajaran selesai. Unduhan tersedia setelah seluruh nilai siap.' : 'Selesaikan semua modul dan ujian akhir untuk membuka unduhan.' }}</p>
        @endif
    </div></div>
@empty
    <p>Belum ada topik yang terdaftar untuk sekolah Anda.</p>
@endforelse
</div>
@endsection

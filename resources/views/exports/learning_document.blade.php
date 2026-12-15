<!doctype html>
<html lang="id"><head><meta charset="utf-8">
<style>
@page { margin: 42px; }
body { font-family: DejaVu Sans, sans-serif; color: #16324b; font-size: 12px; }
h1 { font-size: 30px; margin-bottom: 12px; }
h2 { font-size: 23px; }
.certificate { text-align: center; border: 3px solid #275d82; padding: 48px 30px; }
table { width: 100%; border-collapse: collapse; margin-top: 24px; }
th,td { padding: 10px; border-bottom: 1px solid #d5dfe7; text-align: left; }
.muted { color: #5d6f7c; }
</style></head><body>
@if($kind === 'certificate')
<div class="certificate">
    <p>{{ config('app.name') }}</p>
    <h1>Sertifikat Penyelesaian</h1>
    <p>Diberikan kepada</p><h2>{{ $student->name }}</h2>
    <p>{{ $student->profile?->school?->name }}</p>
    <p>Telah menyelesaikan seluruh modul dan ujian akhir</p>
    <h2>{{ $subject->name }}</h2>
    <p>Nilai akhir: <strong>{{ $report['score'] }} / 100</strong></p>
    <p class="muted">Diterbitkan {{ now()->format('d-m-Y') }} · LMS-{{ $subject->id }}-{{ $student->id }}</p>
</div>
@else
<h1>Rapor Pembelajaran</h1>
<h2>{{ $subject->name }}</h2>
<p>{{ $student->name }} · {{ $student->profile?->school?->name }}</p>
<table><thead><tr><th>Komponen</th><th>Nilai / 100</th></tr></thead><tbody>
@foreach($report['modules'] as $row)
<tr><td>{{ $row['title'] }}</td><td>{{ $row['score'] ?? 'Menunggu penilaian' }}</td></tr>
@endforeach
@if(isset($report['exam']))
<tr><td>Ujian akhir</td><td>{{ $report['exam']['score'] ?? 'Menunggu penilaian' }}</td></tr>
@endif
<tr><th>Nilai akhir</th><th>{{ $report['score'] }}</th></tr>
</tbody></table>
<p class="muted">Nilai modul reguler adalah rata-rata pretest dan posttest. Nilai akhir topik adalah rata-rata nilai setiap modul dan satu ujian akhir. Diterbitkan {{ now()->format('d-m-Y') }}.</p>
@endif
</body></html>

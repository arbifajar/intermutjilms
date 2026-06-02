<!DOCTYPE html>
<html>
<head>
    <title>Certificate</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; }
        .page-break { page-break-after: always; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
        
        .cert-title { font-size: 40px; color: #1a5f7a; margin-bottom: 10px; }
        .cert-student { font-size: 30px; border-bottom: 2px solid #333; display: inline-block; margin: 20px 0; }
        
        /* Layout Halaman 2 (Transkrip) */
        .transcript-table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .transcript-table th, .transcript-table td { border: 1px solid #999; padding: 12px; }
        .transcript-table th { background-color: #f0f0f0; }
        .final-row { background-color: #e8f4f8; font-weight: bold; }

        /* Hapus height: 90% yang bikin error halaman kosong */
        .cert-container {
            border: 10px double #1a5f7a;
            padding: 30px;
            /* height: 90%;  <-- HAPUS INI */
            min-height: 800px; /* Gunakan min-height agar border tetap panjang ke bawah */
            position: relative;
        }

        /* Sesuaikan ukuran font agar tidak terlalu besar di portrait */
        .cert-title { font-size: 32px; margin-bottom: 20px; }
        .student-name { font-size: 26px; margin: 20px 0; }
        
        /* Untuk Halaman Belakang */
        .transcript-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 12px; } /* Perkecil font tabel */
        .transcript-table th, .transcript-table td { padding: 8px; } /* Perkecil padding */
        
        /* Agar tanda tangan tidak terdorong terlalu jauh */
        .signatures { margin-top: 40px; }
    </style>
</head>
<body>

    <div class="cert-container text-center">
        <br><br>
        <h1 class="cert-title uppercase">Certificate of Completion</h1>
        <p>This is to certify that</p>
        
        <div class="cert-student">{{ $student->name }}</div>
        
        <p>Has successfully completed all modules and the final examination for the subject:</p>
        <h2 style="color: #d35400;">{{ $subject->name }}</h2>
        
        <p>Organized in collaboration with <strong>{{ $school->name }}</strong></p>
        
        <br><br><br>
        <table width="100%" style="margin-top: 50px;">
            <tr>
                <td align="center">
                    ______________________<br>
                    <strong>Program Director</strong>
                </td>
                <td align="center">
                    ______________________<br>
                    <strong>Head of Education</strong>
                </td>
            </tr>
        </table>
        
        <div style="position: absolute; bottom: 20px; width: 100%; text-align: center; font-size: 10px; color: #777;">
            Certificate ID: {{ md5($student->id . $subject->id) }} | Generated: {{ $date }}
        </div>
    </div>

    <div class="page-break"></div>

    <div style="padding: 30px;">
        <h2 class="text-center" style="border-bottom: 2px solid #333; padding-bottom: 10px;">Academic Transcript</h2>
        
        <table width="100%" style="margin-bottom: 20px;">
            <tr>
                <td><strong>Name:</strong> {{ $student->name }}</td>
                <td class="text-right"><strong>Subject:</strong> {{ $subject->name }}</td>
            </tr>
            <tr>
                <td><strong>ID:</strong> {{ $student->username }}</td>
                <td class="text-right"><strong>Date:</strong> {{ $date }}</td>
            </tr>
        </table>

        <table class="transcript-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="75%">Learning Component</th>
                    <th width="20%" class="text-center">Score (0-100)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transcript as $index => $item)
                <tr class="{{ isset($item['is_bold']) ? 'final-row' : '' }}">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td class="text-center">{{ number_format($item['score'], 1) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background-color: #333; color: #fff;">
                    <td colspan="2" class="text-right bold">FINAL GRADE AGGREGATE</td>
                    <td class="text-center bold">{{ number_format($finalGrade, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <br><br>
        <table width="100%">
            <tr>
                <td width="70%"></td>
                <td align="center">
                    <p>Verified by Instructor,</p>
                    <br><br><br>
                    <div style="border-bottom: 1px solid #000; width: 200px; margin: 0 auto;"></div>
                    <p>Digital Signature</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
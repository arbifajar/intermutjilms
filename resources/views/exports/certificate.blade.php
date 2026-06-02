<!DOCTYPE html>
<html>
<head>
    <title>Certificate of Completion</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        .page-break { page-break-after: always; }
        
        /* PAGE 1: FRONT */
        .container { border: 10px solid #ddd; padding: 20px; height: 90%; position: relative; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { width: 80px; height: 80px; margin-bottom: 10px; } /* Placeholder logo */
        .title { font-size: 36px; font-weight: bold; color: #2c3e50; text-transform: uppercase; margin: 0; }
        .subtitle { font-size: 18px; margin-top: 5px; color: #7f8c8d; }
        
        .content { text-align: center; margin-top: 40px; }
        .presented-to { font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; }
        .student-name { font-size: 32px; font-weight: bold; border-bottom: 2px solid #2c3e50; display: inline-block; padding-bottom: 5px; margin-bottom: 20px; }
        
        .description { font-size: 16px; line-height: 1.5; margin: 0 50px; }
        .subject-name { font-weight: bold; font-size: 20px; color: #2980b9; }
        
        .signatures { width: 100%; margin-top: 80px; }
        .sig-box { width: 40%; float: left; text-align: center; }
        .sig-box.right { float: right; }
        .sig-line { border-top: 1px solid #333; width: 80%; margin: 10px auto 5px auto; }
        .sig-role { font-size: 12px; color: #7f8c8d; }

        /* PAGE 2: TRANSCRIPT */
        .transcript-header { text-align: center; margin-bottom: 30px; border-bottom: 2px double #333; padding-bottom: 20px; }
        .table-grades { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table-grades th, .table-grades td { border: 1px solid #999; padding: 10px; text-align: left; }
        .table-grades th { background-color: #f2f2f2; }
        .final-score { text-align: right; font-size: 18px; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1 class="title">Certificate of Completion</h1>
            <p class="subtitle">LMS Platform Certification Program</p>
        </div>

        <div class="content">
            <p class="presented-to">This certificate is proudly presented to</p>
            <div class="student-name">{{ $student->name }}</div>
            
            <p class="description">
                For successfully completing the comprehensive curriculum and assessments for the subject:
                <br><br>
                <span class="subject-name">{{ $subjectName }}</span>
                <br><br>
                Conducted in partnership with <strong>{{ $school->name }}</strong>.
            </p>
        </div>

        <div class="signatures">
            <div class="sig-box">
                <br><br>
                <div class="sig-line"></div>
                <strong>{{ $director }}</strong>
                <div class="sig-role">Program Director</div>
            </div>
            <div class="sig-box right">
                <br><br>
                <div class="sig-line"></div>
                <strong>{{ $school->name }} Rep.</strong>
                <div class="sig-role">Partner School</div>
            </div>
        </div>
        
        <div style="clear: both;"></div>
        <div style="text-align: center; font-size: 10px; margin-top: 50px; color: #aaa;">
            Issued on: {{ $date }} | Verify at: {{ url('/') }}
        </div>
    </div>

    <div class="page-break"></div>

    <div style="padding: 40px;">
        <div class="transcript-header">
            <h2>Academic Transcript</h2>
            <p>Student ID: {{ $student->username }} | School: {{ $school->name }}</p>
        </div>

        <h3>Assessment Details: {{ $title }}</h3>
        
        <table class="table-grades">
            <thead>
                <tr>
                    <th width="70%">Assessment Component</th>
                    <th width="30%">Score</th>
                </tr>
            </thead>
            <tbody>
                @foreach($grades as $grade)
                <tr>
                    <td>{{ $grade['item'] }}</td>
                    <td style="font-weight: bold;">{{ $grade['score'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="final-score">
            FINAL SCORE: {{ number_format($finalScore, 2) }} / 100
        </div>

        <div class="signatures" style="margin-top: 100px;">
            <div class="sig-box right">
                <br><br>
                <div class="sig-line"></div>
                <strong>{{ $instructor }}</strong>
                <div class="sig-role">Instructor / Grader</div>
            </div>
        </div>
    </div>

</body>
</html>
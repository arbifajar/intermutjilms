<!DOCTYPE html>
<html>
<head>
    <title>Module Report</title>
    <style>
        body { font-family: sans-serif; }
        .box { border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; }
        .score-box { font-size: 24px; font-weight: bold; text-align: center; padding: 20px; background: #f9f9f9; border: 1px solid #eee; }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Module Competency Report</h2>
    <hr>
    
    <p><strong>Student:</strong> {{ $student->name }}</p>
    <p><strong>Module:</strong> {{ $module->title }}</p>
    <p><strong>Subject:</strong> {{ $module->subject->name }}</p>

    <h3>Assessment Results</h3>
    <table width="100%" cellspacing="10">
        <tr>
            <td width="33%">
                <div class="score-box">
                    {{ $pretest }}<br>
                    <span style="font-size: 12px; color: #777;">Pre-Test</span>
                </div>
            </td>
            <td width="33%">
                <div class="score-box">
                    {{ $posttest }}<br>
                    <span style="font-size: 12px; color: #777;">Post-Test</span>
                </div>
            </td>
            <td width="33%">
                <div class="score-box" style="background: #e8f4f8;">
                    {{ $average }}<br>
                    <span style="font-size: 12px; color: #777;">Average</span>
                </div>
            </td>
        </tr>
    </table>

    <div class="box">
        <h4>Progress Analysis</h4>
        @if($posttest > $pretest)
            <p style="color: green;">Congratulations! Your score improved by {{ $posttest - $pretest }} points after studying this module.</p>
        @elseif($posttest == $pretest)
            <p style="color: orange;">Your score remained stable.</p>
        @else
            <p style="color: red;">Note: Your post-test score is lower than your pre-test. Please review the material again.</p>
        @endif
    </div>
</body>
</html>
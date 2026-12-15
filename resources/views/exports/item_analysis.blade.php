<table>
    <thead>
        <tr>
            <th colspan="{{ 4 + count($questions) }}" style="font-size: 14px; font-weight: bold;">{{ $context }}</th>
        </tr>
        <tr>
            <th colspan="{{ 4 + count($questions) }}" style="font-style: italic;">Generated on: {{ date('d F Y H:i') }}</th>
        </tr>
        
        <tr>
            <th style="font-weight:bold; border: 1px solid #000000; text-align: center;">No</th>
            <th style="font-weight:bold; border: 1px solid #000000; text-align: center;">Student Name</th>
            <th style="font-weight:bold; border: 1px solid #000000; text-align: center;">School</th>
            
            @foreach($questions as $index => $q)
                <th style="font-weight:bold; text-align: center; border: 1px solid #000000; background-color: #f0f0f0;">
                    Q{{ $index + 1 }}
                    [{{ $q->label_type }}] - {{ $q->type == 1 ? 'PG' : 'Essay' }}
                </th>
            @endforeach
            
            <th style="font-weight:bold; border: 1px solid #000000; text-align: center;">Nilai / 100</th>
        </tr>
    </thead>

    <tbody>
        @foreach($students as $index => $student)
            <tr>
                <td style="border: 1px solid #000000; text-align: center;">{{ $index + 1 }}</td>
                <td style="border: 1px solid #000000;">{{ $student['name'] }}</td>
                <td style="border: 1px solid #000000;">{{ $student['school'] }}</td>
                
                @php $totalScore = 0; @endphp
                @foreach($questions as $q)
                    @php 
                        $score = $student['scores'][$q->id] ?? null; 
                        $totalScore += $score;
                    @endphp
                    <td style="text-align: center; border: 1px solid #000000; {{ $score == 0 ? 'background-color: #ffcccc;' : '' }}">
                        {{ $score ?? 'Menunggu' }}
                    </td>
                @endforeach

                <td style="font-weight:bold; border: 1px solid #000000; text-align: center;">{{ $student['score'] ?? 'Menunggu' }}</td>
            </tr>
        @endforeach
    </tbody>

    <tfoot>
        <tr>
            <td colspan="3" style="text-align: right; font-weight: bold; border: 1px solid #000000;">Rata-rata / 100:</td>
            @foreach($questions as $q)
                @php
                    $stats = $analytics[$q->id];
                    $avg = ($stats['total_attempts'] > 0) ? ($stats['total_score'] / $stats['total_attempts']) : 0;
                @endphp
                <td style="text-align: center; font-weight: bold; border: 1px solid #000000; {{ $avg < 50 ? 'color: red;' : 'color: green;' }}">
                    {{ number_format($avg, 1) }}
                </td>
            @endforeach
            <td style="border: 1px solid #000000;"></td>
        </tr>
        <tr>
            <td colspan="3" style="text-align: right; font-weight: bold; border: 1px solid #000000;">Difficulty:</td>
            @foreach($questions as $q)
                @php
                    $stats = $analytics[$q->id];
                    $difficulty = ($stats['total_attempts'] > 0) ? ($stats['total_score'] / $stats['total_attempts']) : 0;
                    
                    $label = 'Medium';
                    if($difficulty > 85) $label = 'Easy';
                    if($difficulty < 50) $label = 'Hard';
                @endphp
                <td style="text-align: center; font-size: 10px; border: 1px solid #000000;">
                    {{ $label }}
                </td>
            @endforeach
            <td style="border: 1px solid #000000;"></td>
        </tr>
    </tfoot>
</table>
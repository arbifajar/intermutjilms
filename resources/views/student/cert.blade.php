<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Kelulusan</title>
    <style>
        /* 1. Reset Margin Kertas PDF */
        @page { margin: 0cm; }

        /* 2. Style Dasar */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Helvetica', sans-serif;
            text-align: center;
        }

        /* 3. Wrapper Utama (Border Luar Abu-abu) */
        .wrapper {
            position: fixed;
            top: 10mm; left: 10mm; right: 10mm; bottom: 10mm;
            border: 8px solid #ddd;
            padding: 10px;
            box-sizing: border-box;
        }

        /* 4. Inner Container (Border Garis Hitam) */
        .inner-container {
            border: 2px solid #333;
            height: 100%;
            width: 100%;
            box-sizing: border-box;
            position: relative; 
        }

        /* --- PENGATURAN KONTEN UTAMA --- */
        .content-wrapper {
            padding-top: 30px; 
            padding-left: 30px;
            padding-right: 30px;
            padding-bottom: 100px; 
        }

        .logo img {
            max-height: 200px;
            margin-bottom: 10px;
        }

        h1 {
            font-size: 26px; 
            margin: 5px 0;
            text-transform: uppercase;
            color: #2c3e50;
        }

        .subtitle {
            font-size: 14px;
            color: #777;
            margin-bottom: 10px;
        }

        .label-to {
            font-size: 14px;
            margin-bottom: 5px;
            color: #000;
        }

        .recipient-name {
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
            text-decoration: underline;
            color: #000;
        }

        .achievement {
            font-size: 16px;
            margin: 15px 0;
            color: #444;
            line-height: 1.4;
        }

        .score {
            font-size: 24px;
            font-weight: bold;
            color: #27ae60;
            display: block;
            margin-top: 5px;
        }

        .date-section {
            font-size: 14px;
            font-style: italic;
            margin-top: 15px;
            color: #555;
        }

        /* --- PENGATURAN FOOTER (SOLUSI BATAS KANAN) --- */
        .footer-container {
            position: absolute;
            bottom: 50px; 
            
            /* UBAH DI SINI: */
            /* Jangan pakai width 100%, tapi kurangi biar ada jarak aman kiri-kanan */
            width: 88%; 
            /* Tengahkan elemen (100% - 88% = 12% dibagi 2 sisi = 6%) */
            left: 6%; 
            
            /* Padding dimatikan karena sudah dihandle oleh width & left */
            padding: 0; 
            box-sizing: border-box;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-cell {
            width: 50%;
            vertical-align: bottom;
            font-size: 11px;
            color: #666;
            line-height: 1.3;
        }

        .text-left { text-align: left; }
        .text-right { text-align: right; }

        .footer-cell strong {
            color: #333;
            display: block; 
            margin-bottom: 2px;
        }

    </style>
</head>
<body>

    <div class="wrapper">
        <div class="inner-container">
            
            <div class="content-wrapper">
                <div class="logo">
                    <img src="{{ public_path('/icon.png') }}" alt="Logo">
                </div>

                <h1>{{ $judul_sertifikat }}</h1>
                
                <p class="subtitle">Given as appreciation for completing the learning module</p>

                <p class="label-to">Given to:</p>
                
                <div class="recipient-name">{{ $nama_peserta }}</div>

                <div class="achievement">
                    With Total Achievement Points:
                    <span class="score">{{ $skor_total }} Points</span>
                </div>

                <div class="date-section">{{ $tanggal }}</div>
            </div>

            <div class="footer-container">
                <table class="footer-table">
                    <tr>
                        <td class="footer-cell text-left">
                            <strong>Hosted by:</strong>
                            {{ $penyelenggara }}<br>
                            Language Development Center
                        </td>
                        <td class="footer-cell text-right">
                            <strong>Platform LMS:</strong>
                            {{ $platform }}<br>
                            <i>Empowering Education through Technology</i>
                        </td>
                    </tr>
                </table>
            </div>

        </div>
    </div>

</body>
</html>
<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ItemAnalysisExport implements FromView, ShouldAutoSize, WithStyles, WithColumnWidths
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function view(): View
    {
        return view('exports.item_analysis', [
            'context' => $this->data['context'],
            'questions' => $this->data['questions'],
            'students' => $this->data['students'],
            'analytics' => $this->data['analytics']
        ]);
    }

    // 3. Tambahkan method columnWidths untuk memaksa lebar kolom
    public function columnWidths(): array
    {
        // Jika soal sedikit (misal kurang dari 5), kita perlebar kolom Identitas
        if (count($this->data['questions']) < 5) {
            return [
                'B' => 35, // Kolom Student Name dipaksa lebar 35
                'C' => 25, // Kolom School dipaksa lebar 25
            ];
        }

        // Jika soal banyak, biarkan AutoSize bekerja (return array kosong)
        return [];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Baris 1 (Judul): Wrap Text agar turun ke bawah jika masih kurang lebar
            1 => [
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_LEFT,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true // <--- 4. Penting: Izinkan text turun baris
                ]
            ],
            // ... styles lainnya TETAP SAMA ...
            3 => [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 
                    'startColor' => ['argb' => 'FFDDDDDD']
                ]
            ],
        ];
    }
}
<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;
use App\Models\Question;

class EssayGraderService
{
    /**
     * Menilai jawaban essay menggunakan OpenAI
     *
     * @param string $keywords Keyword atau Kunci Jawaban dari Guru
     * @param string $studentAnswer Jawaban Siswa
     * @param int $maxScore Skor maksimal soal ini
     * @return int Skor hasil penilaian
     */
    public function grade(string $keywords, string $studentAnswer, int $maxScore = 100): int
    {
        // Jika jawaban kosong, langsung beri nilai 0
        if (trim($studentAnswer) === '') {
            return 0;
        }

        // Susun Prompt untuk AI
        $prompt = "
            Bertindaklah sebagai guru yang objektif. Tugasmu adalah menilai jawaban essay siswa berdasarkan kata kunci (keywords) yang diberikan.
            
            Konteks Penilaian:
            1. Soal memiliki bobot nilai maksimal: {$maxScore}.
            2. Keywords/Kunci Jawaban Guru: '{$keywords}'.
            3. Jawaban Siswa: '{$studentAnswer}'.
            
            Instruksi:
            - Bandingkan jawaban siswa dengan keywords.
            - Analisis apakah esensi jawaban siswa sesuai dengan keywords.
            - Berikan nilai antara 0 sampai {$maxScore}.
            - Jangan terlalu pelit nilai jika maknanya mirip meski kata-katanya berbeda (semantic similarity).
            - Berikan HANYA output berupa angka integer (contoh: 85). Jangan ada teks lain.
        ";

        try {
            $result = OpenAI::chat()->create([
                'model' => 'gpt-3.5-turbo', // Gunakan gpt-4o-mini jika ingin lebih murah & cepat
                'messages' => [
                    ['role' => 'system', 'content' => 'Anda adalah sistem penilaian otomatis.'],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.3, // Rendah agar konsisten/tidak halusinasi
                'max_tokens' => 10,
            ]);

            $score = $result->choices[0]->message->content;

            // Bersihkan output (kadang AI masih ngasih titik di akhir angka)
            return (int) filter_var($score, FILTER_SANITIZE_NUMBER_INT);

        } catch (\Exception $e) {
            // Jika API Error (misal kuota habis), kembalikan nilai 0 atau flag khusus (-1)
            // Anda bisa log errornya di sini: Log::error($e->getMessage());
            return 0; 
        }
    }
}
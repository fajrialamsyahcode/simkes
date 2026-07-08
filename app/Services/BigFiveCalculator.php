<?php

namespace App\Services;

/**
 * BigFiveCalculator
 *
 * Menghitung skor 5 dimensi kepribadian Big Five Inventory (BFI-44).
 *
 * Rumus:
 *   Skor Dimensi = Σ Xi  (i = 1 sampai n)
 *   Item reverse = 6 − Xi  (skala 1–5)
 *   Rata-rata    = Σ Xi / n
 *
 * Interpretasi rata-rata:
 *   1.0 – 1.9 = Rendah
 *   2.0 – 3.0 = Sedang
 *   3.1 – 5.0 = Tinggi
 *
 * Implementasi penuh akan diselesaikan di Tahap 3.
 */
class BigFiveCalculator
{
    /**
     * Item yang harus di-reverse sebelum dijumlah.
     * Berdasarkan BFI-44 standar (John & Srivastava, 1999).
     */
    private const REVERSE_ITEMS = [2, 6, 8, 9, 12, 18, 21, 23, 24, 27, 31, 34, 35, 37, 41, 43];

    /**
     * Mapping item nomor ke dimensi.
     */
    private const DIMENSION_ITEMS = [
        'E' => [1, 6, 11, 16, 21, 26, 31, 36],
        'A' => [2, 7, 12, 17, 22, 27, 32, 37, 42],
        'C' => [3, 8, 13, 18, 23, 28, 33, 38, 43],
        'N' => [4, 9, 14, 19, 24, 29, 34, 39],
        'O' => [5, 10, 15, 20, 25, 30, 35, 40, 41, 44],
    ];

    /**
     * Hitung semua skor dimensi dari array jawaban.
     *
     * @param  array<int, int>  $answers  Key = nomor item (1-44), Value = skor (1-5)
     * @return array<string, array{score: float, avg: float, category: string, count: int}>
     */
    public function calculate(array $answers): array
    {
        $results = [];

        foreach (self::DIMENSION_ITEMS as $dimension => $items) {
            $scores = [];

            foreach ($items as $itemNo) {
                $raw = $answers[$itemNo] ?? 0;

                // Apply reverse scoring jika item masuk daftar reverse
                if (in_array($itemNo, self::REVERSE_ITEMS)) {
                    $raw = 6 - $raw;
                }

                $scores[] = $raw;
            }

            $count = count($scores);
            $total = array_sum($scores);
            $avg   = $count > 0 ? round($total / $count, 2) : 0;

            $results[$dimension] = [
                'score'    => $total,
                'avg'      => $avg,
                'count'    => $count,
                'category' => $this->interpret($avg),
            ];
        }

        return $results;
    }

    /**
     * Interpretasi rata-rata skor ke kategori.
     */
    public function interpret(float $avg): string
    {
        if ($avg >= 3.1) {
            return 'Tinggi';
        } elseif ($avg >= 2.0) {
            return 'Sedang';
        }

        return 'Rendah';
    }

    /**
     * Deskripsi singkat tiap dimensi.
     */
    public function getDimensionLabel(string $dimension): string
    {
        return match ($dimension) {
            'E' => 'Extraversion (Ekstraversi)',
            'A' => 'Agreeableness (Kesetujuan)',
            'C' => 'Conscientiousness (Ketelitian)',
            'N' => 'Neuroticism (Neurotisisme)',
            'O' => 'Openness to Experience (Keterbukaan)',
            default => $dimension,
        };
    }
}

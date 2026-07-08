<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\BigFiveQuestion;

class BigFiveQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            ['nomor' => 1, 'pernyataan' => 'Saya adalah seseorang yang banyak bicara.', 'dimensi' => 'Extraversion', 'is_reverse' => false],
            ['nomor' => 2, 'pernyataan' => 'Saya adalah seseorang yang cenderung mencari-cari kesalahan orang lain.', 'dimensi' => 'Agreeableness', 'is_reverse' => true],
            ['nomor' => 3, 'pernyataan' => 'Saya adalah seseorang yang melakukan pekerjaan secara menyeluruh.', 'dimensi' => 'Conscientiousness', 'is_reverse' => false],
            ['nomor' => 4, 'pernyataan' => 'Saya adalah seseorang yang mudah tertekan atau depresi.', 'dimensi' => 'Neuroticism', 'is_reverse' => false],
            ['nomor' => 5, 'pernyataan' => 'Saya adalah seseorang yang memiliki ide orisinal dan pembawa ide baru.', 'dimensi' => 'Openness', 'is_reverse' => false],
            ['nomor' => 6, 'pernyataan' => 'Saya adalah seseorang yang pendiam.', 'dimensi' => 'Extraversion', 'is_reverse' => true],
            ['nomor' => 7, 'pernyataan' => 'Saya adalah seseorang yang suka membantu dan tidak egois dengan orang lain.', 'dimensi' => 'Agreeableness', 'is_reverse' => false],
            ['nomor' => 8, 'pernyataan' => 'Saya adalah seseorang yang terkadang sedikit ceroboh.', 'dimensi' => 'Conscientiousness', 'is_reverse' => true],
            ['nomor' => 9, 'pernyataan' => 'Saya adalah seseorang yang santai dan dapat mengatasi stres dengan baik.', 'dimensi' => 'Neuroticism', 'is_reverse' => true],
            ['nomor' => 10, 'pernyataan' => 'Saya adalah seseorang yang penasaran mengenai banyak hal.', 'dimensi' => 'Openness', 'is_reverse' => false],
            ['nomor' => 11, 'pernyataan' => 'Saya adalah seseorang yang penuh energi.', 'dimensi' => 'Extraversion', 'is_reverse' => false],
            ['nomor' => 12, 'pernyataan' => 'Saya adalah seseorang yang sering memulai pertengkaran atau perdebatan.', 'dimensi' => 'Agreeableness', 'is_reverse' => true],
            ['nomor' => 13, 'pernyataan' => 'Saya adalah seseorang yang pekerja keras dan bisa diandalkan.', 'dimensi' => 'Conscientiousness', 'is_reverse' => false],
            ['nomor' => 14, 'pernyataan' => 'Saya adalah seseorang yang bisa menjadi tegang atau cemas.', 'dimensi' => 'Neuroticism', 'is_reverse' => false],
            ['nomor' => 15, 'pernyataan' => 'Saya adalah seseorang yang cerdik dan pemikir yang dalam.', 'dimensi' => 'Openness', 'is_reverse' => false],
            ['nomor' => 16, 'pernyataan' => 'Saya adalah seseorang yang menghasilkan banyak antusiasme.', 'dimensi' => 'Extraversion', 'is_reverse' => false],
            ['nomor' => 17, 'pernyataan' => 'Saya adalah seseorang yang mudah memaafkan.', 'dimensi' => 'Agreeableness', 'is_reverse' => false],
            ['nomor' => 18, 'pernyataan' => 'Saya adalah seseorang yang cenderung kurang terorganisir atau kurang rapi.', 'dimensi' => 'Conscientiousness', 'is_reverse' => true],
            ['nomor' => 19, 'pernyataan' => 'Saya adalah seseorang yang sering merasa khawatir.', 'dimensi' => 'Neuroticism', 'is_reverse' => false],
            ['nomor' => 20, 'pernyataan' => 'Saya adalah seseorang yang memiliki imajinasi aktif.', 'dimensi' => 'Openness', 'is_reverse' => false],
            ['nomor' => 21, 'pernyataan' => 'Saya adalah seseorang yang cenderung pendiam.', 'dimensi' => 'Extraversion', 'is_reverse' => true],
            ['nomor' => 22, 'pernyataan' => 'Saya adalah seseorang yang pada umumnya mudah percaya orang lain.', 'dimensi' => 'Agreeableness', 'is_reverse' => false],
            ['nomor' => 23, 'pernyataan' => 'Saya adalah seseorang yang cenderung malas.', 'dimensi' => 'Conscientiousness', 'is_reverse' => true],
            ['nomor' => 24, 'pernyataan' => 'Saya adalah seseorang yang secara emosional stabil, tidak mudah kesal.', 'dimensi' => 'Neuroticism', 'is_reverse' => true],
            ['nomor' => 25, 'pernyataan' => 'Saya adalah seseorang yang inventif atau banyak akal.', 'dimensi' => 'Openness', 'is_reverse' => false],
            ['nomor' => 26, 'pernyataan' => 'Saya adalah seseorang yang memiliki kepribadian asertif atau tegas.', 'dimensi' => 'Extraversion', 'is_reverse' => false],
            ['nomor' => 27, 'pernyataan' => 'Saya adalah seseorang yang bisa bersikap dingin dan penyendiri.', 'dimensi' => 'Agreeableness', 'is_reverse' => true],
            ['nomor' => 28, 'pernyataan' => 'Saya adalah seseorang yang gigih sampai sebuah tugas selesai.', 'dimensi' => 'Conscientiousness', 'is_reverse' => false],
            ['nomor' => 29, 'pernyataan' => 'Saya adalah seseorang yang bisa menjadi sangat murung atau moody.', 'dimensi' => 'Neuroticism', 'is_reverse' => false],
            ['nomor' => 30, 'pernyataan' => 'Saya adalah seseorang yang menghargai seni dan keindahan.', 'dimensi' => 'Openness', 'is_reverse' => false],
            ['nomor' => 31, 'pernyataan' => 'Saya adalah seseorang yang terkadang pemalu atau terhambat.', 'dimensi' => 'Extraversion', 'is_reverse' => true],
            ['nomor' => 32, 'pernyataan' => 'Saya adalah seseorang yang penuh pertimbangan dan baik hati pada hampir setiap orang.', 'dimensi' => 'Agreeableness', 'is_reverse' => false],
            ['nomor' => 33, 'pernyataan' => 'Saya adalah seseorang yang melakukan sesuatu dengan efisien.', 'dimensi' => 'Conscientiousness', 'is_reverse' => false],
            ['nomor' => 34, 'pernyataan' => 'Saya adalah seseorang yang tetap tenang dalam situasi tegang.', 'dimensi' => 'Neuroticism', 'is_reverse' => true],
            ['nomor' => 35, 'pernyataan' => 'Saya adalah seseorang yang lebih suka pekerjaan atau rutinitas biasa.', 'dimensi' => 'Openness', 'is_reverse' => true],
            ['nomor' => 36, 'pernyataan' => 'Saya adalah seseorang yang ramah dan suka berteman.', 'dimensi' => 'Extraversion', 'is_reverse' => false],
            ['nomor' => 37, 'pernyataan' => 'Saya adalah seseorang yang terkadang kasar pada orang lain.', 'dimensi' => 'Agreeableness', 'is_reverse' => true],
            ['nomor' => 38, 'pernyataan' => 'Saya adalah seseorang yang membuat rencana dan mengikutinya secara teratur.', 'dimensi' => 'Conscientiousness', 'is_reverse' => false],
            ['nomor' => 39, 'pernyataan' => 'Saya adalah seseorang yang mudah menjadi gugup.', 'dimensi' => 'Neuroticism', 'is_reverse' => false],
            ['nomor' => 40, 'pernyataan' => 'Saya adalah seseorang yang suka merefleksikan diri, bermain dengan ide.', 'dimensi' => 'Openness', 'is_reverse' => false],
            ['nomor' => 41, 'pernyataan' => 'Saya adalah seseorang yang memiliki sedikit minat artistik.', 'dimensi' => 'Openness', 'is_reverse' => true],
            ['nomor' => 42, 'pernyataan' => 'Saya adalah seseorang yang suka bekerja sama dengan orang lain.', 'dimensi' => 'Agreeableness', 'is_reverse' => false],
            ['nomor' => 43, 'pernyataan' => 'Saya adalah seseorang yang mudah teralihkan perhatiannya.', 'dimensi' => 'Conscientiousness', 'is_reverse' => true],
            ['nomor' => 44, 'pernyataan' => 'Saya adalah seseorang yang canggih dalam seni, musik, atau sastra.', 'dimensi' => 'Openness', 'is_reverse' => false],
        ];

        foreach ($questions as $question) {
            BigFiveQuestion::updateOrCreate(['nomor' => $question['nomor']], $question);
        }
    }
}

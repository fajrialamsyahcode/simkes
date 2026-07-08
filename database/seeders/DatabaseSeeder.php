<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan semua seeder secara berurutan.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            BigFiveQuestionSeeder::class,
            DemoDataSeeder::class,
        ]);
    }
}

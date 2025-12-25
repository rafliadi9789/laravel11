<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LokasiMesinSeeder::class,
            JenisMesinSeeder::class,
            MesinSeeder::class,
            TemplateChecklistSeeder::class,
            ItemChecklistTemplateSeeder::class, // << Tambahkan baris ini
            // Seeder berikutnya (ItemChecklistTemplateSeeder) akan ditambahkan di sini
        ]);
    }
}
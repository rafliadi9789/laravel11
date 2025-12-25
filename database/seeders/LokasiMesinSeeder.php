<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LokasiMesin; // Jangan lupa import modelnya
use Illuminate\Support\Facades\DB; // Alternatif jika ingin menggunakan Query Builder

class LokasiMesinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cara 1: Menggunakan Eloquent Model (direkomendasikan)
        LokasiMesin::create([
            'namaLokasi' => 'Assy Unit Line A',
            'deskripsiLokasi' => 'Jalur perakitan utama Plant 3 untuk produk Vario160 dan Stylo160',
            // 'lokasiID' akan auto-increment, created_at dan updated_at akan otomatis diisi
        ]);

        LokasiMesin::create([
            'namaLokasi' => 'Assy Unit Line B',
            'deskripsiLokasi' => 'Jalur perakitan utama Plant 3 untuk produk Scoopy dan Beat',
        ]);

        LokasiMesin::create([
            'namaLokasi' => 'Assy Unit Line C',
            'deskripsiLokasi' => 'Jalur perakitan utama Plant 3 untuk produk Genio dan Beat',
        ]);

        LokasiMesin::create([
            'namaLokasi' => 'Assy Unit Line D (3A/OnePack)',
            'deskripsiLokasi' => 'Jalur perakitan utama Plant 3A untuk produk Scoopy',
        ]);

    }
}
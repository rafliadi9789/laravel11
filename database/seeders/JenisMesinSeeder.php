<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisMesin; // Jangan lupa import model JenisMesin

class JenisMesinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        JenisMesin::create([
            'namaJenisMesin' => 'Main Line Conveyor',
            'deskripsiJenisMesin' => 'Conveyor utama untuk alur produksi di Plant 3/3A',
        ]);

        JenisMesin::create([
            'namaJenisMesin' => 'Convayer Sub Frame',
            'deskripsiJenisMesin' => 'Sub Conveyor Frame untuk alur produksi di Plant 3/3A',
        ]);

        JenisMesin::create([
            'namaJenisMesin' => 'Convayer Sub Engine',
            'deskripsiJenisMesin' => 'Sub Conveyor Engine untuk alur produksi di Plant 3/3A',
        ]);

        JenisMesin::create([
            'namaJenisMesin' => 'Pengisi Bensin/Volumetric',
            'deskripsiJenisMesin' => 'Mesin untuk mengisi bensin ke dalam tangki motor',
        ]);

        JenisMesin::create([
            'namaJenisMesin' => 'Steel Ball',
            'deskripsiJenisMesin' => 'Mesin untuk membuat steel ball',
        ]);

        JenisMesin::create([
            'namaJenisMesin' => 'Lifter Frame',
            'deskripsiJenisMesin' => 'Mesin untuk memindahkan frame motor',
        ]);
        
        JenisMesin::create([
            'namaJenisMesin' => 'Press Cone Race',
            'deskripsiJenisMesin' => 'Mesin untuk ............',
        ]);

        JenisMesin::create([
            'namaJenisMesin' => 'Numbering 1',
            'deskripsiJenisMesin' => 'Mesin untuk memberi nomor pada frame motor',
        ]);
        
        JenisMesin::create([
            'namaJenisMesin' => 'Numbering 2',
            'deskripsiJenisMesin' => 'Mesin untuk memindahkan frame motor',
        ]);

        JenisMesin::create([
            'namaJenisMesin' => 'Engine Lifter Main Line',
            'deskripsiJenisMesin' => 'Mesin untuk memindahkan engine motor',
        ]);

        JenisMesin::create([
            'namaJenisMesin' => 'Engine Lifter Sub Engine',
            'deskripsiJenisMesin' => 'Mesin untuk memindahkan engine motor',
        ]);
       
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mesin;

class MesinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        Mesin::create([
            'namaMesin' => 'Main Line Conveyor Line A',
            'kodeMesin' => 'P3-ALA-CV01',
            'deskripsi' => 'Conveyor utama di awal Line A',
            'statusAktual' => 'Normal',
            'lokasiID' => 1,      // Merujuk ke 'Assy Unit Line A'
            'jenisMesinID' => 1,  // Merujuk ke 'Main Line Conveyor'
        ]);
        Mesin::create([
            'namaMesin' => 'Conveyor Sub Frame Line A',
            'kodeMesin' => 'P3-ALA-CS01',
            'deskripsi' => 'Conveyor sub frame di Line A',
            'statusAktual' => 'Normal',
            'lokasiID' => 1,      // Merujuk ke 'Assy Unit Line A'
            'jenisMesinID' => 2,  // Merujuk ke 'Main Line Conveyor'
        ]);
        Mesin::create([
            'namaMesin' => 'Conveyor Sub Engine Line A',
            'kodeMesin' => 'P3-ALA-CE01',
            'deskripsi' => 'Conveyor sub engine di Line A',
            'statusAktual' => 'Normal',
            'lokasiID' => 1,      // Merujuk ke 'Assy Unit Line A'
            'jenisMesinID' => 3,  // Merujuk ke 'Convayer Sub Engine'
        ]);
        Mesin::create([
            'namaMesin' => 'Pengisi Bensin',
            'kodeMesin' => 'P3-ALA-PB01',
            'deskripsi' => 'Mesin pengisi bensin di Line A',
            'statusAktual' => 'Normal',
            'lokasiID' => 1,      // Merujuk ke 'Assy Unit Line A'
            'jenisMesinID' => 4,  // Merujuk ke 'Pengisi Bensin/Volumetric'
        ]);
        Mesin::create([
            'namaMesin' => 'Steel Ball Machine',
            'kodeMesin' => 'P3-ALA-SBM01',
            'deskripsi' => 'Mesin untuk membuat steel ball',
            'statusAktual' => 'Normal',
            'lokasiID' => 1,      // Merujuk ke 'Assy Unit Line A'
            'jenisMesinID' => 5,  // Merujuk ke 'Steel Ball'
        ]);
        Mesin::create([
            'namaMesin' => 'Lifter Frame Transfer',
            'kodeMesin' => 'P3-ALA-LF01',
            'deskripsi' => 'Lifter untuk memindahkan frame di Line A',
            'statusAktual' => 'Normal',
            'lokasiID' => 1,      // Merujuk ke 'Assy Unit Line A'
            'jenisMesinID' => 6,  // Merujuk ke 'Lifter Frame'
        ]);
        Mesin::create([
            'namaMesin' => 'Press Cone Race',
            'kodeMesin' => 'P3-ALA-PC01',
            'deskripsi' => 'Mesin Press Cone Race di Line A',
            'statusAktual' => 'Normal',
            'lokasiID' => 1,      // Merujuk ke 'Assy Unit Line A'
            'jenisMesinID' => 7,  // Merujuk ke 'Main Line Conveyor'
        ]);
        Mesin::create([
            'namaMesin' => 'Frame Numbering Machine 1',
            'kodeMesin' => 'P3-ALA-NUM01',
            'deskripsi' => 'Mesin penomoran rangka di Line A',
            'statusAktual' => 'Normal',
            'lokasiID' => 1,      // Merujuk ke 'Assy Unit Line A'
            'jenisMesinID' => 8,  // Merujuk ke 'Numbering A'
        ]);
        Mesin::create([
            'namaMesin' => 'Frame Numbering Machine 2',
            'kodeMesin' => 'P3-ALA-NUM02',
            'deskripsi' => 'Mesin penomoran rangka di Line A',
            'statusAktual' => 'Normal',
            'lokasiID' => 1,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 9,  // Merujuk ke 'Numbering B'
        ]);      
        Mesin::create([
            'namaMesin' => 'Engine Lifter Main Line',
            'kodeMesin' => 'P3-ALA-EL01',
            'deskripsi' => 'Mesin untuk memindahkan engine di Line A',
            'statusAktual' => 'Normal',
            'lokasiID' => 1,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 10, // Merujuk ke 'Engine Lifter Main Line'
        ]);
        Mesin::create([
            'namaMesin' => 'Engine Lifter Sub Engine',
            'kodeMesin' => 'P3-ALA-EL02',
            'deskripsi' => 'Mesin untuk memindahkan engine di Line A',
            'statusAktual' => 'Normal',
            'lokasiID' => 1,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 11, // Merujuk ke 'Engine Lifter Sub Engine'
        ]);
        Mesin::create([
            'namaMesin' => 'Main Line Conveyor Line B',
            'kodeMesin' => 'P3-ALB-CV01',
            'deskripsi' => 'Conveyor utama di awal Line B',
            'statusAktual' => 'Normal',
            'lokasiID' => 2,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 1,  // Merujuk ke 'Main Line Conveyor'
        ]);
        Mesin::create([
            'namaMesin' => 'Conveyor Sub Frame Line B',
            'kodeMesin' => 'P3-ALB-CS01',
            'deskripsi' => 'Conveyor sub frame di Line B',
            'statusAktual' => 'Normal',
            'lokasiID' => 2,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 2,  // Merujuk ke 'Convayer Sub Frame'
        ]);
        Mesin::create([
            'namaMesin' => 'Conveyor Sub Engine Line B',
            'kodeMesin' => 'P3-ALB-CE01',
            'deskripsi' => 'Conveyor sub engine di Line B',
            'statusAktual' => 'Normal',
            'lokasiID' => 2,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 3,  // Merujuk ke 'Convayer Sub Engine'
        ]);
        Mesin::create([
            'namaMesin' => 'Pengisi Bensin Line B',
            'kodeMesin' => 'P3-ALB-PB01',
            'deskripsi' => 'Mesin pengisi bensin di Line B',
            'statusAktual' => 'Normal',
            'lokasiID' => 2,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 4,  // Merujuk ke 'Pengisi Bensin/Volumetric'
        ]);
        Mesin::create([
            'namaMesin' => 'Steel Ball Machine Line B',
            'kodeMesin' => 'P3-ALB-SBM01',
            'deskripsi' => 'Mesin untuk membuat steel ball di Line B',
            'statusAktual' => 'Normal',
            'lokasiID' => 2,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 5,  // Merujuk ke 'Steel Ball'
        ]);
        Mesin::create([
            'namaMesin' => 'Lifter Frame Transfer Line B',
            'kodeMesin' => 'P3-ALB-LF01',
            'deskripsi' => 'Lifter untuk memindahkan frame di Line B',
            'statusAktual' => 'Normal',
            'lokasiID' => 2,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 6,  // Merujuk ke 'Lifter Frame'
        ]);
        Mesin::create([
            'namaMesin' => 'Press Cone Race',
            'kodeMesin' => 'P3-ALB-PC01',
            'deskripsi' => 'Mesin Press Cone Race di Line B',
            'statusAktual' => 'Normal',
            'lokasiID' => 2,      // Merujuk ke 'Assy Unit Line A'
            'jenisMesinID' => 7,  // Merujuk ke 'Main Line Conveyor'
        ]);
        Mesin::create([
            'namaMesin' => 'Frame Numbering Machine 1',
            'kodeMesin' => 'P3-ALB-NUM01',
            'deskripsi' => 'Mesin penomoran rangka di Line B',
            'statusAktual' => 'Normal',
            'lokasiID' => 2,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 8,  // Merujuk ke 'Numbering A'
        ]);
        Mesin::create([
            'namaMesin' => 'Frame Numbering Machine 2',
            'kodeMesin' => 'P3-ALB-NUM02',
            'deskripsi' => 'Mesin penomoran rangka di Line B',
            'statusAktual' => 'Normal',
            'lokasiID' => 2,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 9,  // Merujuk ke 'Numbering B'
        ]);
        Mesin::create([
            'namaMesin' => 'Engine Lifter Main Line',
            'kodeMesin' => 'P3-ALB-EL01',
            'deskripsi' => 'Mesin untuk memindahkan engine di Line B',
            'statusAktual' => 'Normal',
            'lokasiID' => 2,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 10, // Merujuk ke 'Engine Lifter Main Line'
        ]);
        Mesin::create([
            'namaMesin' => 'Engine Lifter Sub Engine',
            'kodeMesin' => 'P3-ALB-EL02',
            'deskripsi' => 'Mesin untuk memindahkan engine di Line B',
            'statusAktual' => 'Normal',
            'lokasiID' => 2,      // Merujuk ke 'Assy Unit Line B'
            'jenisMesinID' => 11, // Merujuk ke 'Engine Lifter Sub Engine'
        ]);
        Mesin::create([
            'namaMesin' => 'Main Line Conveyor Line C',
            'kodeMesin' => 'P3-ALC-CV01',
            'deskripsi' => 'Conveyor utama di awal Line C',
            'statusAktual' => 'Normal',
            'lokasiID' => 3,      // Merujuk ke 'Assy Unit Line C'
            'jenisMesinID' => 1,  // Merujuk ke 'Main Line Conveyor'
        ]);
        Mesin::create([
            'namaMesin' => 'Conveyor Sub Frame Line C',
            'kodeMesin' => 'P3-ALC-CS01',
            'deskripsi' => 'Conveyor sub frame di Line C',
            'statusAktual' => 'Normal',
            'lokasiID' => 3,      // Merujuk ke 'Assy Unit Line C'
            'jenisMesinID' => 2,  // Merujuk ke 'Convayer Sub Frame'
        ]);
        Mesin::create([
            'namaMesin' => 'Conveyor Sub Engine Line C',
            'kodeMesin' => 'P3-ALC-CE01',
            'deskripsi' => 'Conveyor sub engine di Line C',
            'statusAktual' => 'Normal',
            'lokasiID' => 3,      // Merujuk ke 'Assy Unit Line C'
            'jenisMesinID' => 3,  // Merujuk ke 'Convayer Sub Engine'
        ]);
        Mesin::create([
            'namaMesin' => 'Pengisi Bensin Line C',
            'kodeMesin' => 'P3-ALC-PB01',
            'deskripsi' => 'Mesin pengisi bensin di Line C',
            'statusAktual' => 'Normal',
            'lokasiID' => 3,      // Merujuk ke 'Assy Unit Line C'
            'jenisMesinID' => 4,  // Merujuk ke 'Pengisi Bensin/Volumetric'
        ]);
        Mesin::create([
            'namaMesin' => 'Steel Ball Machine Line C',
            'kodeMesin' => 'P3-ALC-SBM01',
            'deskripsi' => 'Mesin untuk membuat steel ball di Line C',
            'statusAktual' => 'Normal',
            'lokasiID' => 3,      // Merujuk ke 'Assy Unit Line C'
            'jenisMesinID' => 5,  // Merujuk ke 'Steel Ball'
        ]);
        Mesin::create([
            'namaMesin' => 'Lifter Frame Transfer Line C',
            'kodeMesin' => 'P3-ALC-LF01',
            'deskripsi' => 'Lifter untuk memindahkan frame di Line C',
            'statusAktual' => 'Normal',
            'lokasiID' => 3,      // Merujuk ke 'Assy Unit Line C'
            'jenisMesinID' => 6,  // Merujuk ke 'Lifter Frame'
        ]);
        Mesin::create([
            'namaMesin' => 'Press Cone Race',
            'kodeMesin' => 'P3-ALC-PC01',
            'deskripsi' => 'Mesin Press Cone Race di Line C',
            'statusAktual' => 'Normal',
            'lokasiID' => 3,      // Merujuk ke 'Assy Unit Line A'
            'jenisMesinID' => 7,  // Merujuk ke 'Main Line Conveyor'
        ]);
        Mesin::create([
            'namaMesin' => 'Frame Numbering Machine 1',
            'kodeMesin' => 'P3-ALC-NUM01',
            'deskripsi' => 'Mesin penomoran rangka di Line C',
            'statusAktual' => 'Normal',
            'lokasiID' => 3,      // Merujuk ke 'Assy Unit Line C'
            'jenisMesinID' => 8,  // Merujuk ke 'Numbering A'
        ]);
        Mesin::create([
            'namaMesin' => 'Frame Numbering Machine 2',
            'kodeMesin' => 'P3-ALC-NUM02',
            'deskripsi' => 'Mesin penomoran rangka di Line C',
            'statusAktual' => 'Normal',
            'lokasiID' => 3,      // Merujuk ke 'Assy Unit Line C'
            'jenisMesinID' => 9,  // Merujuk ke 'Numbering B'
        ]);
        Mesin::create([
            'namaMesin' => 'Engine Lifter Main Line',
            'kodeMesin' => 'P3-ALC-EL01',
            'deskripsi' => 'Mesin untuk memindahkan engine di Line C',
            'statusAktual' => 'Normal',
            'lokasiID' => 3,      // Merujuk ke 'Assy Unit Line C'
            'jenisMesinID' => 10, // Merujuk ke 'Engine Lifter Main Line'
        ]);
        Mesin::create([
            'namaMesin' => 'Engine Lifter Sub Engine',
            'kodeMesin' => 'P3-ALC-EL02',
            'deskripsi' => 'Mesin untuk memindahkan engine di Line C',
            'statusAktual' => 'Normal',
            'lokasiID' => 3,      // Merujuk ke 'Assy Unit Line C'
            'jenisMesinID' => 11, // Merujuk ke 'Engine Lifter Sub Engine'
        ]);
        Mesin::create([
            'namaMesin' => 'Main Line Conveyor Line D',
            'kodeMesin' => 'P3-ALD-CV01',
            'deskripsi' => 'Conveyor utama di awal Line D',
            'statusAktual' => 'Normal',
            'lokasiID' => 4,      // Merujuk ke 'Assy Unit Line D'
            'jenisMesinID' => 1,  // Merujuk ke 'Main Line Conveyor'
        ]);
        Mesin::create([
            'namaMesin' => 'Conveyor Sub Frame Line D',
            'kodeMesin' => 'P3-ALD-CS01',
            'deskripsi' => 'Conveyor sub frame di Line D',
            'statusAktual' => 'Normal',
            'lokasiID' => 4,      // Merujuk ke 'Assy Unit Line D'
            'jenisMesinID' => 2,  // Merujuk ke 'Convayer Sub Frame'
        ]);
        Mesin::create([
            'namaMesin' => 'Conveyor Sub Engine Line D',
            'kodeMesin' => 'P3-ALD-CE01',
            'deskripsi' => 'Conveyor sub engine di Line D',
            'statusAktual' => 'Normal',
            'lokasiID' => 4,      // Merujuk ke 'Assy Unit Line D'
            'jenisMesinID' => 3,  // Merujuk ke 'Convayer Sub Engine'
        ]);
        Mesin::create([
            'namaMesin' => 'Pengisi Bensin Line D',
            'kodeMesin' => 'P3-ALD-PB01',
            'deskripsi' => 'Mesin pengisi bensin di Line D',
            'statusAktual' => 'Normal',
            'lokasiID' => 4,      // Merujuk ke 'Assy Unit Line D'
            'jenisMesinID' => 4,  // Merujuk ke 'Pengisi Bensin/Volumetric'
        ]);
        Mesin::create([
            'namaMesin' => 'Steel Ball Machine Line D',
            'kodeMesin' => 'P3-ALD-SBM01',
            'deskripsi' => 'Mesin untuk membuat steel ball di Line D',
            'statusAktual' => 'Normal',
            'lokasiID' => 4,      // Merujuk ke 'Assy Unit Line D'
            'jenisMesinID' => 5,  // Merujuk ke 'Steel Ball'
        ]);
        Mesin::create([
            'namaMesin' => 'Lifter Frame Transfer Line D',
            'kodeMesin' => 'P3-ALD-LF01',
            'deskripsi' => 'Lifter untuk memindahkan frame di Line D',
            'statusAktual' => 'Normal',
            'lokasiID' => 4,      // Merujuk ke 'Assy Unit Line D'
            'jenisMesinID' => 6,  // Merujuk ke 'Lifter Frame'
        ]);
        Mesin::create([
            'namaMesin' => 'Press Cone Race',
            'kodeMesin' => 'P3-ALD-PC01',
            'deskripsi' => 'Mesin Press Cone Race di Line D',
            'statusAktual' => 'Normal',
            'lokasiID' => 4,      // Merujuk ke 'Assy Unit Line A'
            'jenisMesinID' => 7,  // Merujuk ke 'Main Line Conveyor'
        ]);
        Mesin::create([
            'namaMesin' => 'Frame Numbering Machine 1',
            'kodeMesin' => 'P3-ALD-NUM01',
            'deskripsi' => 'Mesin penomoran rangka di Line D',
            'statusAktual' => 'Normal',
            'lokasiID' => 4,      // Merujuk ke 'Assy Unit Line D'
            'jenisMesinID' => 8,  // Merujuk ke 'Numbering A'
        ]);
        Mesin::create([
            'namaMesin' => 'Frame Numbering Machine 2',
            'kodeMesin' => 'P3-ALD-NUM02',
            'deskripsi' => 'Mesin penomoran rangka di Line D',
            'statusAktual' => 'Normal',
            'lokasiID' => 4,      // Merujuk ke 'Assy Unit Line D'
            'jenisMesinID' => 9,  // Merujuk ke 'Numbering B'
        ]);
        Mesin::create([
            'namaMesin' => 'Engine Lifter Main Line',
            'kodeMesin' => 'P3-ALD-EL01',
            'deskripsi' => 'Mesin untuk memindahkan engine di Line D',
            'statusAktual' => 'Normal',
            'lokasiID' => 4,      // Merujuk ke 'Assy Unit Line D'
            'jenisMesinID' => 10, // Merujuk ke 'Engine Lifter Main Line'
        ]);
        Mesin::create([
            'namaMesin' => 'Engine Lifter Sub Engine',
            'kodeMesin' => 'P3-ALD-EL02',
            'deskripsi' => 'Mesin untuk memindahkan engine di Line D',
            'statusAktual' => 'Normal',
            'lokasiID' => 4,      // Merujuk ke 'Assy Unit Line D'
            'jenisMesinID' => 11, // Merujuk ke 'Engine Lifter Sub Engine'
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TemplateChecklist;

class TemplateChecklistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        TemplateChecklist::create([
            'namaTemplate' => 'Checklist Harian Main Line Conveyor',
            'deskripsi' => 'Pemeriksaan rutin harian untuk semua Main Line Conveyor',
            'jenisMesinID' => 1, // Spesifik untuk 'Main Line Conveyor'
        ]);
        TemplateChecklist::create([
            'namaTemplate' => 'Checklist Harian Convayer Sub Frame',
            'deskripsi' => 'Pemeriksaan rutin harian untuk semua Convayer Sub Frame',
            'jenisMesinID' => 2, // Spesifik untuk 'Convayer Sub Frame'
        ]);
        TemplateChecklist::create([
            'namaTemplate' => 'Checklist Harian Convayer Sub Engine',
            'deskripsi' => 'Pemeriksaan rutin harian untuk semua Convayer Sub Engine',
            'jenisMesinID' => 3, // Spesifik untuk 'Convayer Sub Engine'
        ]);
        TemplateChecklist::create([
            'namaTemplate' => 'Checklist Harian Pengisi Bensin',
            'deskripsi' => 'Pemeriksaan rutin harian untuk Mesin Volumetric Pengisi Bensin',
            'jenisMesinID' => 4, // Spesifik untuk 'Pengisi Bensin/Volumetric'
        ]);
        TemplateChecklist::create([
            'namaTemplate' => 'Checklist Harian Steel Ball',
            'deskripsi' => 'Pemeriksaan rutin harian untuk semua Steel Ball',
            'jenisMesinID' => 5, // Spesifik untuk 'Steel Ball'
        ]);
        TemplateChecklist::create([
            'namaTemplate' => 'Checklist Harian Lifter Frame',
            'deskripsi' => 'Pemeriksaan rutin harian untuk semua Lifter Frame',
            'jenisMesinID' => 6, // Spesifik untuk 'Lifter Frame'
        ]);
        TemplateChecklist::create([
            'namaTemplate' => 'Checklist Harian Press Cone Race',
            'deskripsi' => 'Pemeriksaan rutin harian untuk semua Press Cone Race',
            'jenisMesinID' => 7, // Spesifik untuk 'Press Cone'
        ]);
        TemplateChecklist::create([
            'namaTemplate' => 'Checklist Harian Numbering 1',
            'deskripsi' => 'Pemeriksaan rutin harian untuk semua Numbering A',
            'jenisMesinID' => 8, // Spesifik untuk 'Numbering A'
        ]);
        TemplateChecklist::create([
            'namaTemplate' => 'Checklist Harian Numbering 2',
            'deskripsi' => 'Pemeriksaan rutin harian untuk semua Numbering B',
            'jenisMesinID' => 9, // Spesifik untuk 'Numbering B'
        ]);
        TemplateChecklist::create([
            'namaTemplate' => 'Checklist Harian Engine Lifter Main Line',
            'deskripsi' => 'Pemeriksaan rutin harian untuk semua Engine Lifter Main Line',
            'jenisMesinID' => 10, // Spesifik untuk 'Engine Lifter Main Line'
        ]);
        TemplateChecklist::create([
            'namaTemplate' => 'Checklist Harian Engine Lifter Sub Engine',
            'deskripsi' => 'Pemeriksaan rutin harian untuk semua Engine Lifter Sub Engine',
            'jenisMesinID' => 11, // Spesifik untuk 'Engine Lifter Sub Engine'
        ]);

    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ItemChecklistTemplate;

class ItemChecklistTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $urutan = 0;

        // ID Template berdasarkan urutan di TemplateChecklistSeeder Anda
        // 1: Checklist Harian Main Line Conveyor
        // 2: Checklist Harian Convayer Sub Frame
        // 3: Checklist Harian Convayer Sub Engine
        // 4: Checklist Harian Pengisi Bensin
        // 5: Checklist Harian Steel Ball
        // 6: Checklist Harian Lifter Frame
        // 7: Checklist Harian Press Cone Race
        // 8: Checklist Harian Numbering 1
        // 9: Checklist Harian Numbering 2
        // 10: Checklist Harian Engine Lifter Main Line
        // 11: Checklist Harian Engine Lifter Sub Engine

        // Generic items (Anda bisa sesuaikan nanti)
        $genericItems = [
            ['nama' => 'Kebersihan Umum Area Mesin', 'standar' => 'Area bersih dari debu, oli, dan sisa material'],
            ['nama' => 'Periksa Kondisi Fisik Utama Mesin (Visual)', 'standar' => 'Tidak ada kerusakan terlihat, baut & mur kencang, tidak ada kebocoran'],
            ['nama' => 'Periksa Suara Mesin Saat Operasional', 'standar' => 'Suara normal, tidak ada getaran atau bunyi aneh/kasar'],
            ['nama' => 'Periksa Fungsi Tombol Darurat (Emergency Stop)', 'standar' => 'Berfungsi dengan baik saat diuji'],
            ['nama' => 'Periksa Pelumasan (Jika Ada)', 'standar' => 'Pelumasan pada titik yang ditentukan cukup, tidak berlebihan/kurang'],
            ['nama' => 'Periksa Indikator / Panel Kontrol', 'standar' => 'Semua indikator berfungsi, panel tidak ada kerusakan'],
        ];

        // Loop untuk template ID 1, 2, 3 (Conveyor-conveyor)
        for ($templateID = 1; $templateID <= 3; $templateID++) {
            $urutan = 0;
            foreach ($genericItems as $item) {
                ItemChecklistTemplate::create([
                    'templateID' => $templateID,
                    'namaItemPemeriksaan' => $item['nama'],
                    'standarAcuan' => $item['standar'],
                    'urutanTampil' => ++$urutan,
                ]);
            }
        }

        // Template ID 4: Checklist Harian Pengisi Bensin (Gunakan item detail Anda)
        $templatePengisiBensinID = 4;
        $urutan = 0;
        // === Bagian Yang Dibersihkan ===
        // Unit Mekanik
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Dibersihkan - Unit Mekanik: Support Tiang', 'standarAcuan' => 'Bersih dari kotoran', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Dibersihkan - Unit Mekanik: Tabung Volumetric', 'standarAcuan' => 'Bersih dari kotoran', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Dibersihkan - Unit Mekanik: Panel Control', 'standarAcuan' => 'Bersih dari kotoran', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Dibersihkan - Unit Mekanik: Ball Valve Pneumatic', 'standarAcuan' => 'Bersih dari kotoran', 'urutanTampil' => ++$urutan]);
        // Unit Pneumatik (Bagian Yang Dibersihkan)
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Dibersihkan - Unit Pneumatik: Tabung Penampung Bensin', 'standarAcuan' => 'Bersih dari kotoran', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Dibersihkan - Unit Pneumatik: Selang Bensin', 'standarAcuan' => 'Bersih dari kotoran', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Dibersihkan - Unit Pneumatik: Selang Pneumatic', 'standarAcuan' => 'Bersih dari kotoran', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Dibersihkan - Unit Pneumatik: Gun Volumetric', 'standarAcuan' => 'Bersih dari kotoran', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Dibersihkan - Unit Pneumatik: Switch On/Off', 'standarAcuan' => 'Bersih dari kotoran', 'urutanTampil' => ++$urutan]);
        // === Bagian Yang Diperiksa ===
        // Unit Mekanik (Bagian Yang Diperiksa)
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Diperiksa - Unit Mekanik: Support Tiang', 'standarAcuan' => 'Tidak retak', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Diperiksa - Unit Mekanik: Tank Penampungan Bensin', 'standarAcuan' => 'Tidak bocor', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Diperiksa - Unit Mekanik: Tabung Volumetric', 'standarAcuan' => 'Tidak bocor', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Diperiksa - Unit Mekanik: Takaran Pengisian Bensin Terjaga', 'standarAcuan' => '400-450 cc', 'urutanTampil' => ++$urutan]);
        // Unit Pneumatik (Bagian Yang Diperiksa)
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Diperiksa - Unit Pneumatik: Selang Bensin', 'standarAcuan' => 'Tidak bocor', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Diperiksa - Unit Pneumatik: Selang Pneumatic', 'standarAcuan' => 'Tidak bocor', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Diperiksa - Unit Pneumatik: Gun Volumetric', 'standarAcuan' => 'Tidak bocor', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Diperiksa - Unit Pneumatik: Switch On/Off', 'standarAcuan' => 'Berfungsi dan tidak bocor', 'urutanTampil' => ++$urutan]);
        ItemChecklistTemplate::create(['templateID' => $templatePengisiBensinID, 'namaItemPemeriksaan' => 'Bagian Yang Diperiksa - Unit Pneumatik: Ball Valve Pneumatic', 'standarAcuan' => 'Berfungsi dan tidak bocor', 'urutanTampil' => ++$urutan]);
        // Anda bisa menambahkan lebih banyak item detail dari kertas checklist Anda di sini

        // Loop untuk template ID 5 sampai 11 (Steel Ball s/d Engine Lifter Sub Engine)
        for ($templateID = 5; $templateID <= 11; $templateID++) {
            $urutan = 0;
            foreach ($genericItems as $item) {
                // Membuat nama item lebih spesifik ke template
                $namaTemplate = \App\Models\TemplateChecklist::find($templateID)->namaTemplate ?? "Template ID $templateID";
                ItemChecklistTemplate::create([
                    'templateID' => $templateID,
                    'namaItemPemeriksaan' => $item['nama'] . " (" . str_replace("Checklist Harian ", "", $namaTemplate) . ")",
                    'standarAcuan' => $item['standar'],
                    'urutanTampil' => ++$urutan,
                ]);
            }
        }
    }
}
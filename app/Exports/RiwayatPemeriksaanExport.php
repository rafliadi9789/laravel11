<?php

namespace App\Exports;

use App\Models\PemeriksaanHarian;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class RiwayatPemeriksaanExport implements FromView, WithEvents
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $query = PemeriksaanHarian::with(['mesin.lokasiMesin', 'operator', 'teknisi'])
            ->orderBy('tanggalInput', 'desc');

        if ($this->request->filled('start_date')) {
            $query->whereDate('tanggalInput', '>=', $this->request->start_date);
        }

        if ($this->request->filled('end_date')) {
            $query->whereDate('tanggalInput', '<=', $this->request->end_date);
        }

        if ($this->request->filled('mesin_id')) {
            $query->where('mesinID', $this->request->mesin_id);
        }

        if ($this->request->filled('status')) {
            $query->where('statusVerifikasi', $this->request->status);
        }
        $data = $query->get();

        return view('admin.history.laporan_excel', [
            'data' => $data,
            'start' => $this->request->start_date,
            'end' => $this->request->end_date
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Judul utama
                $sheet->mergeCells('A1:H1');
                $sheet->setCellValue('A1', 'Checksheet Autonomous Maintenance (Riwayat Pemeriksaan)');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => 'center'],
                ]);

                // Periode
                $sheet->mergeCells('A2:H2');
                $periode = 'Periode: ' .
                    ($this->request->start_date ? date('d M Y', strtotime($this->request->start_date)) : '-') .
                    ' s/d ' .
                    ($this->request->end_date ? date('d M Y', strtotime($this->request->end_date)) : '-');
                $sheet->setCellValue('A2', $periode);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

                // Style untuk header tabel
                $sheet->getStyle('A3:H3')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4F81BD']],
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                    'borders' => ['allBorders' => ['borderStyle' => 'thin']],
                ]);

                // Autofit kolom
                foreach (range('A', 'H') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                // Logo
                $drawing = new Drawing();
                $drawing->setName('Logo');
                $drawing->setDescription('Company Logo');
                $drawing->setPath(public_path('img/logo_ahm.png')); // Pastikan path benar
                $drawing->setHeight(40);
                $drawing->setCoordinates('A1');
                $drawing->setOffsetX(10);
                $drawing->setOffsetY(5);
                $drawing->setWorksheet($sheet);
            }
        ];
    }
}


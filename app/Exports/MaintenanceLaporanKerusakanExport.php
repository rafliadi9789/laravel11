<?php

namespace App\Exports;

use App\Models\LaporanKerusakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class MaintenanceLaporanKerusakanExport implements FromView, WithEvents, WithTitle
{
    protected $request;
    protected $kategori;

    public function __construct(Request $request, $kategori = 'riwayat')
    {
        $this->request = $request;
        $this->kategori = $kategori;
    }

    public function view(): View
    {
        $query = LaporanKerusakan::with(['mesin.lokasiMesin', 'pelapor', 'maintenanceEngineer']);

        if ($this->request->filled('mesin_id')) {
            $query->where('mesinID', $this->request->mesin_id);
        }
        if ($this->request->filled('start_date')) {
            $query->whereDate('tanggalLaporan', '>=', $this->request->start_date);
        }
        if ($this->request->filled('end_date')) {
            $query->whereDate('tanggalLaporan', '<=', $this->request->end_date);
        }

        if ($this->kategori === 'diproses') {
            $query->whereIn('statusLaporan', [
                'Sedang Ditinjau ME',
                'Menunggu Spare Part',
                'Perbaikan Dijadwalkan',
                'Selesai Diperbaiki - Tunggu Verifikasi Teknisi',
                'Gagal Verifikasi Pasca Perbaikan - Tinjau Ulang ME'
            ]);
        } else {
            $query->whereIn('statusLaporan', ['Selesai (Ditutup)', 'Ditolak/Tidak Valid']);
        }

        $data = $query->orderBy('tanggalLaporan')->get();

        return view('maintenance-engineer.laporan_excel', [
            'data' => $data,
            'start' => $this->request->start_date,
            'end' => $this->request->end_date,
        ]);
    }

    public function title(): string
    {
        return 'Laporan Kerusakan';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->mergeCells('A1:H1');
                $sheet->setCellValue('A1', 'Checksheet Autonomous Maintenance (Laporan Kerusakan)');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14],
                    'alignment' => ['horizontal' => 'center'],
                ]);

                $sheet->mergeCells('A2:H2');
                $periode = 'Periode: ' .
                    ($this->request->start_date ? date('d M Y', strtotime($this->request->start_date)) : '-') .
                    ' s/d ' .
                    ($this->request->end_date ? date('d M Y', strtotime($this->request->end_date)) : '-');
                $sheet->setCellValue('A2', $periode);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');

                $sheet->getStyle('A4:H4')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4F81BD']],
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                    'borders' => ['allBorders' => ['borderStyle' => 'thin']],
                ]);

                foreach (range('A', 'H') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                $drawing = new Drawing();
                $drawing->setName('Logo');
                $drawing->setDescription('Company Logo');
                $drawing->setPath(public_path('img/logo_ahm.png'));
                $drawing->setHeight(38);
                $drawing->setCoordinates('A1');
                $drawing->setOffsetX(10);
                $drawing->setOffsetY(5);
                $drawing->setWorksheet($sheet);
            }
        ];
    }
}

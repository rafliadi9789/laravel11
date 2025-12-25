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

class LaporanKerusakanExport implements FromView, WithEvents, WithTitle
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

        // Filtering umum
        if ($this->request->filled('mesin_id')) {
            $query->where('mesinID', $this->request->mesin_id);
        }
        if ($this->request->filled('start_date')) {
            $query->whereDate('tanggalLaporan', '>=', $this->request->start_date);
        }
        if ($this->request->filled('end_date')) {
            $query->whereDate('tanggalLaporan', '<=', $this->request->end_date);
        }

        // Kategori status
        if ($this->kategori === 'diproses') {
            $query->whereIn('statusLaporan', ['Sedang Ditinjau ME', 'Menunggu Verifikasi']);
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

                // Style untuk header tabel (baris ke-6 dst)
                $sheet->getStyle('A6:H6')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4F81BD']],
                    'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                    'borders' => ['allBorders' => ['borderStyle' => 'thin']],
                ]);

                // Autofit kolom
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

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PemeriksaanHarian;
use App\Models\User;
use App\Models\LokasiMesin;
use App\Models\Mesin;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\RiwayatPemeriksaanExport;

class HistoryController extends Controller
{
    /**
     * Menampilkan halaman utama riwayat aktivitas sistem.
     */
    public function index(Request $request)
    {
        // Query dasar (akan kita lengkapi dengan filter nanti)
        $query = PemeriksaanHarian::with(['mesin.lokasiMesin', 'operator', 'teknisi'])
                                    ->latest('tanggalInput');

            // ===================================
        // == MENERAPKAN LOGIKA FILTER ==
        // ===================================
        if ($request->filled('start_date')) {
            $query->whereDate('tanggalInput', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggalInput', '<=', $request->end_date);
        }
        if ($request->filled('user_id')) {
            $userId = $request->user_id;
            $query->where(function($q) use ($userId) {
                $q->where('operatorID', $userId)->orWhere('teknisiID', $userId);
            });
        }
        if ($request->filled('mesin_id')) {
            $query->where('mesinID', $request->mesin_id);
        }
        if ($request->filled('lokasi_id')) {
            $query->whereHas('mesin', function($q) use ($request) {
                $q->where('lokasiID', $request->lokasi_id);
            });
        }
        if ($request->filled('status')) {
            $query->where('statusVerifikasi', $request->status);
        }

        
        $daftarRiwayat = $query->paginate(20);

        // ==========================================================
        // == MENGAMBIL DATA UNTUK MENGISI OPSI FILTER DI VIEW ==
        // ==========================================================
        $users = User::orderBy('name')->get();
        $lokasi = LokasiMesin::orderBy('namaLokasi')->get();
        $mesin = Mesin::orderBy('namaMesin')->get();
        
        // Status-status yang mungkin untuk difilter
        $statuses = [
            'BelumDiverifikasi', 'Ditemukan Normal', 'Diperbaiki Teknisi - Normal',
            'Eskalasi Tidak Normal ke ME', 'Eskalasi Rusak ke ME',
            'BelumDiverifikasi (Pasca Perbaikan ME)', 
            'Verifikasi Pasca-Perbaikan OK - Mesin Normal',
            'Verifikasi Pasca-Perbaikan Gagal - Masih Bermasalah'
        ];

        return view('admin.history.index', [
            'title' => 'Riwayat Aktivitas Sistem',
            'daftarRiwayat' => $daftarRiwayat,
            'users' => $users,
            'lokasi' => $lokasi,
            'mesin' => $mesin,
            'statuses' => $statuses,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        return Excel::download(
            new RiwayatPemeriksaanExport($request),
            "riwayat_pemeriksaan_{$timestamp}.xlsx"
        );
    }

    public function exportPDF(Request $request)
    {
        $query = PemeriksaanHarian::with(['mesin.lokasiMesin', 'operator', 'teknisi'])
                                    ->latest('tanggalInput');

        // Terapkan filter dari $request seperti di index()
        if ($request->filled('start_date')) {
            $query->whereDate('tanggalInput', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggalInput', '<=', $request->end_date);
        }
        if ($request->filled('user_id')) {
            $query->where(function($q) use ($request) {
                $q->where('operatorID', $request->user_id)
                ->orWhere('teknisiID', $request->user_id);
            });
        }
        if ($request->filled('mesin_id')) {
            $query->where('mesinID', $request->mesin_id);
        }
        if ($request->filled('lokasi_id')) {
            $query->whereHas('mesin', function($q) use ($request) {
                $q->where('lokasiID', $request->lokasi_id);
            });
        }
        if ($request->filled('status')) {
            $query->where('statusVerifikasi', $request->status);
        }

        $data = $query->get();

        $pdf = Pdf::loadView('admin.history.pdf', [
            'data' => $data,
            'start' => $request->start_date,
            'end' => $request->end_date,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('riwayat_pemeriksaan_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }
}
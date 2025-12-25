<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PemeriksaanHarian;
use App\Models\User;
use App\Models\Mesin;
use App\Models\LokasiMesin;
use App\Models\LaporanKerusakan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $viewName = 'home';
        $data = [
            'title' => 'Dashboard',
            'user' => $user
        ];

        // ===================================
        // == BLOK UNTUK ROLE: OPERATOR ==
        // ===================================
        if ($user->role == 'Operator') {
            $viewName = 'dashboard.operator-dashboard';
            $data['title'] = 'Dashboard Operator';
            $data['appExplanation'] = "Selamat datang di Sistem Autonomous Maintenance. Aplikasi ini dirancang untuk membantu Anda dalam melakukan pemeriksaan rutin mesin, melaporkan kerusakan, dan memantau status tindak lanjut perbaikan secara efisien.";

            $pemeriksaanTerakhir = PemeriksaanHarian::where('operatorID', $user->id)->with(['mesin.lokasiMesin'])->latest('tanggalInput')->first();
            $data['pemeriksaanTerakhir'] = $pemeriksaanTerakhir;

            // Logika Progress Bar 1 Operator 1 Mesin
            $mesinTugas = $user->mesin;
            $data['mesinTugas'] = $mesinTugas;
            $data['persentaseSelesai'] = 0;
            $data['sudahInspeksiHariIni'] = false;
            if ($mesinTugas) {
                if (PemeriksaanHarian::where('operatorID', $user->id)->where('mesinID', $mesinTugas->mesinID)->whereDate('tanggalInput', Carbon::today())->exists()) {
                    $data['persentaseSelesai'] = 100;
                    $data['sudahInspeksiHariIni'] = true;
                }
            }

            // Logika Grafik Tren Operator
            $chartData = ['labels' => [], 'datasets' => [['label' => 'Normal', 'borderColor' => 'rgba(75, 192, 192, 1)', 'backgroundColor' => 'rgba(75, 192, 192, 0.2)', 'data' => [], 'fill' => true, 'tension' => 0.1], ['label' => 'Tidak Normal', 'borderColor' => 'rgba(255, 205, 86, 1)', 'backgroundColor' => 'rgba(255, 205, 86, 0.2)', 'data' => [], 'fill' => true, 'tension' => 0.1], ['label' => 'Rusak', 'borderColor' => 'rgba(255, 99, 132, 1)', 'backgroundColor' => 'rgba(255, 99, 132, 0.2)', 'data' => [], 'fill' => true, 'tension' => 0.1]]];
            if ($pemeriksaanTerakhir && $pemeriksaanTerakhir->mesin) {
                $idMesinGrafik = $pemeriksaanTerakhir->mesinID;
                $endDate = now()->endOfDay();
                $startDate = now()->subDays(6)->startOfDay();
                $tanggalRange = [];
                for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                    $formattedDate = $date->toDateString();
                    $tanggalRange[$formattedDate] = ['Normal' => 0, 'Tidak Normal' => 0, 'Rusak' => 0];
                    $chartData['labels'][] = $date->isoFormat('D MMM');
                }
                $pemeriksaanMingguan = PemeriksaanHarian::where('mesinID', $idMesinGrafik)->where('operatorID', $user->id)->whereBetween('tanggalInput', [$startDate, $endDate])->with('laporanKerusakan')->get();
                foreach ($pemeriksaanMingguan as $pemeriksaan) {
                    $tanggalPemeriksaan = Carbon::parse($pemeriksaan->tanggalInput)->toDateString();
                    if (isset($tanggalRange[$tanggalPemeriksaan])) {
                        $statusHariIni = 'Normal';
                        $statusPemeriksaanUtama = $pemeriksaan->laporanKerusakan ? strtolower($pemeriksaan->laporanKerusakan->statusLaporan) : strtolower($pemeriksaan->statusVerifikasi ?? '');
                        if (Str::contains($statusPemeriksaanUtama, ['rusak', 'eskalasi rusak'])) { $statusHariIni = 'Rusak'; } 
                        elseif (Str::contains($statusPemeriksaanUtama, ['tidak normal', 'eskalasi tidak normal', 'tunggu', 'proses', 'dijadwalkan', 'belum diverifikasi'])) { $statusHariIni = 'Tidak Normal'; }
                        if ($statusHariIni === 'Normal') $tanggalRange[$tanggalPemeriksaan]['Normal'] = 1;
                        elseif ($statusHariIni === 'Tidak Normal') $tanggalRange[$tanggalPemeriksaan]['Tidak Normal'] = 1;
                        elseif ($statusHariIni === 'Rusak') $tanggalRange[$tanggalPemeriksaan]['Rusak'] = 1;
                    }
                }
                foreach ($tanggalRange as $counts) {
                    $chartData['datasets'][0]['data'][] = $counts['Normal'];
                    $chartData['datasets'][1]['data'][] = $counts['Tidak Normal'];
                    $chartData['datasets'][2]['data'][] = $counts['Rusak'];
                }
            }
            $data['chartData'] = $chartData;
        }

        // ===================================
        // == BLOK UNTUK ROLE: TEKNISI ==
        // ===================================
        elseif ($user->role == 'Teknisi') {
            $viewName = 'dashboard.teknisi-dashboard';
            $data['title'] = 'Dashboard Teknisi';

            // Inisialisasi data default
            $data['tugasMenunggu'] = 0;
            $data['tugasSelesaiHariIni'] = 0;
            $data['chartKondisiData'] = ['labels' => ['Normal', 'Tidak Normal', 'Rusak'], 'data' => [0, 0, 0]];
            $data['mesinBermasalah'] = collect();

            if ($user->lokasi_id) {
                $lokasiID = $user->lokasi_id;

                // Data untuk KPI Utama
                $data['tugasMenunggu'] = PemeriksaanHarian::whereHas('mesin', fn($q) => $q->where('lokasiID', $lokasiID))
                    ->whereIn('statusVerifikasi', ['BelumDiverifikasi', 'Rusak-DilaporkanME', 'BelumDiverifikasi (Pasca Perbaikan ME)'])
                    ->count();

                $data['tugasSelesaiHariIni'] = PemeriksaanHarian::where('teknisiID', $user->id)
                    ->whereDate('tanggalVerifikasi', \Carbon\Carbon::today())
                    ->count();

                // Data untuk Grafik dan daftar mesin bermasalah
                $semuaMesinDiLokasi = Mesin::where('lokasiID', $lokasiID)->withCount(['laporanKerusakans as jumlah_rusak' => function ($query) {
                        $query->whereNotIn('statusLaporan', ['Selesai (Ditutup)', 'Ditolak/Tidak Valid']);
                    }])->get();

                $normalCount = $semuaMesinDiLokasi->where('statusAktual', 'Normal')->count();
                $rusakCount = $semuaMesinDiLokasi->filter(fn($mesin) => Str::contains(strtolower($mesin->statusAktual), 'rusak'))->count();
                $tidakNormalCount = $semuaMesinDiLokasi->count() - $normalCount - $rusakCount;
                
                $data['chartKondisiData'] = [
                    'labels' => ['Normal', 'Tidak Normal', 'Rusak'],
                    'data' => [$normalCount, $tidakNormalCount, $rusakCount]
                ];
                
                $data['mesinBermasalah'] = $semuaMesinDiLokasi
                    ->where('statusAktual', '!=', 'Normal') // Ambil semua yang tidak normal
                    ->sortByDesc('jumlah_rusak') // Urutkan berdasarkan jumlah laporan aktif
                    ->take(5); // Ambil 5 teratas
            }
        }

        // ===================================
        // == BLOK UNTUK ROLE: MAINTENANCE ENGINEER ==
        // ===================================
        elseif ($user->role == 'MaintenanceEngineer') {
            $viewName = 'dashboard.me-dashboard';
            $data['title'] = 'Dashboard Maintenance Engineer';
            $data['laporanBaru'] = LaporanKerusakan::where('statusLaporan', 'Baru')->count();
            $data['perbaikanBerlangsung'] = LaporanKerusakan::whereIn('statusLaporan', ['Sedang Ditinjau ME', 'Menunggu Spare Part', 'Perbaikan Dijadwalkan', 'Gagal Verifikasi Pasca Perbaikan - Tinjau Ulang ME'])->count();
            $data['perbaikanSelesaiBulanIni'] = LaporanKerusakan::where('statusLaporan', 'Selesai (Ditutup)')->whereMonth('updated_at', now()->month)->whereYear('updated_at', now()->year)->count();
            $data['daftarLaporanUrgent'] = LaporanKerusakan::with(['mesin.lokasiMesin', 'pelapor'])->where('statusLaporan', 'Baru')->orderBy('tanggalLaporan', 'desc')->limit(5)->get();
            $laporanPerLokasi = LaporanKerusakan::join('mesins', 'laporan_kerusakans.mesinID', '=', 'mesins.mesinID')->join('lokasi_mesins', 'mesins.lokasiID', '=', 'lokasi_mesins.lokasiID')->select('lokasi_mesins.namaLokasi', DB::raw('count(laporan_kerusakans.laporanID) as total'))->groupBy('lokasi_mesins.namaLokasi')->pluck('total', 'namaLokasi');
            $data['chartLokasiData'] = ['labels' => $laporanPerLokasi->keys(), 'data' => $laporanPerLokasi->values()];
        }

        // ===================================
        // == BLOK UNTUK ROLE: ADMIN ==
        // ===================================
        elseif ($user->role == 'Admin') {
            $viewName = 'dashboard.admin-dashboard';
            $data['title'] = 'Dashboard Admin';
            $data['totalPengguna'] = User::count();
            $data['totalMesin'] = Mesin::count();
            $data['totalLokasi'] = LokasiMesin::count();
            $data['inspeksiHariIni'] = PemeriksaanHarian::whereDate('tanggalInput', Carbon::today())->count();
            $roleCounts = User::select('role', DB::raw('count(*) as total'))->groupBy('role')->pluck('total', 'role');
            $data['chartRoleData'] = ['labels' => $roleCounts->keys(), 'data' => $roleCounts->values()];
            $inspeksiPerHari = PemeriksaanHarian::select(DB::raw('DATE(tanggalInput) as tanggal'), DB::raw('count(*) as total'))->where('tanggalInput', '>=', now()->subDays(6)->startOfDay())->groupBy('tanggal')->orderBy('tanggal', 'asc')->get()->keyBy('tanggal');
            $labelsAktivitas = []; $dataAktivitas = [];
            for ($i = 6; $i >= 0; $i--) {
                $tanggal = now()->subDays($i)->format('Y-m-d');
                $labelsAktivitas[] = now()->subDays($i)->isoFormat('D MMM');
                $dataAktivitas[] = $inspeksiPerHari->get($tanggal)->total ?? 0;
            }
            $data['chartAktivitasData'] = ['labels' => $labelsAktivitas, 'data' => $dataAktivitas];
            $data['penggunaTerbaru'] = User::latest()->limit(5)->get();
        }
        
        else {
            $data['title'] = 'Dashboard ' . ($user->role ?? 'Pengguna');
            $viewName = 'home';
        }

        if (view()->exists($viewName)) {
             return view($viewName, $data);
        } else {
             Log::error("View dashboard {$viewName} tidak ditemukan. Fallback ke home.");
             return view('home', ['title' => 'Dashboard', 'user' => $user]);
        }
    }
}
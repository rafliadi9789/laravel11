<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaporanKerusakan;
use App\Models\JadwalPerbaikan; 
use App\Models\Mesin;
use App\Models\PemeriksaanHarian;           
use App\Models\User;            
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use App\Exports\LaporanKerusakanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\MaintenanceLaporanKerusakanExport;

class MaintenanceEngineerController extends Controller
{
    /**
     * Menampilkan daftar laporan kerusakan yang perlu ditangani oleh Maintenance Engineer.
     */
    // Di dalam kelas MaintenanceEngineerController
    public function listLaporanKerusakan(Request $request)
    {
        $kategori = $request->query('kategori', 'baru'); 
        $query = LaporanKerusakan::query();
        $title = "Daftar Laporan Kerusakan";

        if ($kategori === 'baru') {
            $query->where('statusLaporan', 'Baru');
            $title = "Laporan Kerusakan Baru";
        } elseif ($kategori === 'diproses') {
            $query->whereIn('statusLaporan', [
                'Sedang Ditinjau ME', 
                'Menunggu Spare Part', 
                'Perbaikan Dijadwalkan', 
                'Selesai Diperbaiki - Tunggu Verifikasi Teknisi',
                'Gagal Verifikasi Pasca Perbaikan - Tinjau Ulang ME' 
            ]);
            $title = "Laporan Kerusakan Diproses";
        } elseif ($kategori === 'selesai') {
            $query->whereIn('statusLaporan', ['Selesai (Ditutup)', 'Ditolak/Tidak Valid']);
            $title = "Laporan Kerusakan Selesai/Ditolak";
        } else {
            $query->whereNotIn('statusLaporan', ['Selesai (Ditutup)', 'Ditolak/Tidak Valid']);
            $title = "Semua Laporan Kerusakan Aktif";
        }

        $selectedStatusFilter = null;
        if ($kategori === 'diproses' && $request->has('status_filter')) {
            $selectedStatusFilter = $request->query('status_filter');
            if (!empty($selectedStatusFilter)) {
                $query->where('statusLaporan', $selectedStatusFilter);
            }
        }

        $daftarLaporan = $query->with([
                                'mesin' => function ($q) { $q->with(['lokasiMesin', 'jenisMesin']); }, 
                                'pelapor', 
                                'pemeriksaanHarian'
                            ])
                            ->orderBy('tanggalLaporan', 'desc')
                            ->paginate(10)
                            ->appends($request->query());

        $mesins = Mesin::orderBy('namaMesin')->get();

        $statusUntukFilterDiproses = [
            'Sedang Ditinjau ME', 
            'Menunggu Spare Part', 
            'Perbaikan Dijadwalkan', 
            'Selesai Diperbaiki - Tunggu Verifikasi Teknisi',
            'Gagal Verifikasi Pasca Perbaikan - Tinjau Ulang ME' 
        ];
            return view('maintenance-engineer.laporan.index', [
            'title' => $title,
            'daftarLaporan' => $daftarLaporan,
            'mesins' => $mesins,
            'kategoriAktif' => $kategori,
            'statusUntukFilter' => $statusUntukFilterDiproses,
            'selectedStatusFilter' => $selectedStatusFilter,
        ]);
    }
    public function showLaporanKerusakanDetail(LaporanKerusakan $laporanKerusakan)
    {
        // Eager load relasi yang dibutuhkan untuk ditampilkan di halaman detail
        $laporanKerusakan->load([
            'mesin' => function ($query) {
                $query->with(['lokasiMesin', 'jenisMesin']);
            },
            'pelapor', // User yang melaporkan (Teknisi/Operator)
            'pemeriksaanHarian' => function ($query) {
                // Jika ada pemeriksaan harian terkait, ambil juga detail itemnya
                $query->with(['detailPemeriksaanHarians.itemChecklistTemplate', 'operator', 'teknisi']);
            },
            // 'maintenanceEngineer' // Nanti jika sudah ada ME yang di-assign ke laporan ini
        ]);

        return view('maintenance-engineer.laporan.show', [
            'title' => 'Detail Laporan Kerusakan: Mesin ' . ($laporanKerusakan->mesin->kodeMesin ?? 'N/A'),
            'laporan' => $laporanKerusakan
        ]);
    }

    public function updateStatusLaporan(Request $request, LaporanKerusakan $laporanKerusakan)
    {

        // Daftar status yang diizinkan untuk diupdate oleh ME
        $allowedStatus = [
            'Sedang Ditinjau ME',
            'Menunggu Spare Part',
            'Siap Dijadwalkan',
            'Perbaikan Dijadwalkan', 
            'Selesai Diperbaiki - Tunggu Verifikasi Teknisi',
            'Selesai (Ditutup)',
            'Ditolak/Tidak Valid'
        ];

        $validatedData = $request->validate([
            'status_laporan_baru' => ['required', 'string', Rule::in($allowedStatus)],
            // Anda bisa menambahkan validasi untuk field lain jika ada, misalnya 'catatan_me'
        ]);

        try {
            $statusLama = $laporanKerusakan->statusLaporan;
            $statusLaporanBaru = $validatedData['status_laporan_baru'];

            $laporanKerusakan->statusLaporan = $statusLaporanBaru;
            
            // Logika tambahan berdasarkan perubahan status
            if ($statusLaporanBaru === 'Selesai Diperbaiki - Tunggu Verifikasi Teknisi') {
                // Jika perbaikan oleh ME selesai, ubah status mesin agar bisa diverifikasi Teknisi lagi
                $mesin = $laporanKerusakan->mesin;
                if ($mesin) {
                    $mesin->statusAktual = 'Menunggu Verifikasi Akhir Teknisi'; // Status baru untuk mesin
                    $mesin->save();
                }
                // Reset juga status verifikasi di PemeriksaanHarian terkait (jika ada) agar muncul di list Teknisi
                if ($laporanKerusakan->pemeriksaanHarian) {
                    $laporanKerusakan->pemeriksaanHarian->statusVerifikasi = 'BelumDiverifikasi (Pasca Perbaikan ME)'; // Status baru
                    // $laporanKerusakan->pemeriksaanHarian->teknisiID = null; // Kosongkan teknisiID agar bisa diverif ulang
                    // $laporanKerusakan->pemeriksaanHarian->tanggalVerifikasi = null; // Kosongkan tanggal verif
                    // $laporanKerusakan->pemeriksaanHarian->catatan_teknisi = null; // Kosongkan catatan teknisi sebelumnya
                    $laporanKerusakan->pemeriksaanHarian->save();
                }

            } elseif ($statusLaporanBaru === 'Selesai (Ditutup)') {
                // Jika laporan ditutup dan dianggap selesai (misalnya setelah verifikasi teknisi akhir OK, atau ME putuskan selesai)
                $mesin = $laporanKerusakan->mesin;
                if ($mesin && $mesin->statusAktual !== 'Normal') { // Hanya ubah jika belum Normal
                    // Jika status terakhir mesin masih menunjukkan masalah, dan ME menutup laporan,
                    // asumsikan mesin kembali Normal atau masalah dianggap selesai.
                    // Ini perlu dikonfirmasi dengan logika bisnis Anda.
                    // $mesin->statusAktual = 'Normal';
                    // $mesin->save();
                    Log::info("Laporan Kerusakan ID {$laporanKerusakan->laporanID} ditutup. Status mesin {$mesin->statusAktual} tidak diubah otomatis ke Normal oleh ME saat ini.");
                }
                 // Jika ada PemeriksaanHarian terkait, statusnya mungkin juga perlu diupdate
                if ($laporanKerusakan->pemeriksaanHarian && $laporanKerusakan->pemeriksaanHarian->statusVerifikasi !== 'Diverifikasi Normal') {
                    // $laporanKerusakan->pemeriksaanHarian->statusVerifikasi = 'Selesai Ditangani ME';
                    // $laporanKerusakan->pemeriksaanHarian->save();
                }


            } elseif ($statusLaporanBaru === 'Perbaikan Dijadwalkan') {
                 // Jika status adalah 'Perbaikan Dijadwalkan', update juga status mesin
                $mesin = $laporanKerusakan->mesin;
                if ($mesin) {
                    $mesin->statusAktual = 'Perbaikan Dijadwalkan';
                    $mesin->save();
                }
            }
            // Tambahkan logika lain jika diperlukan untuk status lain

            $laporanKerusakan->save();

            return redirect()->route('me.laporanKerusakan.show', $laporanKerusakan->laporanID)
                             ->with('success', 'Status laporan kerusakan berhasil diupdate menjadi: ' . $statusLaporanBaru);

        } catch (\Exception $e) {
            Log::error('Error saat update status laporan kerusakan: ' . $e->getMessage() . ' Stack: ' . $e->getTraceAsString());
            return redirect()->back()
                             ->with('error', 'Terjadi kesalahan saat mengupdate status laporan. Detail: ' . $e->getMessage())
                             ->withInput();
        }
    }
    /**
     * Menampilkan form untuk membuat Jadwal Perbaikan baru untuk LaporanKerusakan tertentu.
     */
    public function createJadwalPerbaikan(LaporanKerusakan $laporanKerusakan)
    {
        // Pastikan laporan ini memang bisa dijadwalkan (misalnya statusnya bukan 'Selesai')
        if (in_array($laporanKerusakan->statusLaporan, ['Selesai (Ditutup)', 'Ditolak/Tidak Valid', 'Perbaikan Dijadwalkan'])) {
            return redirect()->route('me.laporanKerusakan.show', $laporanKerusakan->laporanID)
                             ->with('info', 'Laporan kerusakan ini statusnya ' . $laporanKerusakan->statusLaporan . ' dan tidak bisa dijadwalkan ulang saat ini.');
        }

        // Ambil daftar ME untuk pilihan "Ditangani Oleh" jika diperlukan di form
        // Untuk sekarang, kita asumsikan ME yang login yang akan menangani/membuat jadwal
        // $maintenanceEngineers = User::where('role', 'MaintenanceEngineer')->orderBy('name')->get();

        return view('maintenance-engineer.jadwal.create', [
            'title' => 'Buat Jadwal Perbaikan untuk Laporan ID: ' . $laporanKerusakan->laporanID,
            'laporanKerusakan' => $laporanKerusakan,
            // 'maintenanceEngineers' => $maintenanceEngineers,
        ]);
    }

    /**
     * Menyimpan Jadwal Perbaikan baru ke database.
     */
    public function storeJadwalPerbaikan(Request $request)
    {
        $validatedData = $request->validate([
            'laporanKerusakanID'        => 'required|exists:laporan_kerusakans,laporanID',
            // 'maintenanceEngineerID'  => 'required|exists:users,id', // Akan diambil dari Auth::id()
            'tanggalJadwalMulai'        => 'required|date',
            'tanggalJadwalSelesaiTarget'=> 'required|date|after_or_equal:tanggalJadwalMulai',
            'personelLapangan'          => 'nullable|string|max:255',
            'instruksiPerbaikan'        => 'nullable|string|max:2000',
            // statusPengerjaanME akan default 'Dijadwalkan' dari migrasi
        ]);

        $maintenanceEngineerID = Auth::id(); // ME yang login yang membuat jadwal

        DB::beginTransaction();
        try {
            $jadwalBaru = JadwalPerbaikan::create([
                'laporanKerusakanID'        => $validatedData['laporanKerusakanID'],
                'maintenanceEngineerID'     => $maintenanceEngineerID,
                'tanggalJadwalMulai'        => $validatedData['tanggalJadwalMulai'],
                'tanggalJadwalSelesaiTarget'=> $validatedData['tanggalJadwalSelesaiTarget'],
                'personelLapangan'          => $validatedData['personelLapangan'],
                'instruksiPerbaikan'        => $validatedData['instruksiPerbaikan'],
                // statusPengerjaanME akan otomatis di-set ke 'Dijadwalkan' dari migrasi
            ]);
            // Update status LaporanKerusakan menjadi 'Perbaikan Dijadwalkan'
            $laporanKerusakan = LaporanKerusakan::find($validatedData['laporanKerusakanID']);
            if ($laporanKerusakan) {
                $laporanKerusakan->statusLaporan = 'Perbaikan Dijadwalkan';
                // Jika ME yang membuat jadwal ini juga yang ditugaskan, update maintenanceEngineerID di LaporanKerusakan
                if (is_null($laporanKerusakan->maintenanceEngineerID)) {
                    $laporanKerusakan->maintenanceEngineerID = $maintenanceEngineerID;
                }
                $laporanKerusakan->save();

                // Update status mesin jika perlu
                $mesin = $laporanKerusakan->mesin;
                if ($mesin && $mesin->statusAktual !== 'Perbaikan Dijadwalkan') {
                    $mesin->statusAktual = 'Perbaikan Dijadwalkan';
                    $mesin->save();
                }
            }
            
            DB::commit();
            return redirect()->route('me.laporanKerusakan.show', $laporanKerusakan->laporanID)
                             ->with('success', 'Jadwal perbaikan berhasil dibuat dan status laporan diupdate.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saat membuat jadwal perbaikan: ' . $e->getMessage() . ' Stack: ' . $e->getTraceAsString());
            return redirect()->back()
                             ->with('error', 'Terjadi kesalahan saat membuat jadwal perbaikan. Detail: ' . $e->getMessage())
                             ->withInput();
        }
    }
    public function listJadwalPerbaikan(Request $request)
    {
        // Untuk ME, kita mungkin ingin menampilkan semua jadwal, atau filter berdasarkan status pengerjaan
        // Untuk saat ini, kita tampilkan semua yang belum 'SelesaiOlehME' atau 'Dibatalkan'
        $query = JadwalPerbaikan::whereNotIn('statusPengerjaanME', ['SelesaiOlehME', 'Dibatalkan']);

        // Tambahkan filter jika ada (contoh)
        if ($request->filled('status_pengerjaan_filter')) {
            $query->where('statusPengerjaanME', $request->status_pengerjaan_filter);
        }

        $daftarJadwal = $query->with([
                                'laporanKerusakan.mesin.lokasiMesin', // Untuk info mesin & lokasi
                                'maintenanceEngineer' // ME yang membuat/ditugaskan
                            ])
                            ->orderBy('tanggalJadwalMulai', 'asc') // Urutkan berdasarkan tanggal mulai
                            ->paginate(10)
                            ->appends($request->query());

        $statusPengerjaanUntukFilter = [
            'Dijadwalkan', 
            'SedangDikerjakan', 
            'SelesaiOlehME', 
            'Ditunda', 
            'Dibatalkan'
        ];

        return view('maintenance-engineer.jadwal.index', [
            'title' => 'Daftar Jadwal Perbaikan',
            'daftarJadwal' => $daftarJadwal,
            'statusPengerjaanUntukFilter' => $statusPengerjaanUntukFilter,
            'selectedStatusFilter' => $request->status_pengerjaan_filter
        ]);
    }
    /**
     * Menampilkan form untuk ME mengedit status pengerjaan JadwalPerbaikan.
     */
    public function editStatusPengerjaan(JadwalPerbaikan $jadwalPerbaikan)
    {
        // Eager load relasi yang mungkin dibutuhkan di view
        $jadwalPerbaikan->load(['laporanKerusakan.mesin']);

        // Daftar status pengerjaan yang bisa dipilih oleh ME
        $statusPengerjaanOptions = [
            'Dijadwalkan', 
            'SedangDikerjakan', 
            'Ditunda', 
            'SelesaiOlehME', // Ini yang akan memicu alur ke Teknisi untuk verifikasi pasca-perbaikan
            'Dibatalkan'
        ];

        return view('maintenance-engineer.jadwal.edit-status', [
            'title' => 'Update Status Pengerjaan Jadwal ID: ' . $jadwalPerbaikan->jadwalID,
            'jadwalPerbaikan' => $jadwalPerbaikan,
            'statusPengerjaanOptions' => $statusPengerjaanOptions
        ]);
    }

    /**
     * Mengupdate status pengerjaan JadwalPerbaikan dan status terkait lainnya.
     */
    public function updateStatusPengerjaan(Request $request, JadwalPerbaikan $jadwalPerbaikan)
    {
        $allowedStatusPengerjaan = [
            'Dijadwalkan', 
            'SedangDikerjakan', 
            'Ditunda', 
            'SelesaiOlehME',
            'Dibatalkan'
        ];

        $validatedData = $request->validate([
            'statusPengerjaanME' => ['required', 'string', Rule::in($allowedStatusPengerjaan)],
            'catatanHasilPerbaikanME' => ['nullable', 'string', 'max:2000'], // Jika ME selesai dan ada catatan hasil
            'tanggalAktualSelesaiOlehME' => ['nullable', 'date', Rule::requiredIf($request->statusPengerjaanME == 'SelesaiOlehME')],
        ]);

        DB::beginTransaction();
        try {
            $jadwalPerbaikan->statusPengerjaanME = $validatedData['statusPengerjaanME'];
            
            if ($request->filled('catatanHasilPerbaikanME')) {
                $jadwalPerbaikan->catatanHasilPerbaikanME = $validatedData['catatanHasilPerbaikanME'];
            }

            if ($validatedData['statusPengerjaanME'] == 'SelesaiOlehME') {
                $jadwalPerbaikan->tanggalAktualSelesaiOlehME = $validatedData['tanggalAktualSelesaiOlehME'] ?? now();
                
                // Update status LaporanKerusakan terkait
                if ($jadwalPerbaikan->laporanKerusakan) {
                    $jadwalPerbaikan->laporanKerusakan->statusLaporan = 'Selesai Diperbaiki - Tunggu Verifikasi Teknisi';
                    $jadwalPerbaikan->laporanKerusakan->save();

                    // Update status mesin
                    if ($jadwalPerbaikan->laporanKerusakan->mesin) {
                        $jadwalPerbaikan->laporanKerusakan->mesin->statusAktual = 'Menunggu Verifikasi Akhir Teknisi';
                        $jadwalPerbaikan->laporanKerusakan->mesin->save();
                    }

                    // Jika LaporanKerusakan berasal dari PemeriksaanHarian, update statusnya agar muncul di tugas Teknisi
                    if ($jadwalPerbaikan->laporanKerusakan->pemeriksaanHarian) {
                        $pemeriksaanAsal = $jadwalPerbaikan->laporanKerusakan->pemeriksaanHarian;
                        $pemeriksaanAsal->statusVerifikasi = 'BelumDiverifikasi (Pasca Perbaikan ME)';
                        // Kosongkan data verifikasi teknisi sebelumnya agar bisa diverif ulang
                        $pemeriksaanAsal->teknisiID = null;
                        $pemeriksaanAsal->tanggalVerifikasi = null;
                        $pemeriksaanAsal->catatan_teknisi = null;
                        $pemeriksaanAsal->save();
                        Log::info("PemeriksaanHarian ID {$pemeriksaanAsal->pemeriksaanID} status diubah untuk verifikasi ulang oleh Teknisi.");
                    }
                }
            } elseif (in_array($validatedData['statusPengerjaanME'], ['Ditunda', 'Dibatalkan'])) {
                // Jika ditunda atau dibatalkan, status LaporanKerusakan mungkin perlu disesuaikan kembali
                if ($jadwalPerbaikan->laporanKerusakan && $jadwalPerbaikan->laporanKerusakan->statusLaporan == 'Perbaikan Dijadwalkan') {
                     $laporanKerusakan = $jadwalPerbaikan->laporanKerusakan;
                     $laporanKerusakan->statusLaporan = 'Menunggu PenjadwalanME'; // Atau status lain yang sesuai
                     // $laporanKerusakan->maintenanceEngineerID = null; // Pertimbangkan apakah ME assignment direset
                     $laporanKerusakan->save();

                     // Status mesin juga mungkin perlu diupdate
                     if ($laporanKerusakan->mesin && $laporanKerusakan->mesin->statusAktual == 'Perbaikan Dijadwalkan') {
                         $laporanKerusakan->mesin->statusAktual = 'Tidak Normal (Butuh ME)'; // Kembali ke status sebelum dijadwalkan
                         $laporanKerusakan->mesin->save();
                     }
                }
            }
            // Tambahkan logika lain jika status pengerjaan adalah 'SedangDikerjakan'
             elseif ($validatedData['statusPengerjaanME'] == 'SedangDikerjakan') {
                if ($jadwalPerbaikan->laporanKerusakan && $jadwalPerbaikan->laporanKerusakan->mesin) {
                    $jadwalPerbaikan->laporanKerusakan->mesin->statusAktual = 'Sedang Diperbaiki';
                    $jadwalPerbaikan->laporanKerusakan->mesin->save();
                }
            }


            $jadwalPerbaikan->save();
            DB::commit();

            return redirect()->route('me.jadwalPerbaikan.index')
                             ->with('success', 'Status pengerjaan untuk Jadwal ID: ' . $jadwalPerbaikan->jadwalID . ' berhasil diupdate.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saat update status pengerjaan jadwal: ' . $e->getMessage() . ' Stack: ' . $e->getTraceAsString());
            return redirect()->back()
                             ->with('error', 'Terjadi kesalahan saat mengupdate status pengerjaan jadwal. Detail: ' . $e->getMessage())
                             ->withInput();
        }
    }

    /**
     * Export laporan kerusakan - DIPROSES
     */
    public function exportDiproses(Request $request)
    {
        $type = $request->query('type', 'excel');
        $timestamp = now()->format('Y-m-d_H-i-s');

        // Filter
        $query = LaporanKerusakan::query()->with(['mesin.lokasiMesin', 'pelapor', 'maintenanceEngineer'])
            ->whereIn('statusLaporan', [
                'Sedang Ditinjau ME', 
                'Menunggu Spare Part', 
                'Perbaikan Dijadwalkan', 
                'Selesai Diperbaiki - Tunggu Verifikasi Teknisi',
                'Gagal Verifikasi Pasca Perbaikan - Tinjau Ulang ME'
            ]);

        if ($request->filled('mesin_id')) {
            $query->where('mesinID', $request->mesin_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggalLaporan', [$request->start_date, $request->end_date]);
        }

        $data = $query->get();

        if ($type === 'pdf') {
            $pdf = Pdf::loadView('maintenance-engineer.laporan_pdf', [
                'data' => $data,
                'start' => $request->start_date,
                'end' => $request->end_date
            ])->setPaper('a4', 'landscape');

            return $pdf->download("laporan_diproses_{$timestamp}.pdf");
        }

        return Excel::download(
            new LaporanKerusakanExport($request, 'diproses'),
            "laporan_diproses_{$timestamp}.xlsx"
        );
    }

    /**
     * Export laporan kerusakan - RIWAYAT
     */
    public function exportRiwayat(Request $request)
    {
        $type = $request->query('type', 'excel');
        $timestamp = now()->format('Y-m-d_H-i-s');

        $query = LaporanKerusakan::query()->with(['mesin.lokasiMesin', 'pelapor', 'maintenanceEngineer'])
            ->whereIn('statusLaporan', ['Selesai (Ditutup)', 'Ditolak/Tidak Valid']);

        if ($request->filled('mesin_id')) {
            $query->where('mesinID', $request->mesin_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggalLaporan', [$request->start_date, $request->end_date]);
        }

        $data = $query->get();

        if ($type === 'pdf') {
            $pdf = Pdf::loadView('maintenance-engineer.laporan_pdf', [
                'data' => $data,
                'start' => $request->start_date,
                'end' => $request->end_date
            ])->setPaper('a4', 'landscape');

            return $pdf->download("laporan_riwayat_{$timestamp}.pdf");
        }

        return Excel::download(
            new MaintenanceLaporanKerusakanExport($request, 'riwayat'),
            "laporan_riwayat_{$timestamp}.xlsx"
);
    }

}
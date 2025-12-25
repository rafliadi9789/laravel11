<?php

namespace App\Http\Controllers;

     // Untuk mengambuse Illuminate\Http\Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PemeriksaanHarian;
use App\Models\Mesin;
use App\Models\LokasiMesin;
use App\Models\LaporanKerusakan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use App\Models\User; 
use Illuminate\Support\Facades\Notification; 
use App\Notifications\LaporanKerusakanBaru;
use App\Notifications\PemeriksaanTelahDiverifikasi;

class TeknisiController extends Controller
{
    /**
     * Menyimpan hasil verifikasi dari Teknisi.
     */
    // Di dalam kelas TeknisiController

    public function updateVerifikasi(Request $request, PemeriksaanHarian $pemeriksaanHarian)
    {
        $teknisi = Auth::user();
        $teknisiLokasiID = $teknisi->lokasi_id;

        // 1. Otorisasi (pastikan status 'BelumDiverifikasi (Pasca Perbaikan ME)' diizinkan)
        $allowedInitialStatus = ['BelumDiverifikasi', 'Rusak-DilaporkanME', 'BelumDiverifikasi (Pasca Perbaikan ME)'];
        if (is_null($teknisiLokasiID) || ($pemeriksaanHarian->mesin && $pemeriksaanHarian->mesin->lokasiID !== $teknisiLokasiID) ) { // Tambahkan pengecekan $pemeriksaanHarian->mesin
            return redirect()->route('teknisi.tugas.verifikasi')
                            ->with('error', 'Anda tidak memiliki hak akses untuk memverifikasi inspeksi di lokasi ini atau data mesin tidak ditemukan.');
        }
        if (!in_array($pemeriksaanHarian->statusVerifikasi, $allowedInitialStatus)) {
            return redirect()->route('teknisi.tugas.verifikasi')
                            ->with('info', 'Inspeksi ini tidak lagi memerlukan verifikasi atau sudah diproses.');
        }

        // 2. Validasi Input dari Teknisi
        // Daftar status yang diizinkan berdasarkan jenis verifikasi
        $statusAwalPemeriksaan = $pemeriksaanHarian->getOriginal('statusVerifikasi'); // Dapatkan status sebelum diubah
        $allowedStatusVerifikasi = [];

        if ($statusAwalPemeriksaan == 'BelumDiverifikasi (Pasca Perbaikan ME)') {
            $allowedStatusVerifikasi = [
                'Verifikasi Pasca-Perbaikan OK - Mesin Normal',
                'Verifikasi Pasca-Perbaikan Gagal - Masih Bermasalah'
            ];
        } else { // Untuk verifikasi awal
            $allowedStatusVerifikasi = [
                'Ditemukan Normal', 
                'Diperbaiki Teknisi - Normal', 
                'Eskalasi Tidak Normal ke ME', 
                'Eskalasi Rusak ke ME'
            ];
        }

        $validatedData = $request->validate([
            'status_verifikasi_teknisi' => ['required', 'string', Rule::in($allowedStatusVerifikasi)],
            'catatan_teknisi' => ['required', 'string', 'max:1000'],
        ]);

        DB::beginTransaction();
        try {
            // 3. Update record PemeriksaanHarian
            $pemeriksaanHarian->teknisiID = $teknisi->id;
            $pemeriksaanHarian->tanggalVerifikasi = now();
            $pemeriksaanHarian->statusVerifikasi = $validatedData['status_verifikasi_teknisi']; 
            $pemeriksaanHarian->catatan_teknisi = $validatedData['catatan_teknisi'];
            // $pemeriksaanHarian->save(); // Simpan nanti setelah semua proses

            // 4. Update status aktual mesin DAN LaporanKerusakan jika perlu
            $mesin = $pemeriksaanHarian->mesin; // Asumsi relasi mesin selalu ada dan di-load jika perlu
            $statusVerifikasiPilihan = $validatedData['status_verifikasi_teknisi'];
            $buatLaporanBaru = false; 
            $deskripsiUntukLaporan = 'Temuan/Verifikasi Teknisi: ' . $validatedData['catatan_teknisi'];

            if ($mesin) {
                switch ($statusVerifikasiPilihan) {
                    case 'Ditemukan Normal':
                    case 'Diperbaiki Teknisi - Normal':
                        $mesin->statusAktual = 'Normal';
                        break;
                    case 'Eskalasi Tidak Normal ke ME':
                        $mesin->statusAktual = 'Tidak Normal (Butuh ME)';
                        if ($statusAwalPemeriksaan !== 'BelumDiverifikasi (Pasca Perbaikan ME)') {
                            $buatLaporanBaru = true;
                            $deskripsiUntukLaporan = 'Mesin diverifikasi Tidak Normal oleh Teknisi dan butuh eskalasi. ' . $deskripsiUntukLaporan;
                        }
                        break;
                    case 'Eskalasi Rusak ke ME':
                        $mesin->statusAktual = 'Rusak (Butuh ME)';
                        if ($statusAwalPemeriksaan !== 'BelumDiverifikasi (Pasca Perbaikan ME)') {
                            $buatLaporanBaru = true;
                            $deskripsiUntukLaporan = 'Mesin diverifikasi RUSAK oleh Teknisi dan butuh eskalasi. ' . $deskripsiUntukLaporan;
                        }
                        break;
                    case 'Verifikasi Pasca-Perbaikan OK - Mesin Normal':
                        $mesin->statusAktual = 'Normal';
                        if ($pemeriksaanHarian->laporanKerusakan) {
                            $laporan = $pemeriksaanHarian->laporanKerusakan;
                            $laporan->statusLaporan = 'Selesai (Ditutup)';
                            // Tambahkan catatan teknisi ke deskripsi kerusakan yang sudah ada di LaporanKerusakan
                            $laporan->deskripsiKerusakan .= "\n\n---\nVerifikasi Akhir Teknisi (ID: {$teknisi->id}) pada " . now()->toDateTimeString() . ": OK - " . $validatedData['catatan_teknisi'];
                            $laporan->save();
                        }
                        break;
                    case 'Verifikasi Pasca-Perbaikan Gagal - Masih Bermasalah':
                        $mesin->statusAktual = 'Tidak Normal (Butuh ME)'; // Atau status yang lebih spesifik
                        if ($pemeriksaanHarian->laporanKerusakan) {
                            $pemeriksaanHarian->laporanKerusakan->statusLaporan = 'Gagal Verifikasi Pasca Perbaikan - Tinjau Ulang ME';
                            $pemeriksaanHarian->laporanKerusakan->deskripsiKerusakan .= "\n\n---\nVerifikasi Pasca-Perbaikan Gagal oleh Teknisi ID {$teknisi->id} pada " . now()->toDateTimeString() . ":\n" . $validatedData['catatan_teknisi'];
                            $pemeriksaanHarian->laporanKerusakan->save();
                        }
                        break;
                }
            }
            // Simpan perubahan pada PemeriksaanHarian
            $pemeriksaanHarian->save();
        if ($mesin && $mesin->isDirty()) {
            $mesin->save();
        }

        // ========================================================================
        // == PERBAIKAN LOGIKA: Membuat Laporan DAN Mengirim Notifikasi ==
        // ========================================================================
        $buatLaporanBaru = in_array($validatedData['status_verifikasi_teknisi'], ['Eskalasi Tidak Normal ke ME', 'Eskalasi Rusak ke ME']);

        if ($buatLaporanBaru) {
            $laporanAktif = LaporanKerusakan::where('mesinID', $pemeriksaanHarian->mesinID)
                                ->whereNotIn('statusLaporan', ['Selesai (Ditutup)', 'Ditolak/Tidak Valid'])
                                ->first();

            if (!$laporanAktif) {
                // 1. Buat laporan baru dan SIMPAN ke dalam variabel $laporanBaru
                $laporanBaru = LaporanKerusakan::create([
                    'pemeriksaanID' => $pemeriksaanHarian->pemeriksaanID,
                    'mesinID' => $pemeriksaanHarian->mesinID,
                    'teknisiPelaporID' => $teknisi->id,
                    'tanggalLaporan' => now(),
                    'deskripsiKerusakan' => 'Eskalasi dari Teknisi: ' . $validatedData['catatan_teknisi'],
                    'statusLaporan' => 'Baru',
                ]);

                // 2. Ambil semua user ME
                $maintenanceEngineers = User::where('role', 'MaintenanceEngineer')->get();

                // 3. Kirim notifikasi menggunakan variabel $laporanBaru yang sudah pasti ada
                if ($maintenanceEngineers->isNotEmpty()) {
                    Notification::send($maintenanceEngineers, new LaporanKerusakanBaru($laporanBaru));
                    Log::info("Notifikasi Laporan Kerusakan Baru ID:{$laporanBaru->laporanID} telah dikirim ke ME.");
                }
            } else {
                Log::info("Laporan kerusakan aktif sudah ada untuk mesin ID: {$pemeriksaanHarian->mesinID}. Tidak membuat laporan baru.");
            }
        }

        DB::commit();
        // 1. Ambil operator yang membuat laporan inspeksi ini
        $operator = $pemeriksaanHarian->operator;

        // 2. Kirim notifikasi jika operatornya ada
        if ($operator) {
            $operator->notify(new PemeriksaanTelahDiverifikasi($pemeriksaanHarian));
        }
        return redirect()->route('teknisi.tugas.verifikasi')->with('success', 'Verifikasi berhasil disimpan.');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error saat menyimpan verifikasi teknisi: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan verifikasi.');
    }
}
    
    public function daftarTugasVerifikasi()
    {
        $teknisi = Auth::user(); 
        $teknisiLokasiID = $teknisi->lokasi_id; 

        $namaLokasiTeknisi = 'Tidak Ditugaskan ke Lokasi Spesifik'; 
        if ($teknisiLokasiID && $teknisi->lokasiMesin) { 
            $namaLokasiTeknisi = $teknisi->lokasiMesin->namaLokasi;
        } elseif ($teknisiLokasiID) { 
            $lokasi = LokasiMesin::find($teknisiLokasiID);
            if ($lokasi) {
                $namaLokasiTeknisi = $lokasi->namaLokasi;
            }
        }

        if (is_null($teknisiLokasiID)) {
            $daftarPemeriksaan = collect(); 
        } else {
            // Ambil pemeriksaan yang statusnya relevan untuk Teknisi
            $daftarPemeriksaan = PemeriksaanHarian::whereIn('statusVerifikasi', [
                'BelumDiverifikasi', 
                'Rusak-DilaporkanME',
                'BelumDiverifikasi (Pasca Perbaikan ME)' // <-- STATUS BARU DITAMBAHKAN DI SINI
            ])
                ->whereHas('mesin', function ($query) use ($teknisiLokasiID) {
                    $query->where('lokasiID', $teknisiLokasiID);
                })
                ->with(['mesin.lokasiMesin', 'operator']) 
                ->orderBy('tanggalInput', 'asc') 
                ->paginate(10); 
        }

        return view('teknisi.daftar-tugas', [
            'title' => 'Tugas Verifikasi Inspeksi - Lokasi: ' . $namaLokasiTeknisi,
            'daftarPemeriksaan' => $daftarPemeriksaan,
            'namaLokasiTeknisi' => $namaLokasiTeknisi 
        ]);
    }  
    public function showMyVerificationHistory()
    {
        $teknisiID = Auth::id();

        $riwayatVerifikasi = PemeriksaanHarian::where('teknisiID', $teknisiID) 
                                            ->with([
                                                'mesin.lokasiMesin', 
                                                'operator', 
                                                'laporanKerusakan.jadwalPerbaikans' 
                                            ])
                                            ->orderBy('tanggalVerifikasi', 'desc') 
                                            ->paginate(10);

        return view('teknisi.riwayat-verifikasi', [ 
            'title' => 'Riwayat Verifikasi Saya',
            'daftarRiwayat' => $riwayatVerifikasi
        ]);
    }
    /**
     * Menampilkan form verifikasi untuk PemeriksaanHarian tertentu.
     */
    public function showVerifikasiForm(PemeriksaanHarian $pemeriksaanHarian)
        {
            $teknisi = Auth::user();
            $teknisiLokasiID = $teknisi->lokasi_id;

            // Otorisasi (sudah ada)
            if (is_null($teknisiLokasiID) || ($pemeriksaanHarian->mesin && $pemeriksaanHarian->mesin->lokasiID !== $teknisiLokasiID) ) {
                return redirect()->route('teknisi.tugas.verifikasi')
                                ->with('error', 'Anda tidak memiliki hak akses untuk memverifikasi inspeksi di lokasi ini atau data mesin tidak ditemukan.');
            }
            
            $allowedInitialStatus = ['BelumDiverifikasi', 'Rusak-DilaporkanME', 'BelumDiverifikasi (Pasca Perbaikan ME)'];
            if (!in_array($pemeriksaanHarian->statusVerifikasi, $allowedInitialStatus)) {
                return redirect()->route('teknisi.tugas.verifikasi')
                                ->with('info', 'Inspeksi ini tidak lagi memerlukan verifikasi atau sudah diproses.');
            }

            // Eager load relasi dasar
            $pemeriksaanHarian->load([
                'mesin.lokasiMesin', 
                'operator',          
                'detailPemeriksaanHarians.itemChecklistTemplate',
                'laporanKerusakan' // Load laporan kerusakan terkait (jika ada)
            ]);

            $statusVerifikasiOptions = [];
            $jadwalTerkait = null; // Variabel untuk menyimpan data jadwal

            if ($pemeriksaanHarian->statusVerifikasi == 'BelumDiverifikasi (Pasca Perbaikan ME)') {
                $statusVerifikasiOptions = [
                    'Verifikasi Pasca-Perbaikan OK - Mesin Normal',
                    'Verifikasi Pasca-Perbaikan Gagal - Masih Bermasalah'
                ];
                // Jika ini verifikasi pasca-perbaikan, coba ambil detail JadwalPerbaikan terakhir dari LaporanKerusakan
                if ($pemeriksaanHarian->laporanKerusakan && $pemeriksaanHarian->laporanKerusakan->jadwalPerbaikans()->exists()) {
                    $jadwalTerkait = $pemeriksaanHarian->laporanKerusakan->jadwalPerbaikans()
                                        ->orderBy('tanggalJadwalMulai', 'desc') // Atau created_at
                                        ->first();
                }
            } else { // Untuk verifikasi awal
                $statusVerifikasiOptions = [
                    'Ditemukan Normal', 
                    'Diperbaiki Teknisi - Normal', 
                    'Eskalasi Tidak Normal ke ME', 
                    'Eskalasi Rusak ke ME'
                ];
            }

            return view('teknisi.form-verifikasi', [
                'title' => 'Form Verifikasi Inspeksi: ' . $pemeriksaanHarian->mesin->namaMesin,
                'pemeriksaan' => $pemeriksaanHarian,
                'statusVerifikasiOptions' => $statusVerifikasiOptions,
                'jadwalTerkait' => $jadwalTerkait // Kirim data jadwal ke view
            ]);
        }

        /**
     * Menampilkan halaman pemantauan semua mesin di lokasi tugas Teknisi.
     */
    public function showMonitoring()
    {
        $user = Auth::user();

        // Ambil semua mesin di lokasi teknisi.
        // Untuk setiap mesin, kita juga ambil HANYA 1 data pemeriksaan paling baru.
        $daftarMesin = \App\Models\Mesin::where('lokasiID', $user->lokasi_id)
            ->with([
                'pemeriksaanHarians' => function ($query) {
                    $query->latest('tanggalInput')->limit(1)->with('operator:id,name');
                }
            ])
            ->orderBy('namaMesin', 'asc')
            ->get();
        
        // Kita transformasi datanya agar lebih mudah digunakan oleh AlpineJS di frontend
        $transformedMesin = $daftarMesin->map(function ($mesin) {
            // Ambil pemeriksaan terakhir dari koleksi yang sudah di-load
            $pemeriksaanTerakhir = $mesin->pemeriksaanHarians->first();
            
            return [
                'mesinID' => $mesin->mesinID,
                'namaMesin' => $mesin->namaMesin,
                'kodeMesin' => $mesin->kodeMesin,
                'statusAktual' => $mesin->statusAktual,
                // Kirim seluruh objek pemeriksaan terakhir, akan bernilai null jika belum pernah ada
                'pemeriksaan_terakhir' => $pemeriksaanTerakhir
            ];
        });

        return view('teknisi.monitoring', [
            'title' => 'Pemantauan Status Peralatan',
            'daftarMesin' => $transformedMesin
        ]);
    }
}

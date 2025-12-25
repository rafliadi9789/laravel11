<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mesin;
use App\Models\LokasiMesin;
use App\Models\TemplateChecklist;
use App\Models\PemeriksaanHarian;
use App\Models\DetailPemeriksaanHarian; // Pastikan namespace ini benar ke App\Models
use App\Models\User;
use App\Models\ItemChecklistTemplate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use App\Notifications\PemeriksaanMemerlukanVerifikasi;


class OperatorChecklistController extends Controller
{
    /**
     * Menampilkan halaman untuk operator memilih LOKASI mesin.
     */
    public function showLocationSelection()
    {
        $daftarLokasi = LokasiMesin::orderBy('namaLokasi', 'asc')->get();
        return view('operator.inspeksi.pilih-lokasi', [
            'title' => 'Pilih Lokasi Inspeksi',
            'daftarLokasi' => $daftarLokasi
        ]);
    }

    /**
     * Menampilkan halaman untuk operator memilih MESIN berdasarkan LOKASI.
     */
    public function showMachineSelectionForLocation(LokasiMesin $lokasiMesin)
    {
        $daftarMesin = $lokasiMesin->mesins()->orderBy('namaMesin', 'asc')->get();
        return view('operator.inspeksi.pilih-mesin', [
            'title' => 'Pilih Mesin di ' . $lokasiMesin->namaLokasi,
            'lokasiSekarang' => $lokasiMesin,
            'daftarMesin' => $daftarMesin
        ]);
    }

     /**
     * Menampilkan form checklist untuk mesin yang dipilih.
     */
    public function createChecklist(Mesin $mesin)
{
    // 1. Logika mencari template yang sesuai (tetap sama)
    $templateChecklist = \App\Models\TemplateChecklist::where('jenisMesinID', $mesin->jenisMesinID)->first();
    if (!$templateChecklist) {
        $templateChecklist = \App\Models\TemplateChecklist::whereNull('jenisMesinID')->first();
    }
    if (!$templateChecklist) {
        return redirect()->back()->with('error', 'Template checklist tidak ditemukan untuk jenis mesin ini.');
    }

    // 2. Ambil semua item checklist
    $itemChecklists = $templateChecklist->itemChecklistTemplates()
                                      ->orderBy('kategori_utama')
                                      ->orderBy('sub_kategori')
                                      ->orderBy('urutanTampil', 'asc')
                                      ->get();
    
    $groupedItems = $itemChecklists->groupBy(['kategori_utama', 'sub_kategori']);

    // 4. Kirim data yang sudah dikelompokkan ke view
    return view('operator.inspeksi.form-checklist', [
        'title' => 'Input Checklist: ' . $mesin->namaMesin,
        'mesin' => $mesin,
        'template' => $templateChecklist,
        'itemChecklists' => $itemChecklists,
        'groupedItems' => $groupedItems // <-- Mengirim data yang sudah dikelompokkan
    ]);
}
     /**
     * Menyimpan data checklist yang diinput oleh operator.
     */
     public function storeChecklist(Request $request)
    {
        // Tentukan Operator ID
        $operatorID = Auth::id(); // Mengambil ID dari pengguna yang sedang login 

        // Cek apakah tombol "Laporkan Rusak" yang ditekan
        if ($request->filled('statusPemeriksaanKeseluruhan') && $request->statusPemeriksaanKeseluruhan === 'Rusak') {
            // --- Skenario Mesin Dilaporkan Rusak ---
            $validatedDataRusak = $request->validate([
                'mesinID' => 'required|exists:mesins,mesinID',
                'templateID' => 'required|exists:template_checklists,templateID', // templateID tetap dibutuhkan untuk tahu item apa saja yg ada
                'statusPemeriksaanKeseluruhan' => 'required|string|in:Rusak',
            ]);

            DB::beginTransaction();
            try {
                $pemeriksaanHarian = new PemeriksaanHarian();
                $pemeriksaanHarian->mesinID = $request->input('mesinID');
                $pemeriksaanHarian->operatorID = $operatorID;
                $pemeriksaanHarian->tanggalInput = now();
                $pemeriksaanHarian->statusVerifikasi = 'Rusak-DilaporkanME'; // Status khusus
                $pemeriksaanHarian->save();

                // Ambil semua item dari template ini untuk diisi default NG
                $items = ItemChecklistTemplate::where('templateID', $validatedDataRusak['templateID'])->get();
                foreach ($items as $item) {
                    DetailPemeriksaanHarian::create([
                        'pemeriksaanID' => $pemeriksaanHarian->pemeriksaanID,
                        'itemChecklistID' => $item->itemChecklistID,
                        'kondisiDilaporkan' => 'NG', // Default NG karena mesin rusak total
                        'catatan' => 'Mesin dilaporkan rusak total oleh operator.',
                    ]);
                }

                $mesin = Mesin::find($validatedDataRusak['mesinID']);
                if ($mesin) {
                    $mesin->statusAktual = 'Dilaporkan Rusak';
                    $mesin->save();
                }

                // TODO: Logika membuat LaporanKerusakan otomatis bisa ditambahkan di sini

                DB::commit();
                return redirect()->route('operator.inspeksi.pilihLokasi')
                                 ->with('success', 'Mesin berhasil dilaporkan rusak. Data inspeksi (default NG) telah disimpan.');

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error saat melaporkan mesin rusak: ' . $e->getMessage() . ' Stack: ' . $e->getTraceAsString());
                return redirect()->back()
                                 ->with('error', 'Terjadi kesalahan saat melaporkan mesin rusak. Detail: ' . $e->getMessage())
                                 ->withInput();
            }

        } else {
            // --- Skenario Submit Checklist Normal ---
            $validatedDataNormal = $request->validate([
                'mesinID' => 'required|exists:mesins,mesinID',
                'templateID' => 'required|exists:template_checklists,templateID',
                'kondisi' => 'required|array',
                'kondisi.*' => 'required|string|in:OK,NG',
                'catatan' => 'nullable|array',
                'catatan.*' => 'nullable|string|max:255',
            ]);

            DB::beginTransaction();
            try {
                $pemeriksaanHarian = new PemeriksaanHarian();
                $pemeriksaanHarian->mesinID = $validatedDataNormal['mesinID'];
                $pemeriksaanHarian->operatorID = $operatorID;
                $pemeriksaanHarian->tanggalInput = now();
                $pemeriksaanHarian->statusVerifikasi = 'BelumDiverifikasi'; // Status normal awal
                $pemeriksaanHarian->save();

                foreach ($validatedDataNormal['kondisi'] as $itemChecklistID => $kondisi) {
                    DetailPemeriksaanHarian::create([ // Menggunakan create agar lebih ringkas
                        'pemeriksaanID' => $pemeriksaanHarian->pemeriksaanID,
                        'itemChecklistID' => $itemChecklistID,
                        'kondisiDilaporkan' => $kondisi,
                        'catatan' => $validatedDataNormal['catatan'][$itemChecklistID] ?? null,
                    ]);
                }
                
                // Tentukan status aktual mesin berdasarkan inputan NG (jika ada)
                $adaNG = in_array('NG', array_values($validatedDataNormal['kondisi']));
                if ($adaNG) {
                    $mesin = Mesin::find($validatedDataNormal['mesinID']);
                    if($mesin && $mesin->statusAktual == 'Normal') { // Hanya ubah jika sebelumnya Normal
                        $mesin->statusAktual = 'Tidak Normal'; // Atau status lain yang mengindikasikan perlu perhatian
                        $mesin->save();
                    }
                     $teknisiDiLokasi = User::where('role', 'Teknisi')
                                          ->where('lokasi_id', $mesin->lokasiID)
                                          ->get();
                    
                    // 2. Kirim notifikasi jika ada teknisi yang ditemukan
                    if ($teknisiDiLokasi->isNotEmpty()) {
                        Notification::send($teknisiDiLokasi, new PemeriksaanMemerlukanVerifikasi($pemeriksaanHarian));
                        Log::info("Notifikasi verifikasi untuk Pemeriksaan ID:{$pemeriksaanHarian->pemeriksaanID} telah dikirim.");
                    }
                }


                DB::commit();
                return redirect()->route('operator.inspeksi.pilihLokasi')
                                 ->with('success', 'Data inspeksi berhasil disimpan!');

            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error saat menyimpan inspeksi normal: ' . $e->getMessage() . ' Stack: ' . $e->getTraceAsString());
                return redirect()->back()
                                 ->with('error', 'Terjadi kesalahan saat menyimpan data inspeksi. Detail: ' . $e->getMessage())
                                 ->withInput();
            }
        }
    }
    /**
     * Menampilkan riwayat inspeksi milik operator.
     */      /**
     * Menampilkan riwayat inspeksi milik operator yang sedang login.
     */
    public function showMyHistory()
    {
    $operatorID = Auth::id();
    $riwayatInspeksi = PemeriksaanHarian::where('operatorID', $operatorID)
                                        ->with([
                                            'mesin', 
                                            'operator', 
                                            'laporanKerusakan.jadwalPerbaikans' 
                                        ])
                                        ->orderBy('tanggalInput', 'desc')
                                        ->paginate(10);

        return view('operator.inspeksi.riwayat-saya', [
            'title' => 'Riwayat Inspeksi Saya',
            'daftarRiwayat' => $riwayatInspeksi
        ]);
    }
    
    /**
     * Menampilkan detail dari satu record PemeriksaanHarian.
     * Menggunakan Route Model Binding untuk $pemeriksaanHarian.
     */
    // Di app/Http/Controllers/OperatorChecklistController.php
    // Di app/Http/Controllers/OperatorChecklistController.php
// Di app/Http/Controllers/OperatorChecklistController.php
public function showInspectionDetail(PemeriksaanHarian $pemeriksaanHarian)
{
    $user = Auth::user();
    $canView = false;

    Log::info("User yang login: ID {$user->id}, Role {$user->role}, Lokasi ID User: {$user->lokasi_id}");
    Log::info("Pemeriksaan Harian ID: {$pemeriksaanHarian->pemeriksaanID}, Operator ID PH: {$pemeriksaanHarian->operatorID}, Teknisi ID PH: {$pemeriksaanHarian->teknisiID}");
    if ($pemeriksaanHarian->mesin) {
        Log::info("Mesin terkait: ID {$pemeriksaanHarian->mesin->mesinID}, Lokasi ID Mesin: {$pemeriksaanHarian->mesin->lokasiID}");
    } else {
        Log::info("Tidak ada mesin terkait dengan PemeriksaanHarian ID: {$pemeriksaanHarian->pemeriksaanID}");
    }


    if ($user->role == 'Operator' && $pemeriksaanHarian->operatorID === $user->id) {
        $canView = true;
        Log::info("Akses diberikan ke Operator.");
    } elseif ($user->role == 'Teknisi') {
        Log::info("Memeriksa akses untuk Teknisi...");
        $mesinPemeriksaan = $pemeriksaanHarian->mesin; // Ambil objek mesin

        $kondisiLokasiCocok = false;
        if ($mesinPemeriksaan && !is_null($user->lokasi_id) && $mesinPemeriksaan->lokasiID === $user->lokasi_id) {
            $kondisiLokasiCocok = true;
            Log::info("Kondisi lokasi cocok: Mesin lokasiID {$mesinPemeriksaan->lokasiID} === User lokasi_id {$user->lokasi_id}");
        } else {
            if (!$mesinPemeriksaan) Log::info("Mesin tidak ditemukan untuk pemeriksaan ini.");
            if (is_null($user->lokasi_id)) Log::info("User Teknisi tidak punya lokasi_id.");
            if ($mesinPemeriksaan && $mesinPemeriksaan->lokasiID !== $user->lokasi_id) Log::info("Kondisi lokasi TIDAK cocok: Mesin lokasiID {$mesinPemeriksaan->lokasiID} !== User lokasi_id {$user->lokasi_id}");
        }

        $kondisiTeknisiCocok = false;
        if (!is_null($pemeriksaanHarian->teknisiID) && $pemeriksaanHarian->teknisiID === $user->id) {
            $kondisiTeknisiCocok = true;
            Log::info("Kondisi teknisi cocok: PH teknisiID {$pemeriksaanHarian->teknisiID} === User id {$user->id}");
        } else {
            if (is_null($pemeriksaanHarian->teknisiID)) Log::info("PemeriksaanHarian teknisiID adalah NULL.");
            if (!is_null($pemeriksaanHarian->teknisiID) && $pemeriksaanHarian->teknisiID !== $user->id) Log::info("Kondisi teknisi TIDAK cocok: PH teknisiID {$pemeriksaanHarian->teknisiID} !== User id {$user->id}");
        }
        
        if ($kondisiLokasiCocok || $kondisiTeknisiCocok) {
            $canView = true;
            Log::info("Akses diberikan ke Teknisi.");
        } else {
            Log::info("Akses DITOLAK untuk Teknisi. Kondisi Lokasi: " . ($kondisiLokasiCocok ? 'Ya':'Tidak') . ", Kondisi Teknisi Cocok: " . ($kondisiTeknisiCocok ? 'Ya':'Tidak') );
        }

    } elseif ($user->role == 'MaintenanceEngineer') { 
        $canView = true; 
        Log::info("Akses diberikan ke Maintenance Engineer.");
    }

    elseif ($user->role == 'Admin') {
        $canView = true; // Admin selalu bisa melihat semuanya
    }

    // Untuk debug, kita dd() di sini sebelum redirect jika $canView false
    if (!$canView) {
        dd("DEBUG: Akses ditolak untuk User ID: {$user->id} dengan Role: {$user->role}. Target PemeriksaanHarian ID: {$pemeriksaanHarian->pemeriksaanID}");
        // ... redirect logic ...
    }

    // Eager load relasi yang dibutuhkan
    $pemeriksaanHarian->load([
        'mesin.lokasiMesin', 
        'operator', 
        'teknisi', // Eager load teknisi juga
        'detailPemeriksaanHarians.itemChecklistTemplate',
        'laporanKerusakan.jadwalPerbaikans' // Kita sudah tambahkan ini sebelumnya
    ]);

    return view('operator.inspeksi.detail-riwayat', [ // View yang digunakan bersama
        'title' => 'Detail Inspeksi: ' . ($pemeriksaanHarian->mesin->namaMesin ?? 'N/A') . ' - ' . \Carbon\Carbon::parse($pemeriksaanHarian->tanggalInput)->isoFormat('D MMM YY'),
        'pemeriksaan' => $pemeriksaanHarian
    ]);
}
}
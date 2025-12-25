<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperatorChecklistController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\MaintenanceEngineerController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\JenisMesinController;
use App\Http\Controllers\Admin\TemplateChecklistController;
use App\Http\Controllers\Admin\ItemChecklistController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [DashboardController::class, 'index'])->middleware(['auth'])->name('home');

// Rute /dashboard bawaan Breeze, bisa tetap mengarah ke 'home' atau langsung ke DashboardController juga
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/riwayat', function () {
    return view('riwayat' , ['title' => 'History Autonomous Maintenance']);
})->name('riwayat');

Route::get('/kontak', function () {
    return view('kontak' , ['title' => 'Kontak Kami!']);
})->name('kontak'); // Pastikan nama ini konsisten dengan yang dipanggil di navbar
// ----------------------------------------------------


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/notifications', [NotificationController::class, 'getNotifications'])->name('notifications.get');
    Route::post('/notifications/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');

    // Rute untuk Operator Checklist
    Route::get('operator/inspeksi/riwayat-saya/{pemeriksaanHarian}', [OperatorChecklistController::class, 'showInspectionDetail'])
        ->name('operator.inspeksi.detailRiwayat'); 

    // Grup Rute Operator (tanpa rute detail di dalamnya)
    Route::prefix('operator')->name('operator.')
         ->middleware(['role:Operator']) // Middleware 'auth' sudah diwarisi dari grup luar
         ->group(function () {
        Route::get('inspeksi/pilih-lokasi', [OperatorChecklistController::class, 'showLocationSelection'])->name('inspeksi.pilihLokasi');
        Route::get('inspeksi/pilih-mesin/{lokasiMesin}', [OperatorChecklistController::class, 'showMachineSelectionForLocation'])->name('inspeksi.pilihMesinForLocation');
        Route::get('inspeksi/buat/{mesin}', [OperatorChecklistController::class, 'createChecklist'])->name('inspeksi.buat');
        Route::post('inspeksi', [OperatorChecklistController::class, 'storeChecklist'])->name('inspeksi.store');
        Route::get('inspeksi/riwayat-saya', [OperatorChecklistController::class, 'showMyHistory'])->name('inspeksi.riwayatSaya');
        // Route detail sudah dipindahkan keluar dari grup ini
    });

    // Grup Rute Teknisi
    Route::prefix('teknisi')->name('teknisi.')
         ->middleware(['role:Teknisi']) // Middleware 'auth' sudah diwarisi
         ->group(function () {
        Route::get('monitoring-mesin', [TeknisiController::class, 'showMonitoring'])->name('monitoring');
        Route::get('tugas-verifikasi', [TeknisiController::class, 'daftarTugasVerifikasi'])->name('tugas.verifikasi');
        Route::get('verifikasi/{pemeriksaanHarian}/edit', [TeknisiController::class, 'showVerifikasiForm'])->name('verifikasi.edit');
        Route::patch('verifikasi/{pemeriksaanHarian}', [TeknisiController::class, 'updateVerifikasi'])->name('verifikasi.update');
        Route::get('riwayat-verifikasi', [TeknisiController::class, 'showMyVerificationHistory'])->name('verifikasi.riwayatSaya');
    });

    // Grup Rute Maintenance Engineer
    Route::prefix('maintenance-engineer')->name('me.')
        ->middleware(['role:MaintenanceEngineer']) // Middleware 'auth' sudah diwarisi
        ->group(function () {
            Route::get('laporan-kerusakan', [MaintenanceEngineerController::class, 'listLaporanKerusakan'])->name('laporanKerusakan.list');
            Route::get('laporan-kerusakan/{laporanKerusakan}', [MaintenanceEngineerController::class, 'showLaporanKerusakanDetail'])->name('laporanKerusakan.show');
            Route::patch('laporan-kerusakan/{laporanKerusakan}/update-status', [MaintenanceEngineerController::class, 'updateStatusLaporan'])->name('laporanKerusakan.updateStatus');
            Route::get('jadwal-perbaikan/create/{laporanKerusakan}', [MaintenanceEngineerController::class, 'createJadwalPerbaikan'])->name('jadwalPerbaikan.create');
            Route::post('jadwal-perbaikan', [MaintenanceEngineerController::class, 'storeJadwalPerbaikan'])->name('jadwalPerbaikan.store');
            Route::get('jadwal-perbaikan', [MaintenanceEngineerController::class, 'listJadwalPerbaikan'])->name('jadwalPerbaikan.index');
            Route::get('jadwal-perbaikan/{jadwalPerbaikan}/edit-status', [MaintenanceEngineerController::class, 'editStatusPengerjaan'])->name('jadwalPerbaikan.editStatus');
            Route::patch('jadwal-perbaikan/{jadwalPerbaikan}/update-status-pengerjaan', [MaintenanceEngineerController::class, 'updateStatusPengerjaan'])->name('jadwalPerbaikan.updateStatusPengerjaan');
            // Laporan Diproses
            Route::get('/laporan/diproses', [MaintenanceEngineerController::class, 'indexDiproses'])->name('laporan.diproses');
            Route::get('/laporan/diproses/export', [\App\Http\Controllers\MaintenanceEngineerController::class, 'exportDiproses'])
                    ->name('laporan.diproses.export');

            // Riwayat Laporan
            Route::get('/laporan/riwayat', [MaintenanceEngineerController::class, 'indexRiwayat'])->name('laporan.riwayat');
            Route::get('/laporan/riwayat/export', [\App\Http\Controllers\MaintenanceEngineerController::class, 'exportRiwayat'])
                    ->name('laporan.riwayat.export');
    });

    Route::prefix('admin')->name('admin.')
         ->middleware('admin') // Pastikan middleware ini sudah benar
         ->group(function () {
            
            // Route untuk CRUD user yang sudah ada
            Route::resource('users', AdminUserController::class);
            Route::get('history', [HistoryController::class, 'index'])->name('history.index');
            Route::resource('jenis-mesin', JenisMesinController::class)->except(['show']);
            Route::resource('template-checklist', TemplateChecklistController::class)->except(['show']);
            Route::resource('template-checklist.items', ItemChecklistController::class)
             ->except(['show'])
             ->shallow();
            Route::get('history/export/excel', [HistoryController::class, 'exportExcel'])->name('history.export.excel');
            Route::get('history/export/pdf', [HistoryController::class, 'exportPDF'])->name('history.export.pdf');
    });

    // Rute untuk logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

    Route::get('/test-chart', function () {
    $chartData = [
        'labels' => ['Jan', 'Feb', 'Mar'],
        'datasets' => [[
            'label' => 'Test Data',
            'data' => [10, 20, 15],
            'borderColor' => 'red'
        ]]
    ];
    return view('test-chart-view', ['chartData' => $chartData, 'title' => 'Test Chart']);
});
});

require __DIR__.'/auth.php';
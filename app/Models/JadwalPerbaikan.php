<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPerbaikan extends Model
{
    use HasFactory;

    protected $primaryKey = 'jadwalID';

    protected $fillable = [
        'laporanKerusakanID',
        'maintenanceEngineerID',
        'tanggalJadwalMulai',
        'tanggalJadwalSelesaiTarget',
        'tanggalAktualSelesaiOlehME',
        'personelLapangan',
        'instruksiPerbaikan',
        'catatanHasilPerbaikanME',
        'statusPengerjaanME',
    ];

    /**
     * Mendapatkan data laporan kerusakan yang terkait dengan jadwal ini.
     */
    public function laporanKerusakan()
    {
        // Foreign key 'laporanKerusakanID' di tabel ini, 
        // merujuk ke 'laporanID' di tabel 'laporan_kerusakans'
        return $this->belongsTo(LaporanKerusakan::class, 'laporanKerusakanID', 'laporanID');
    }

    /**
     * Mendapatkan data pengguna (Maintenance Engineer) yang membuat/mengelola jadwal ini.
     */
    public function maintenanceEngineer()
    {
        // Foreign key 'maintenanceEngineerID' di tabel ini, 
        // merujuk ke 'id' di tabel 'users'
        return $this->belongsTo(User::class, 'maintenanceEngineerID', 'id');
    }
}
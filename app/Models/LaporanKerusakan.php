<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKerusakan extends Model
{
    use HasFactory;

    protected $primaryKey = 'laporanID';

    protected $fillable = [
        'pemeriksaanID',
        'mesinID',
        'teknisiPelaporID', // Atau nama lain yang Anda gunakan di migrasi & $fillable
        'maintenanceEngineerID',
        'tanggalLaporan',
        'deskripsiKerusakan',
        'statusLaporan',
    ];

    /**
     * Mendapatkan data pemeriksaan harian yang menghasilkan laporan ini (jika ada).
     */
    public function pemeriksaanHarian()
    {
        // Foreign key 'pemeriksaanID' di tabel ini, merujuk ke 'pemeriksaanID' di tabel 'pemeriksaan_harians'
        return $this->belongsTo(PemeriksaanHarian::class, 'pemeriksaanID', 'pemeriksaanID');
    }

    /**
     * Mendapatkan data mesin yang dilaporkan rusak.
     */
    public function mesin()
    {
        // Foreign key 'mesinID' di tabel ini, merujuk ke 'mesinID' di tabel 'mesins'
        return $this->belongsTo(Mesin::class, 'mesinID', 'mesinID');
    }

    /**
     * Mendapatkan data pengguna (Teknisi/Operator) yang melaporkan kerusakan.
     */
    public function pelapor() // Menggunakan nama 'pelapor' agar lebih umum
    {
        // Foreign key 'teknisiPelaporID' di tabel ini, merujuk ke 'id' di tabel 'users'
        // Sesuaikan 'teknisiPelaporID' jika nama kolom Anda berbeda
        return $this->belongsTo(User::class, 'teknisiPelaporID', 'id'); 
    }

    /**
     * Mendapatkan data pengguna (Maintenance Engineer) yang ditugaskan (jika ada).
     */
    public function maintenanceEngineer()
    {
        // Foreign key 'maintenanceEngineerID' di tabel ini, merujuk ke 'id' di tabel 'users'
        return $this->belongsTo(User::class, 'maintenanceEngineerID', 'id');
    }
     /**
     * Sebuah laporan kerusakan bisa memiliki banyak jadwal perbaikan.
     */
    public function jadwalPerbaikans() // Menggunakan nama plural
    {
        // Foreign key 'laporanKerusakanID' di tabel 'jadwal_perbaikans', 
        // merujuk ke 'laporanID' (PK) di tabel ini.
        return $this->hasMany(JadwalPerbaikan::class, 'laporanKerusakanID', 'laporanID');
    }

}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemeriksaanHarian extends Model
{
    use HasFactory;

    protected $primaryKey = 'pemeriksaanID'; // Menentukan primary key

    /**
     * Atribut yang bisa diisi secara massal.
     */
    protected $fillable = [
        'mesinID',
        'operatorID',
        'teknisiID',         // Tambahkan ini
        'tanggalInput',
        'tanggalVerifikasi', // Tambahkan ini
        'statusVerifikasi',  // Tambahkan ini
        'catatan_teknisi',   // Tambahkan ini
    ];

    /**
     * Mendapatkan mesin yang diperiksa.
     */
    public function mesin()
    {
        return $this->belongsTo(Mesin::class, 'mesinID', 'mesinID');
    }

    /**
     * Mendapatkan pengguna (operator) yang melakukan pemeriksaan.
     */
    public function operator()
    {
        return $this->belongsTo(User::class, 'operatorID', 'id'); 
    }

    /**
     * Mendapatkan pengguna (teknisi) yang melakukan verifikasi (jika ada).
     */
    public function teknisi()
    {
        return $this->belongsTo(User::class, 'teknisiID', 'id');
    }

    /**
     * Mendapatkan semua detail item pemeriksaan untuk pemeriksaan harian ini.
     */
    public function detailPemeriksaanHarians()
    {
        return $this->hasMany(DetailPemeriksaanHarian::class, 'pemeriksaanID', 'pemeriksaanID');
    }

    /**
     * Mendapatkan laporan kerusakan yang mungkin dihasilkan dari pemeriksaan ini.
     */
    public function laporanKerusakan()
   {
        return $this->hasOne(LaporanKerusakan::class, 'pemeriksaanID', 'pemeriksaanID'); 
   }
}
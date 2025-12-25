<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesin extends Model
{
    use HasFactory;

    protected $primaryKey = 'mesinID'; // Menentukan primary key

    /**
     * Mendapatkan lokasi tempat mesin ini berada.
     */
    public function lokasiMesin()
    {
        return $this->belongsTo(LokasiMesin::class, 'lokasiID', 'lokasiID');
        // Parameter kedua ('lokasiID') adalah foreign key di tabel 'mesins' (tabel ini).
        // Parameter ketiga ('lokasiID') adalah owner key (primary key) di tabel 'lokasi_mesins'.
    }

    /**
     * Mendapatkan jenis dari mesin ini.
     */
    public function jenisMesin()
    {
        return $this->belongsTo(JenisMesin::class, 'jenisMesinID', 'jenisMesinID');
    }

    /**
     * Mendapatkan semua riwayat pemeriksaan harian untuk mesin ini.
     */
    public function pemeriksaanHarians()
    {
        return $this->hasMany(PemeriksaanHarian::class, 'mesinID', 'mesinID');
    }

    /**
     * Mendapatkan semua laporan kerusakan untuk mesin ini.
     * (Kita akan membuat Model LaporanKerusakan nanti)
     */
    public function laporanKerusakans()
    {
        // Pastikan Anda membuat model LaporanKerusakan nanti
        return $this->hasMany(LaporanKerusakan::class, 'mesinID', 'mesinID');
    }
}

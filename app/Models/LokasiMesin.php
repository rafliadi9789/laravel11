<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiMesin extends Model
{
    use HasFactory;

    protected $primaryKey = 'lokasiID'; // Menentukan primary key jika bukan 'id'

    /**
     * Mendapatkan semua mesin yang berada di lokasi ini.
     */
    public function mesins()
    {
        return $this->hasMany(Mesin::class, 'lokasiID', 'lokasiID');
        // Parameter kedua ('lokasiID') adalah foreign key di tabel 'mesins'.
        // Parameter ketiga ('lokasiID') adalah local key (primary key) di tabel 'lokasi_mesins'.
    }
}
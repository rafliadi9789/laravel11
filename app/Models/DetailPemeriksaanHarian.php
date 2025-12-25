<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPemeriksaanHarian extends Model
{
    use HasFactory;

    protected $primaryKey = 'detailID';
    
     protected $fillable = [
        'pemeriksaanID',
        'itemChecklistID',
        'kondisiDilaporkan',
        'catatan',
    ];

    /**
     * Mendapatkan record pemeriksaan harian induk tempat detail ini bernaung.
     */
    public function pemeriksaanHarian()
    {
        return $this->belongsTo(PemeriksaanHarian::class, 'pemeriksaanID', 'pemeriksaanID');
        // FK di tabel ini adalah 'pemeriksaanID', PK di tabel 'pemeriksaan_harians' adalah 'pemeriksaanID'.
    }

    /**
     * Mendapatkan item checklist template yang menjadi acuan untuk detail pemeriksaan ini.
     */
    public function itemChecklistTemplate()
    {
        return $this->belongsTo(ItemChecklistTemplate::class, 'itemChecklistID', 'itemChecklistID');
        // FK di tabel ini adalah 'itemChecklistID', PK di tabel 'item_checklist_templates' adalah 'itemChecklistID'.
    }
}
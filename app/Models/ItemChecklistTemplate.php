<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemChecklistTemplate extends Model
{
    use HasFactory;

    protected $table = 'item_checklist_templates';
    protected $primaryKey = 'itemChecklistID'; // Menentukan primary key


    /**
     * @var array
     */
    protected $fillable = [
        'templateID',
        'kategori_utama',
        'sub_kategori',
        'namaItemPemeriksaan',
        'standarAcuan',
        'urutanTampil',
    ];
    /**
     * Mendapatkan template checklist tempat item ini bernaung.
     */
    public function templateChecklist()
    {
        return $this->belongsTo(TemplateChecklist::class, 'templateID', 'templateID');
        // FK di tabel ini adalah 'templateID', PK di tabel 'template_checklists' adalah 'templateID'.
    }

    /**
     * Mendapatkan semua detail pemeriksaan harian yang menggunakan item checklist template ini.
     */
    public function detailPemeriksaanHarians()
    {
        return $this->hasMany(DetailPemeriksaanHarian::class, 'itemChecklistID', 'itemChecklistID');
        // FK di tabel 'detail_pemeriksaan_harians' adalah 'itemChecklistID', PK di tabel ini adalah 'itemChecklistID'.
    }
}
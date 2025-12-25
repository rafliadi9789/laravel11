<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TemplateChecklist extends Model
{
    use HasFactory;

    protected $table = 'template_checklists';
    protected $primaryKey = 'templateID';

    protected $fillable = [
        'namaTemplate',
        'deskripsi',
        'jenisMesinID',
    ];

    /**
     * Mendapatkan jenis mesin yang terkait dengan template checklist ini (jika ada).
     */
    public function jenisMesin()
    {
        return $this->belongsTo(JenisMesin::class, 'jenisMesinID', 'jenisMesinID');
        // FK di tabel ini adalah 'jenisMesinID', PK di tabel 'jenis_mesins' adalah 'jenisMesinID'.
    }

    /**
     * Mendapatkan semua item checklist yang termasuk dalam template ini.
     */
    public function itemChecklistTemplates()
    {
        return $this->hasMany(ItemChecklistTemplate::class, 'templateID', 'templateID');
        // FK di tabel 'item_checklist_templates' adalah 'templateID', PK di tabel ini adalah 'templateID'.
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisMesin extends Model
{
    use HasFactory;

    protected $table = 'jenis_mesins';

    protected $primaryKey = 'jenisMesinID'; // Menentukan primary key

    protected $fillable = [
        'namaJenisMesin',
        'deskripsiJenisMesin',
    ];

    /**
     * Mendapatkan semua mesin yang termasuk dalam jenis ini.
     */
    public function mesins()
    {
        return $this->hasMany(Mesin::class, 'jenisMesinID', 'jenisMesinID');
    }

    /**
     * Mendapatkan semua template checklist yang terkait dengan jenis mesin ini.
     */
    public function templateChecklists()
    {
        return $this->hasMany(TemplateChecklist::class, 'jenisMesinID', 'jenisMesinID');
    }
}
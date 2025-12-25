<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'lokasi_id',
        'nrp',
        'nomorTelepon',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Mendapatkan semua pemeriksaan harian yang diinput oleh pengguna ini sebagai operator.
     */
    public function pemeriksaanHariansAsOperator()
    {
        return $this->hasMany(PemeriksaanHarian::class, 'operatorID', 'id');
    }

    /**
     * Mendapatkan semua pemeriksaan harian yang diverifikasi oleh pengguna ini sebagai teknisi.
     */
    public function pemeriksaanHariansAsTeknisi()
    {
        return $this->hasMany(PemeriksaanHarian::class, 'teknisiID', 'id');
    }

    public function lokasiMesin()
    {
        return $this->belongsTo(LokasiMesin::class, 'lokasi_id', 'lokasiID');
    }

    public function jadwalPerbaikansAsME()
    {
        return $this->hasMany(JadwalPerbaikan::class, 'maintenanceEngineerID', 'id');
    }

    public function mesin()
    {
        return $this->belongsTo(Mesin::class, 'machine_id', 'mesinID');
    }

    /**
     * Mendefinisikan relasi notifications agar dikenali intelephense (opsional).
     *
     * @return MorphMany
     */
    public function notifications(): MorphMany
    {
        return $this->morphMany(DatabaseNotification::class, 'notifiable')->orderBy('created_at', 'desc');
    }
}

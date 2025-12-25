<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_kerusakans', function (Blueprint $table) {
            $table->id('laporanID'); // Primary Key

            $table->foreignId('pemeriksaanID')->nullable()
                  ->constrained('pemeriksaan_harians', 'pemeriksaanID')
                  ->onDelete('set null'); // Jika pemeriksaan dihapus, laporan tetap ada tapi pemeriksaanID jadi NULL

            $table->foreignId('mesinID')
                  ->constrained('mesins', 'mesinID')
                  ->onDelete('cascade'); // Jika mesin dihapus, laporan terkait juga terhapus

            $table->foreignId('teknisiPelaporID') // Bisa juga dinamai 'pelaporUserID' agar lebih umum
                  ->constrained('users', 'id') // Merujuk ke PK 'id' di tabel 'users'
                  ->onDelete('cascade');

            $table->foreignId('maintenanceEngineerID')->nullable()
                  ->constrained('users', 'id') // Merujuk ke PK 'id' di tabel 'users'
                  ->onDelete('set null');

            $table->dateTime('tanggalLaporan');
            $table->text('deskripsiKerusakan');
            $table->string('statusLaporan')->default('Baru'); 
            // Contoh status: Baru, DilihatME, Dijadwalkan, Dikerjakan, VerifikasiTeknisiLagi, Selesai, Ditolak
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakans');
    }
};
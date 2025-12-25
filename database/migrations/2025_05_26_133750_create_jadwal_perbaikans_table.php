<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_perbaikans', function (Blueprint $table) {
            $table->id('jadwalID'); // Primary Key

            $table->foreignId('laporanKerusakanID')
                  ->constrained('laporan_kerusakans', 'laporanID') // Merujuk ke PK 'laporanID' di tabel 'laporan_kerusakans'
                  ->onDelete('cascade'); // Jika laporan kerusakan dihapus, jadwal terkait juga terhapus

            $table->foreignId('maintenanceEngineerID')
                  ->constrained('users', 'id') // Merujuk ke PK 'id' di tabel 'users'
                  ->onDelete('cascade'); // Jika ME dihapus, jadwal yang dibuatnya juga terhapus (pertimbangkan ini)
                                        // Alternatif: ->onDelete('set null') jika kolom ini nullable dan ME boleh dihapus

            $table->dateTime('tanggalJadwalMulai');
            $table->dateTime('tanggalJadwalSelesaiTarget');
            $table->dateTime('tanggalAktualSelesaiOlehME')->nullable();
            $table->string('personelLapangan')->nullable(); // Bisa juga text jika namanya bisa panjang atau banyak
            $table->text('instruksiPerbaikan')->nullable();
            $table->text('catatanHasilPerbaikanME')->nullable();
            $table->string('statusPengerjaanME')->default('Dijadwalkan'); 
            // Contoh status: Dijadwalkan, SedangDikerjakan, SelesaiOlehME, Ditunda, Dibatalkan
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_perbaikans');
    }
};
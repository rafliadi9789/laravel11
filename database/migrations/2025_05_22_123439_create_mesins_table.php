<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesins', function (Blueprint $table) {
            $table->id('mesinID'); // Primary Key 'mesinID'
            $table->string('namaMesin');
            $table->string('kodeMesin')->unique(); // Kode mesin harus unik
            $table->text('deskripsi')->nullable();
            $table->string('statusAktual')->default('Normal'); // Default status, bisa disesuaikan

            // Foreign Key untuk LokasiMesin
            $table->foreignId('lokasiID')->constrained('lokasi_mesins', 'lokasiID');
            // Pastikan 'lokasi_mesins' adalah nama tabel untuk LokasiMesin
            // dan 'lokasiID' adalah nama primary key di tabel lokasi_mesins

            // Foreign Key untuk JenisMesin
            $table->foreignId('jenisMesinID')->constrained('jenis_mesins', 'jenisMesinID');
            // Pastikan 'jenis_mesins' adalah nama tabel untuk JenisMesin
            // dan 'jenisMesinID' adalah nama primary key di tabel jenis_mesins

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesins');
    }
};

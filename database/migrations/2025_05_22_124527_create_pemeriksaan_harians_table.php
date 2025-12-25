<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaan_harians', function (Blueprint $table) {
            $table->id('pemeriksaanID'); // Primary Key

            $table->foreignId('mesinID')->constrained('mesins', 'mesinID');
            $table->foreignId('operatorID')->constrained('users'); // Laravel akan mengasumsikan kolom 'id' di tabel 'users'
            $table->foreignId('teknisiID')->nullable()->constrained('users'); // Laravel akan mengasumsikan kolom 'id' di tabel 'users'
            
            $table->dateTime('tanggalInput');
            $table->dateTime('tanggalVerifikasi')->nullable();
            $table->string('statusVerifikasi')->default('BelumDiverifikasi');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_harians');
    }
};

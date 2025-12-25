<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi_mesins', function (Blueprint $table) {
            $table->id('lokasiID'); // Primary Key 'lokasiID'
            $table->string('namaLokasi');
            $table->text('deskripsiLokasi')->nullable();
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi_mesins');
    }
};

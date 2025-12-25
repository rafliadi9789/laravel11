<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_mesins', function (Blueprint $table) {
            $table->id('jenisMesinID'); // Primary Key 'jenisMesinID'
            $table->string('namaJenisMesin');
            $table->text('deskripsiJenisMesin')->nullable(); // Saya asumsikan ini deskripsi untuk jenis mesin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_mesins');
    }
};

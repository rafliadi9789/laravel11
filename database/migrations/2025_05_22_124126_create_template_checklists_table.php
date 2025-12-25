<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_checklists', function (Blueprint $table) {
            $table->id('templateID'); // Primary Key 'templateID'
            $table->string('namaTemplate');
            $table->text('deskripsi')->nullable();

            // Foreign Key untuk JenisMesin (nullable karena template bisa umum atau spesifik)
            $table->foreignId('jenisMesinID')->nullable()->constrained('jenis_mesins', 'jenisMesinID')->onDelete('set null');
            // 'jenis_mesins' adalah nama tabel JenisMesin
            // 'jenisMesinID' adalah nama primary key di tabel jenis_mesins
            // ->onDelete('set null') berarti jika JenisMesin dihapus, kolom ini akan di-set NULL

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_checklists');
    }
};

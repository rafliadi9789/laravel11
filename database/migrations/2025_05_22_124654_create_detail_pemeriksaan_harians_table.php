<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pemeriksaan_harians', function (Blueprint $table) {
            $table->id('detailID'); // Primary Key

            // Foreign Key ke PemeriksaanHarian
            $table->foreignId('pemeriksaanID')->constrained('pemeriksaan_harians', 'pemeriksaanID')->onDelete('cascade');
            // ->onDelete('cascade') berarti jika record PemeriksaanHarian dihapus, semua detail terkait juga akan dihapus.

            // Foreign Key ke ItemChecklistTemplate
            $table->foreignId('itemChecklistID')->constrained('item_checklist_templates', 'itemChecklistID')->onDelete('cascade');
            // Sebaiknya cascade di sini, jika item template dihapus, detail yang merujuk padanya mungkin tidak valid lagi.
            // Alternatifnya bisa ->onDelete('restrict') atau ->onDelete('set null') jika kolomnya nullable dan itemChecklistID boleh null.
            // Namun untuk integritas data, cascade atau restrict lebih umum.

            $table->string('kondisiDilaporkan'); // Bisa juga text() jika inputnya bisa panjang
            // Pertimbangkan juga untuk menambahkan kolom seperti 'catatan' (text, nullable) jika operator bisa memberi catatan tambahan per item.
            
            $table->timestamps(); // Tidak selalu wajib untuk tabel detail seperti ini, tapi tidak ada salahnya.
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pemeriksaan_harians');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('detail_pemeriksaan_harians', function (Blueprint $table) {
            // Tambahkan kolom 'catatan' setelah kolom 'kondisiDilaporkan'
            $table->text('catatan')->after('kondisiDilaporkan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_pemeriksaan_harians', function (Blueprint $table) {
            $table->dropColumn('catatan');
        });
    }
};
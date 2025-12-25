<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemeriksaan_harians', function (Blueprint $table) {
            // Tambahkan kolom 'catatan_teknisi' setelah kolom 'statusVerifikasi'
            $table->text('catatan_teknisi')->nullable()->after('statusVerifikasi');
        });
    }

    public function down(): void
    {
        Schema::table('pemeriksaan_harians', function (Blueprint $table) {
            $table->dropColumn('catatan_teknisi');
        });
    }
};
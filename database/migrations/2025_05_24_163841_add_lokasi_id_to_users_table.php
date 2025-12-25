<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan setelah kolom 'role' atau kolom lain yang sesuai
            $table->foreignId('lokasi_id')->after('role')->nullable()
                  ->constrained('lokasi_mesins', 'lokasiID') // Merujuk ke PK 'lokasiID' di tabel 'lokasi_mesins'
                  ->onUpdate('cascade')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Pastikan nama constraint (jika ada) benar atau biarkan Laravel menentukannya
            // $table->dropForeign(['lokasi_id']); // Atau nama constraint spesifik
            $table->dropColumn('lokasi_id');
        });
    }
};
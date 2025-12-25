<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom 'nomorTelepon' setelah kolom 'nrp' (atau posisi lain yang Anda inginkan)
            // Buat nullable jika nomor telepon tidak wajib diisi untuk semua pengguna
            $table->string('nomorTelepon', 20)->nullable()->after('nrp'); 
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('nomorTelepon');
        });
    }
};
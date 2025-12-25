<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom 'nrp' setelah kolom 'name' (atau posisi lain yang Anda inginkan)
            // Pastikan NRP unik dan boleh null jika ada pengguna yang tidak memiliki NRP (misalnya admin sistem awal)
            // Jika NRP selalu ada dan wajib, hilangkan ->nullable()
            $table->string('nrp')->unique()->nullable()->after('name'); 
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('nrp');
        });
    }
};
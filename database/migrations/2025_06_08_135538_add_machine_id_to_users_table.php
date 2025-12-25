<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom machine_id setelah kolom role (atau posisi lain)
            // Kolom ini boleh null, karena Admin atau ME mungkin tidak punya mesin spesifik
            $table->foreignId('machine_id')->nullable()->after('role')
                  ->constrained('mesins', 'mesinID') // Merujuk ke PK 'mesinID' di tabel 'mesins'
                  ->onDelete('set null'); // Jika mesin dihapus, kolom ini di user jadi NULL
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus foreign key constraint terlebih dahulu sebelum menghapus kolom
            $table->dropForeign(['machine_id']);
            $table->dropColumn('machine_id');
        });
    }
};
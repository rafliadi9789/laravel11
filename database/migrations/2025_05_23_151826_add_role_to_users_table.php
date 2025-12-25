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
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom 'role' setelah kolom 'email' (atau kolom lain sesuai preferensi Anda)
            // Anda bisa memilih salah satu dari opsi di bawah ini untuk default atau nullability

            // Opsi 1: Dengan nilai default 'Operator'
            $table->string('role')->after('email')->default('Operator'); 

            // Opsi 2: Boleh NULL jika peran tidak selalu ada saat user dibuat
            // $table->string('role')->after('email')->nullable();

            // Opsi 3: Wajib diisi, tanpa default (Anda harus selalu menyertakannya saat membuat user)
            // $table->string('role')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
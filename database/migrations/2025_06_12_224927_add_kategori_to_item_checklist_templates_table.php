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
        Schema::table('item_checklist_templates', function (Blueprint $table) {
            // Menambahkan dua kolom baru setelah 'templateID'
            $table->string('kategori_utama')->after('templateID')->comment("Contoh: Dibersihkan, Dilumasi, Diperiksa, Dikencangkan");
            $table->string('sub_kategori')->after('kategori_utama')->comment("Contoh: Mekanik, Pneumatik, Elektrik");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('item_checklist_templates', function (Blueprint $table) {
            $table->dropColumn(['kategori_utama', 'sub_kategori']);
        });
    }
};
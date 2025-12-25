<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_checklist_templates', function (Blueprint $table) {
            $table->id('itemChecklistID'); // Primary Key 'itemChecklistID'
            
            // Foreign Key untuk TemplateChecklist
            $table->foreignId('templateID')->constrained('template_checklists', 'templateID')->onDelete('cascade');
            // 'template_checklists' adalah nama tabel TemplateChecklist
            // 'templateID' adalah nama primary key di tabel template_checklists
            // ->onDelete('cascade') berarti jika TemplateChecklist dihapus, semua item terkait juga akan dihapus.

            $table->string('namaItemPemeriksaan');
            $table->string('standarAcuan')->nullable();
            $table->integer('urutanTampil')->default(0);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_checklist_templates');
    }
};

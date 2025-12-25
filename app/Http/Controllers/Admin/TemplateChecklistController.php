<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TemplateChecklist;
use App\Models\JenisMesin;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TemplateChecklistController extends Controller
{
    public function index()
    {
        $templates = TemplateChecklist::with('jenisMesin')->orderBy('namaTemplate', 'asc')->paginate(10);
        return view('admin.template-checklist.index', ['title' => 'Manajemen Template Checklist', 'templates' => $templates]);
    }

    public function create()
    {
        $jenisMesins = JenisMesin::orderBy('namaJenisMesin', 'asc')->get();
        return view('admin.template-checklist.create', ['title' => 'Tambah Template Baru', 'jenisMesins' => $jenisMesins]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'namaTemplate' => 'required|string|unique:template_checklists,namaTemplate|max:255',
            'deskripsi' => 'nullable|string',
            'jenisMesinID' => 'nullable|exists:jenis_mesins,jenisMesinID',
        ]);
        TemplateChecklist::create($validatedData);
        return redirect()->route('admin.template-checklist.index')->with('success', 'Template baru berhasil ditambahkan.');
    }

    public function edit(TemplateChecklist $templateChecklist)
    {
        $jenisMesins = JenisMesin::orderBy('namaJenisMesin', 'asc')->get();
        return view('admin.template-checklist.edit', ['title' => 'Edit Template Checklist', 'template' => $templateChecklist, 'jenisMesins' => $jenisMesins]);
    }

    public function update(Request $request, TemplateChecklist $templateChecklist)
    {
        $validatedData = $request->validate([
            'namaTemplate' => ['required','string','max:255', Rule::unique('template_checklists', 'namaTemplate')->ignore($templateChecklist->templateID, 'templateID')],
            'deskripsi' => 'nullable|string',
            'jenisMesinID' => 'nullable|exists:jenis_mesins,jenisMesinID',
        ]);
        $templateChecklist->update($validatedData);
        return redirect()->route('admin.template-checklist.index')->with('success', 'Data template berhasil diperbarui.');
    }

    public function destroy(TemplateChecklist $templateChecklist)
    {
        $templateChecklist->delete(); // Karena onDelete('cascade'), semua item di dalamnya akan ikut terhapus
        return redirect()->route('admin.template-checklist.index')->with('success', 'Template berhasil dihapus.');
    }
}
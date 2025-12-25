<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TemplateChecklist;
use App\Models\ItemChecklistTemplate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemChecklistController extends Controller
{
    /**
     * Menampilkan daftar item checklist untuk sebuah template spesifik.
     */
    public function index(TemplateChecklist $templateChecklist)
    {
        $items = $templateChecklist->itemChecklistTemplates()
                                  ->orderBy('kategori_utama')
                                  ->orderBy('sub_kategori')
                                  ->orderBy('urutanTampil')
                                  ->paginate(15);

        return view('admin.item-checklist.index', [
            'title' => 'Atur Item untuk: ' . $templateChecklist->namaTemplate,
            'template' => $templateChecklist,
            'items' => $items
        ]);
    }

    /**
     * Menampilkan form untuk membuat item checklist baru.
     */
    public function create(TemplateChecklist $templateChecklist)
    {
        $kategoriUtamaOptions = ['Dibersihkan', 'Dilumasi', 'Diperiksa', 'Dikencangkan'];
        $subKategoriOptions = ['Mekanik', 'Pneumatik', 'Elektrik'];

        return view('admin.item-checklist.create', [
            'title' => 'Tambah Item Baru',
            'template' => $templateChecklist,
            'kategoriUtamaOptions' => $kategoriUtamaOptions,
            'subKategoriOptions' => $subKategoriOptions,
        ]);
    }

    /**
     * Menyimpan item checklist baru ke database.
     */
    public function store(Request $request, TemplateChecklist $templateChecklist)
    {
        $validatedData = $request->validate([
            'namaItemPemeriksaan' => 'required|string|max:255',
            'standarAcuan' => 'nullable|string|max:255',
            'urutanTampil' => 'required|integer|min:0',
            'kategori_utama' => ['required', 'string', Rule::in(['Dibersihkan', 'Dilumasi', 'Diperiksa', 'Dikencangkan'])],
            'sub_kategori' => ['required', 'string', Rule::in(['Mekanik', 'Pneumatik', 'Elektrik'])],
        ]);
        $validatedData['templateID'] = $templateChecklist->templateID;
        ItemChecklistTemplate::create($validatedData);

        return redirect()->route('admin.template-checklist.items.index', $templateChecklist->templateID)
                         ->with('success', 'Item checklist baru berhasil ditambahkan.');
    }

    public function edit(ItemChecklistTemplate $item)
    {
        $kategoriUtamaOptions = ['Dibersihkan', 'Dilumasi', 'Diperiksa', 'Dikencangkan'];
        $subKategoriOptions = ['Mekanik', 'Pneumatik', 'Elektrik'];

        return view('admin.item-checklist.edit', [
            'title' => 'Edit Item Checklist',
            'item' => $item,
            'template' => $item->templateChecklist, // Ambil template induk dari item
            'kategoriUtamaOptions' => $kategoriUtamaOptions,
            'subKategoriOptions' => $subKategoriOptions,
        ]);
    }

    public function update(Request $request, ItemChecklistTemplate $item)
    {
        $validatedData = $request->validate([
            'namaItemPemeriksaan' => 'required|string|max:255',
            'standarAcuan' => 'nullable|string|max:255',
            'urutanTampil' => 'required|integer|min:0',
            'kategori_utama' => ['required', 'string', Rule::in(['Dibersihkan', 'Dilumasi', 'Diperiksa', 'Dikencangkan'])],
            'sub_kategori' => ['required', 'string', Rule::in(['Mekanik', 'Pneumatik', 'Elektrik'])],
        ]);

        $item->update($validatedData);

        return redirect()->route('admin.template-checklist.items.index', $item->templateID)
                         ->with('success', 'Item checklist berhasil diperbarui.');
    }

    /**
     * Menghapus item checklist dari database.
     */
    public function destroy(ItemChecklistTemplate $item)
    {
        $templateID = $item->templateID;
        $item->delete();
        return redirect()->route('admin.template-checklist.items.index', $templateID)
                         ->with('success', 'Item checklist berhasil dihapus.');
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisMesin;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisMesinController extends Controller
{
    public function index()
    {
        $jenisMesins = JenisMesin::orderBy('namaJenisMesin', 'asc')->paginate(10);
        return view('admin.jenis-mesin.index', ['title' => 'Manajemen Jenis Mesin', 'jenisMesins' => $jenisMesins]);
    }

    public function create()
    {
        return view('admin.jenis-mesin.create', ['title' => 'Tambah Jenis Mesin Baru']);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate(['namaJenisMesin' => 'required|string|unique:jenis_mesins,namaJenisMesin|max:255','deskripsiJenisMesin' => 'nullable|string',]);
        JenisMesin::create($validatedData);
        return redirect()->route('admin.jenis-mesin.index')->with('success', 'Jenis mesin baru berhasil ditambahkan.');
    }

    public function edit(JenisMesin $jenisMesin)
    {
        return view('admin.jenis-mesin.edit', ['title' => 'Edit Jenis Mesin', 'jenisMesin' => $jenisMesin]);
    }

    public function update(Request $request, JenisMesin $jenisMesin)
    {
        $validatedData = $request->validate(['namaJenisMesin' => ['required','string','max:255',Rule::unique('jenis_mesins', 'namaJenisMesin')->ignore($jenisMesin->jenisMesinID, 'jenisMesinID'),],'deskripsiJenisMesin' => 'nullable|string',]);
        $jenisMesin->update($validatedData);
        return redirect()->route('admin.jenis-mesin.index')->with('success', 'Data jenis mesin berhasil diperbarui.');
    }

    public function destroy(JenisMesin $jenisMesin)
    {
        try {
            $jenisMesin->delete();
            return redirect()->route('admin.jenis-mesin.index')->with('success', 'Jenis mesin berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('admin.jenis-mesin.index')->with('error', 'Gagal menghapus jenis mesin karena masih digunakan oleh data mesin lain.');
        }
    }
}
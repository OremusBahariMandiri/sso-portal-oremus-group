<?php

namespace App\Http\Controllers;

use App\Models\UnitKerja;
use App\Models\Wilker;
use Illuminate\Http\Request;

class UnitKerjaController extends Controller
{
    public function index()
    {
        $unitKerja = UnitKerja::with('wilker')->orderBy('name')->paginate(15);
        return view('unit-kerja.index', compact('unitKerja'));
    }

    public function create()
    {
        $wilker = Wilker::orderBy('name')->get();
        return view('unit-kerja.form', ['item' => new UnitKerja(), 'wilker' => $wilker]);
    }

    public function store(Request $request)
    {
        UnitKerja::create($this->validated($request));
        return redirect()->route('unit-kerja.index')->with('status', 'Unit Kerja berhasil ditambahkan.');
    }

    public function edit(UnitKerja $unitKerja)
    {
        $wilker = Wilker::orderBy('name')->get();
        return view('unit-kerja.form', ['item' => $unitKerja, 'wilker' => $wilker]);
    }

    public function update(Request $request, UnitKerja $unitKerja)
    {
        $unitKerja->update($this->validated($request));
        return redirect()->route('unit-kerja.index')->with('status', 'Unit Kerja berhasil diperbarui.');
    }

    public function destroy(UnitKerja $unitKerja)
    {
        $unitKerja->delete();
        return redirect()->route('unit-kerja.index')->with('status', 'Unit Kerja berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'wilker_id' => 'required|exists:a03_wilker,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);
    }
}

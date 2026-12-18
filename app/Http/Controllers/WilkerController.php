<?php

namespace App\Http\Controllers;

use App\Models\Wilker;
use Illuminate\Http\Request;

class WilkerController extends Controller
{
    public function index()
    {
        $wilker = Wilker::withCount('unitKerja')->orderBy('code')->paginate(15);
        return view('wilker.index', compact('wilker'));
    }

    public function create()
    {
        return view('wilker.form', ['item' => new Wilker()]);
    }

    public function store(Request $request)
    {
        Wilker::create($this->validated($request));
        return redirect()->route('wilker.index')->with('status', 'Wilker berhasil ditambahkan.');
    }

    public function edit(Wilker $wilker)
    {
        return view('wilker.form', ['item' => $wilker]);
    }

    public function update(Request $request, Wilker $wilker)
    {
        $wilker->update($this->validated($request));
        return redirect()->route('wilker.index')->with('status', 'Wilker berhasil diperbarui.');
    }

    public function destroy(Wilker $wilker)
    {
        $wilker->delete();
        return redirect()->route('wilker.index')->with('status', 'Wilker berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::orderBy('kode_dep')->paginate(15);
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.form', ['department' => new Department()]);
    }

    public function store(Request $request)
    {
        Department::create($this->validated($request));
        return redirect()->route('departments.index')->with('status', 'Departemen berhasil ditambahkan.');
    }

    public function edit(Department $department)
    {
        return view('departments.form', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $department->update($this->validated($request));
        return redirect()->route('departments.index')->with('status', 'Departemen berhasil diperbarui.');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->route('departments.index')->with('status', 'Departemen berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'id_kode' => 'nullable|string|max:255',
            'kode_dep' => 'required|string|max:255',
            'nama_dep' => 'required|string|max:255',
            'singkatan_dep' => 'nullable|string|max:255',
            'nama_jbt' => 'required|string|max:255',
            'singkatan_jbt' => 'nullable|string|max:255',
        ]);
    }
}

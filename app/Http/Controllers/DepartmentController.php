<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('company')->orderBy('name')->paginate(15);
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $companies = Company::orderBy('NamaPrsh')->get();
        return view('departments.form', ['department' => new Department(), 'companies' => $companies]);
    }

    public function store(Request $request)
    {
        Department::create($this->validated($request));
        return redirect()->route('departments.index')->with('status', 'Departemen berhasil ditambahkan.');
    }

    public function edit(Department $department)
    {
        $companies = Company::orderBy('NamaPrsh')->get();
        return view('departments.form', compact('department', 'companies'));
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
            'company_id' => 'required|exists:a01_companies,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255',
            'is_active' => 'boolean',
        ]);
    }
}

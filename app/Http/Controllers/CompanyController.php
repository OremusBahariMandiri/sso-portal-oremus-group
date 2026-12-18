<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::orderBy('NamaPrsh')->paginate(15);
        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        $parents = Company::orderBy('NamaPrsh')->get();
        return view('companies.form', ['company' => new Company(), 'parents' => $parents]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Company::create($data);
        return redirect()->route('companies.index')->with('status', 'Perusahaan berhasil ditambahkan.');
    }

    public function edit(Company $company)
    {
        $parents = Company::where('id', '!=', $company->id)->orderBy('NamaPrsh')->get();
        return view('companies.form', compact('company', 'parents'));
    }

    public function update(Request $request, Company $company)
    {
        $data = $this->validated($request);
        $company->update($data);
        return redirect()->route('companies.index')->with('status', 'Perusahaan berhasil diperbarui.');
    }

    public function destroy(Company $company)
    {
        $company->delete();
        return redirect()->route('companies.index')->with('status', 'Perusahaan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'IdKode' => 'required|string|max:255',
            'NamaPrsh' => 'required|string|max:255',
            'AlamatPrsh' => 'nullable|string',
            'TelpPrsh' => 'nullable|string|max:255',
            'TelpPrsh2' => 'nullable|string|max:255',
            'EmailPrsh' => 'nullable|email|max:255',
            'EmailPrsh2' => 'nullable|email|max:255',
            'WebPrsh' => 'nullable|string|max:255',
            'TglBerdiri' => 'nullable|date',
            'BidangUsh' => 'nullable|string|max:100',
            'IzinUsh' => 'nullable|string|max:100',
            'GolonganUsh' => 'nullable|string|max:100',
            'DirekturUtm' => 'nullable|string|max:100',
            'Direktur' => 'nullable|string|max:100',
            'KomisarisUtm' => 'nullable|string|max:100',
            'Komisaris' => 'nullable|string|max:100',
            'parent_company_id' => 'nullable|exists:a01_companies,id',
            'is_active' => 'boolean',
        ]);
    }
}

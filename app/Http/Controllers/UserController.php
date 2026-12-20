<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Department;
use App\Models\UnitKerja;
use App\Models\User;
use App\Models\Wilker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with(['company', 'department', 'wilker', 'unitKerja'])
            ->when($request->search, function ($q, $search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('NrkKry', 'like', "%{$search}%")
                       ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->orderBy('NrkKry')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.form', [
            'userItem' => new User(),
            'companies' => Company::orderBy('NamaPrsh')->get(),
            'departments' => $this->departmentsForJs(),
            'wilker' => Wilker::orderBy('name')->get(),
            'unitKerjaList' => UnitKerja::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);
        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('users.index')->with('status', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.form', [
            'userItem' => $user,
            'companies' => Company::orderBy('NamaPrsh')->get(),
            'departments' => $this->departmentsForJs(),
            'wilker' => Wilker::orderBy('name')->get(),
            'unitKerjaList' => UnitKerja::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validated($request, $user->id);

        if (filled($data['password'] ?? null)) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('status', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('status', 'Tidak bisa menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('status', 'User berhasil dihapus.');
    }

    /**
     * Daftar departemen (nama_dep + nama_jbt) untuk cascading select di form,
     * diurutkan berdasarkan nama departemen lalu jabatan.
     */
    private function departmentsForJs()
    {
        return Department::orderBy('nama_dep')->orderBy('nama_jbt')
            ->get(['id', 'nama_dep', 'nama_jbt']);
    }

    private function validated(Request $request, ?int $ignoreId): array
    {
        $passwordRule = $ignoreId ? 'nullable|string|min:6' : 'required|string|min:6';

        $data = $request->validate([
            'NrkKry' => ['required', 'string', 'max:255', Rule::unique('users', 'NrkKry')->ignore($ignoreId)],
            'name' => 'required|string|max:255',
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($ignoreId)],
            'password' => $passwordRule,
            'company_id' => 'nullable|exists:a01_companies,id',
            'department_id' => 'nullable|exists:a02_departments,id',
            'wilker_id' => 'nullable|exists:a03_wilker,id',
            'unit_kerja_id' => 'nullable|exists:a04_unit_kerja,id',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'is_new_user' => 'sometimes|boolean',
        ]);

        $data['is_admin'] = $request->boolean('is_admin');
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}

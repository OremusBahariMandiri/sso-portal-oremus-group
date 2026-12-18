<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Department;
use App\Models\UnitKerja;
use App\Models\UserApplicationAccess;
use App\Models\Wilker;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->is_admin) {
            $counts = [
                'companies' => Company::count(),
                'departments' => Department::count(),
                'wilker' => Wilker::count(),
                'unit_kerja' => UnitKerja::count(),
            ];

            return view('home', compact('counts'));
        }

        // Non-admin: tampilkan card aplikasi yang bisa diakses
        $accessList = UserApplicationAccess::with('application')
            ->where('user_id', $user->id)
            ->whereHas('application', fn ($q) => $q->where('is_active', true))
            ->get();

        $accessibleApps = $accessList->where('has_access', true)->pluck('application');
        $deniedApps = $accessList->where('has_access', false)->pluck('application');

        return view('home-user', compact('accessibleApps', 'deniedApps'));
    }
}

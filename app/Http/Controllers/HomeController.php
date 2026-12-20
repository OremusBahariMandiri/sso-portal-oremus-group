<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationEnvironment;
use App\Models\UserApplicationAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->is_admin) {
            // Admin otomatis punya akses ke semua aplikasi aktif (lihat AppLaunchController),
            // jadi dashboardnya cukup menampilkan semua aplikasi aktif sebagai "dapat diakses".
            $accessibleApps = Application::with(['environments', 'company'])
                ->where('is_active', true)
                ->whereHas('environments', fn ($q) => $q->where('is_active', true))
                ->orderBy('name')->get();
            $deniedApps = new Collection();

            return view('home', compact('accessibleApps', 'deniedApps'));
        }

        // Non-admin: hanya production, jadi aplikasi yang belum punya production aktif tidak ditampilkan
        $accessList = UserApplicationAccess::with(['application.environments', 'application.company'])
            ->where('user_id', $user->id)
            ->whereHas('application', fn ($q) => $q->where('is_active', true))
            ->whereHas('application.environments', fn ($q) => $q
                ->where('environment', ApplicationEnvironment::PRODUCTION)
                ->where('is_active', true))
            ->get();

        $accessibleApps = $accessList->where('has_access', true)->pluck('application');
        $deniedApps = $accessList->where('has_access', false)->pluck('application');

        return view('home-user', compact('accessibleApps', 'deniedApps'));
    }
}

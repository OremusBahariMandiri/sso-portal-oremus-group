<?php

namespace App\Http\Controllers;

use App\Models\Application;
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
            $accessibleApps = Application::where('is_active', true)->orderBy('name')->get();
            $deniedApps = new Collection();

            return view('home', compact('accessibleApps', 'deniedApps'));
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

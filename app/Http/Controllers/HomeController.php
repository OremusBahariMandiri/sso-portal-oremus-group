<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationEnvironment;
use App\Models\UserApplicationAccess;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Semua aplikasi aktif ditampilkan. Yang tidak bisa dibuka user ini tampil
     * redup; aturannya harus sejalan dengan ApplicationAccessService::canLaunch().
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $applications = Application::with(['environments', 'company'])->where('is_active', true)->get();

        if ($user->is_admin) {
            // Admin boleh membuka semua environment
            $launchable = $applications->filter(fn ($app) => $app->environments->contains('is_active', true));
        } else {
            $granted = UserApplicationAccess::where('user_id', $user->id)
                ->where('has_access', true)->pluck('application_id')->all();
            $launchable = $applications->filter(fn ($app) => in_array($app->id, $granted)
                && $app->activeEnvironment(ApplicationEnvironment::PRODUCTION) !== null);
        }

        return view($user->is_admin ? 'home' : 'home-user', [
            'applications' => $applications,
            'launchableIds' => $launchable->pluck('id')->all(),
        ]);
    }
}

<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationEnvironment;
use App\Models\User;
use App\Models\UserApplicationAccess;

class ApplicationAccessService
{
    /**
     * Cek NRK user ke database production semua aplikasi aktif, lalu
     * simpan/update hasilnya ke tabel a06_user_application_access
     * (dipanggil saat login). Environment lain tidak dicek karena hanya
     * untuk admin, lihat canLaunch().
     */
    public function syncForUser(User $user): void
    {
        $applications = Application::with('environments')->where('is_active', true)->get();

        foreach ($applications as $app) {
            $production = $app->activeEnvironment(ApplicationEnvironment::PRODUCTION);
            $hasAccess = $production !== null && $production->hasNrk($user->NrkKry);

            UserApplicationAccess::updateOrCreate(
                ['user_id' => $user->id, 'application_id' => $app->id],
                ['has_access' => $hasAccess, 'last_checked_at' => now()]
            );
        }
    }

    /**
     * Admin boleh membuka semua environment. User biasa hanya production,
     * dan hanya kalau NRK-nya terdaftar di aplikasi tersebut.
     */
    public function canLaunch(User $user, ApplicationEnvironment $environment): bool
    {
        if ($user->is_admin) {
            return true;
        }

        return $environment->isProduction()
            && UserApplicationAccess::where('user_id', $user->id)
                ->where('application_id', $environment->application_id)
                ->where('has_access', true)
                ->exists();
    }
}

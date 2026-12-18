<?php

namespace App\Services;

use App\Models\Application;
use App\Models\User;
use App\Models\UserApplicationAccess;

class ApplicationAccessService
{
    /**
     * Cek NRK user ke semua aplikasi aktif, lalu simpan/update hasilnya
     * ke tabel a06_user_application_access (dipanggil saat login).
     */
    public function syncForUser(User $user): void
    {
        $applications = Application::where('is_active', true)->get();

        foreach ($applications as $app) {
            $hasAccess = $app->hasNrk($user->NrkKry);

            UserApplicationAccess::updateOrCreate(
                ['user_id' => $user->id, 'application_id' => $app->id],
                ['has_access' => $hasAccess, 'last_checked_at' => now()]
            );
        }
    }
}

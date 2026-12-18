<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\UserApplicationAccess;
use Illuminate\Http\Request;

class AppLaunchController extends Controller
{
    /**
     * Redirect user ke aplikasi tujuan, membawa payload bertanda tangan (HMAC),
     * bukan password. Hanya jalan kalau user memang punya akses (NRK ketemu
     * di DB aplikasi tsb, hasil pengecekan saat login).
     */
    public function launch(Request $request, Application $application)
    {
        $user = $request->user();

        if (! $user->is_admin) {
            $access = UserApplicationAccess::where('user_id', $user->id)
                ->where('application_id', $application->id)
                ->where('has_access', true)
                ->exists();

            if (! $access) {
                abort(403, 'Anda tidak memiliki akses ke aplikasi ini.');
            }
        }

        $payload = base64_encode(json_encode([
            'nrk' => $user->NrkKry,
            'name' => $user->name,
            'email' => $user->email,
            'jabatan' => $user->department->nama_jbt ?? null,
            'iat' => now()->timestamp,
            'exp' => now()->addMinutes(2)->timestamp,
            'jti' => (string) \Illuminate\Support\Str::uuid(),
        ]));

        $secret = $application->secret_key ?: '';
        $signature = hash_hmac('sha256', $payload, $secret);

        $url = rtrim($application->base_url, '/')
            . '/' . ltrim($application->callback_path ?: '/sso/callback', '/')
            . '?data=' . urlencode($payload)
            . '&sig=' . $signature;

        return redirect()->away($url);
    }
}

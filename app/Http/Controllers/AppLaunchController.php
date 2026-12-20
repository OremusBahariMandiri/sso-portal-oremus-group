<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\ApplicationEnvironment;
use App\Services\ApplicationAccessService;
use Illuminate\Http\Request;

class AppLaunchController extends Controller
{
    /**
     * Redirect user ke aplikasi tujuan, membawa payload bertanda tangan (HMAC),
     * bukan password. Tanpa {environment}, yang dibuka adalah production.
     * Parameter ?url= memilih salah satu base URL yang terdaftar.
     * Aturan aksesnya ada di ApplicationAccessService::canLaunch().
     */
    public function launch(
        Request $request,
        ApplicationAccessService $access,
        Application $application,
        string $environment = ApplicationEnvironment::PRODUCTION
    ) {
        $user = $request->user();
        $target = $application->activeEnvironment($environment);

        abort_if($target === null, 404, 'Environment aplikasi ini tidak tersedia.');
        abort_unless($access->canLaunch($user, $target), 403, 'Anda tidak memiliki akses ke aplikasi ini.');

        $baseUrl = $target->resolveBaseUrl($request->string('url')->toString());
        abort_if($baseUrl === null, 404, 'Base URL tersebut tidak terdaftar untuk aplikasi ini.');

        $payload = base64_encode(json_encode([
            'nrk' => $user->NrkKry,
            'name' => $user->name,
            'email' => $user->email,
            'jabatan' => $user->department->nama_jbt ?? null,
            'iat' => now()->timestamp,
            'exp' => now()->addMinutes(2)->timestamp,
            'jti' => (string) \Illuminate\Support\Str::uuid(),
        ]));

        $secret = $target->secret_key ?: '';
        $signature = hash_hmac('sha256', $payload, $secret);

        $url = rtrim($baseUrl, '/')
            . '/' . ltrim($target->callback_path ?: '/sso/callback', '/')
            . '?data=' . urlencode($payload)
            . '&sig=' . $signature;

        ActivityLog::record(ActivityLog::LAUNCH, $user, $target);

        return redirect()->away($url);
    }
}

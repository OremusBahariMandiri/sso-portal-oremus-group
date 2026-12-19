<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\ApplicationEnvironment;
use App\Services\ApplicationAccessService;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    /**
     * Tampilkan form login. Kalau ada parameter ?app=<kode_aplikasi>
     * (dikirim oleh aplikasi eksternal saat user belum login di sana),
     * simpan dulu ke session supaya setelah berhasil login di Portal
     * ini, user langsung diarahkan (SSO) balik ke aplikasi tersebut,
     * bukan ke dashboard Portal.
     *
     * Parameter opsional &env=<environment> memilih konfigurasi yang dipakai;
     * tanpa itu berarti production. Parameter opsional &url=<base_url> memilih
     * salah satu base URL yang terdaftar; tanpa itu berarti URL utama.
     */
    public function showLoginForm(Request $request)
    {
        if ($request->filled('app')) {
            $request->session()->put('sso_redirect_app', $request->string('app')->toString());
            $request->session()->put(
                'sso_redirect_env',
                $request->filled('env') ? $request->string('env')->toString() : ApplicationEnvironment::PRODUCTION
            );
            $request->session()->put('sso_redirect_url', $request->string('url')->toString());
        }

        return view('auth.login');
    }

    public function username()
    {
        return 'NrkKry';
    }

    protected function credentials(Request $request)
    {
        return [
            $this->username() => $request->get($this->username()),
            'password' => $request->get('password'),
            'is_active' => true,
        ];
    }

    protected function authenticated(Request $request, $user)
    {
        $user->forceFill(['last_login_at' => now()])->save();

        $access = app(ApplicationAccessService::class);
        $access->syncForUser($user);

        $appCode = $request->session()->pull('sso_redirect_app');
        $envKey = $request->session()->pull('sso_redirect_env', ApplicationEnvironment::PRODUCTION);
        $url = $request->session()->pull('sso_redirect_url');

        if ($appCode) {
            $application = Application::where('code', $appCode)->where('is_active', true)->first();
            $environment = $application?->activeEnvironment($envKey);

            if ($environment && $environment->resolveBaseUrl($url) !== null && $access->canLaunch($user, $environment)) {
                return redirect()->route('apps.launch', array_filter([
                    'application' => $application,
                    'environment' => $environment->environment,
                    'url' => $url,
                ]));
            }

            // Jangan diam-diam jatuh ke production atau URL utama kalau yang diminta lain
            if ($application && ($envKey !== ApplicationEnvironment::PRODUCTION || filled($url))) {
                return redirect()->route('home')
                    ->with('status', "Environment atau URL yang diminta untuk {$application->name} tidak tersedia untuk akun Anda.");
            }
        }

        return redirect()->intended($this->redirectPath());
    }
}

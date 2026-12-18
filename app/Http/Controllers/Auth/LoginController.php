<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\UserApplicationAccess;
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
     */
    public function showLoginForm(Request $request)
    {
        if ($request->filled('app')) {
            $request->session()->put('sso_redirect_app', $request->string('app')->toString());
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

        app(ApplicationAccessService::class)->syncForUser($user);

        $appCode = $request->session()->pull('sso_redirect_app');

        if ($appCode) {
            $application = Application::where('code', $appCode)->where('is_active', true)->first();

            if ($application) {
                $hasAccess = $user->is_admin || UserApplicationAccess::where('user_id', $user->id)
                    ->where('application_id', $application->id)
                    ->where('has_access', true)
                    ->exists();

                if ($hasAccess) {
                    return redirect()->route('apps.launch', $application);
                }
            }
        }

        return redirect()->intended($this->redirectPath());
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ApplicationAccessService;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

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
    }
}

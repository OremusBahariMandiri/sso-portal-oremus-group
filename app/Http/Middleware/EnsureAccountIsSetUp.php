<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsSetUp
{
    /**
     * User baru wajib ganti password dan isi email dulu. redirect()->guest()
     * menyimpan URL tujuan (termasuk launch SSO) supaya setelah setup selesai
     * user tetap diteruskan ke sana.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->needsSetup()) {
            return redirect()->guest(route('account.setup'));
        }

        return $next($request);
    }
}

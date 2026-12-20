<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Rules\DifferentPassword;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountSetupController extends Controller
{
    public function show(Request $request)
    {
        if (! $request->user()->needsSetup()) {
            return redirect()->route('home');
        }

        return view('auth.account-setup', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        if (! $user->needsSetup()) {
            return redirect()->route('home');
        }

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => [
                'bail', 'required', 'string', 'min:8', 'confirmed', new DifferentPassword($user),
            ],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email ini sudah dipakai user lain.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        // Password di-hash oleh cast di model User
        $user->forceFill([
            'email' => $data['email'],
            'password' => $data['password'],
            'is_new_user' => false,
        ])->save();

        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('status', 'Akun Anda sudah siap. Gunakan password baru untuk login berikutnya.');
    }
}

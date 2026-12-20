<?php

namespace App\Http\Controllers;

use App\Rules\DifferentPassword;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('profile.show', [
            'user' => $request->user()->load(['company', 'department', 'wilker', 'unitKerja']),
        ]);
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['bail', 'required', 'string', 'current_password'],
            'password' => ['bail', 'required', 'string', 'min:8', 'confirmed', new DifferentPassword($user)],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        // Password di-hash oleh cast di model User
        $user->forceFill(['password' => $data['password']])->save();

        $request->session()->regenerate();

        return redirect()->route('profile.show')
            ->with('status', 'Password berhasil diubah. Gunakan password baru untuk login berikutnya.');
    }
}

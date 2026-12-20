<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Hash;

/** Password baru tidak boleh sama dengan NRK atau password yang sedang dipakai. */
class DifferentPassword implements ValidationRule
{
    public function __construct(private User $user) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === $this->user->NrkKry || Hash::check($value, $this->user->password)) {
            $fail('Password baru tidak boleh sama dengan NRK atau password lama.');
        }
    }
}

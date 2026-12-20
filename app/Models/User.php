<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'NrkKry',
        'name',
        'email',
        'password',
        'company_id',
        'department_id',
        'wilker_id',
        'unit_kerja_id',
        'is_admin',
        'is_active',
        'is_new_user',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'is_new_user' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Admin tidak pernah berstatus user baru (default kolomnya true)
        static::saving(function (User $user) {
            if ($user->is_admin && ($user->is_new_user || ! $user->exists)) {
                $user->is_new_user = false;
            }
        });
    }

    /**
     * Wajib ganti password dan isi email sebelum masuk aplikasi.
     */
    public function needsSetup(): bool
    {
        return (bool) $this->is_new_user && ! $this->is_admin;
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function wilker()
    {
        return $this->belongsTo(Wilker::class, 'wilker_id');
    }

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }
}

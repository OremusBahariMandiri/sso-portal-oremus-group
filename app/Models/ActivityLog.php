<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public const LOGIN = 'login';

    public const LOGOUT = 'logout';

    public const LAUNCH = 'launch';

    public const LABELS = [
        self::LOGIN => 'Login',
        self::LOGOUT => 'Logout',
        self::LAUNCH => 'Buka Aplikasi',
    ];

    public const UPDATED_AT = null;

    protected $table = 'a08_activity_logs';

    protected $fillable = [
        'user_id', 'nrk', 'user_name', 'activity',
        'application_id', 'application_name', 'environment',
        'ip_address', 'user_agent',
    ];

    /**
     * Gagal mencatat tidak boleh menggagalkan login, logout, atau SSO,
     * jadi error-nya hanya dilaporkan ke log Laravel.
     */
    public static function record(string $activity, User $user, ?ApplicationEnvironment $target = null): void
    {
        rescue(fn () => static::create([
            'user_id' => $user->id,
            'nrk' => $user->NrkKry,
            'user_name' => $user->name,
            'activity' => $activity,
            'application_id' => $target?->application_id,
            'application_name' => $target?->application->name,
            'environment' => $target?->environment,
            'ip_address' => request()->ip(),
            'user_agent' => mb_substr((string) request()->userAgent(), 0, 1000) ?: null,
        ]));
    }

    public function label(): string
    {
        return self::LABELS[$this->activity] ?? $this->activity;
    }
}

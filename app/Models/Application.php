<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Application extends Model
{
    use HasFactory;

    protected $table = 'a05_applications';

    protected $fillable = ['name', 'code', 'icon', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function accesses()
    {
        return $this->hasMany(UserApplicationAccess::class, 'application_id');
    }

    public function environments()
    {
        return $this->hasMany(ApplicationEnvironment::class, 'application_id');
    }

    /** Konfigurasi aktif untuk satu environment, atau null kalau tidak ada. */
    public function activeEnvironment(string $environment): ?ApplicationEnvironment
    {
        return $this->environments->first(
            fn ($env) => $env->is_active && $env->environment === $environment
        );
    }

    /** Semua environment yang dikonfigurasi, urut sesuai config/sso.php. */
    public function sortedEnvironments(): Collection
    {
        $order = array_flip(array_keys(config('sso.environments')));

        return $this->environments->sortBy(fn ($env) => $order[$env->environment] ?? PHP_INT_MAX)->values();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Application extends Model
{
    use HasFactory;

    protected $table = 'a05_applications';

    protected $fillable = ['name', 'company_id', 'code', 'icon', 'image_path', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    /**
     * Kelompokkan aplikasi per perusahaan, urut kode perusahaan (2 sebelum 10)
     * lalu nama aplikasi. Aplikasi tanpa perusahaan ada di kelompok terakhir.
     */
    public static function groupByCompany(Collection $applications): Collection
    {
        return $applications
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->groupBy(fn ($app) => $app->company?->id ?? 0)
            ->sort(function ($a, $b) {
                [$a, $b] = [$a->first()->company, $b->first()->company];

                return ($a === null) <=> ($b === null)
                    ?: strnatcasecmp($a?->IdKode ?? '', $b?->IdKode ?? '');
            });
    }

    /** Memakai asset(), bukan Storage::url(), supaya tidak bergantung pada APP_URL. */
    public function imageUrl(): ?string
    {
        return $this->image_path ? asset('storage/'.$this->image_path) : null;
    }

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

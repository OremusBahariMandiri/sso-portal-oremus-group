<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApplicationEnvironment extends Model
{
    public const PRODUCTION = 'production';

    protected $table = 'a07_application_environments';

    protected $fillable = [
        'application_id', 'environment', 'base_url', 'extra_base_urls', 'callback_path',
        'db_connection', 'db_host', 'db_port', 'db_database',
        'db_username', 'db_password', 'db_table', 'db_identity_column', 'extra_db_connections',
        'secret_key', 'is_active',
    ];

    protected $hidden = ['db_password', 'secret_key', 'extra_db_connections'];

    protected $casts = [
        'is_active' => 'boolean',
        'extra_base_urls' => 'array',
        'db_password' => 'encrypted',
        'extra_db_connections' => 'encrypted:array',
        'secret_key' => 'encrypted',
    ];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function isProduction(): bool
    {
        return $this->environment === self::PRODUCTION;
    }

    public function label(): string
    {
        return config("sso.environments.{$this->environment}", $this->environment);
    }

    /** Semua base URL terdaftar; yang pertama adalah URL utama. */
    public function baseUrls(): array
    {
        return [$this->base_url, ...($this->extra_base_urls ?? [])];
    }

    /**
     * Base URL terdaftar yang cocok dengan $url, atau URL utama kalau kosong.
     * Null kalau tidak terdaftar: payload SSO tidak boleh dikirim ke sana.
     */
    public function resolveBaseUrl(?string $url): ?string
    {
        if (blank($url)) {
            return $this->base_url;
        }

        foreach ($this->baseUrls() as $registered) {
            if (rtrim($registered, '/') === rtrim($url, '/')) {
                return $registered;
            }
        }

        return null;
    }

    /**
     * Cek apakah NRK tertentu terdaftar di database aplikasi ini.
     * Melakukan koneksi runtime ke DB aplikasi tujuan (bukan DB portal).
     */
    public function hasNrk(string $nrk): bool
    {
        if (!$this->db_host || !$this->db_database) {
            return false;
        }

        $connectionName = 'app_check_' . $this->id;

        config([
            "database.connections.{$connectionName}" => [
                'driver' => $this->db_connection ?: 'mysql',
                'host' => $this->db_host,
                'port' => $this->db_port ?: 3306,
                'database' => $this->db_database,
                'username' => $this->db_username,
                'password' => $this->db_password,
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
            ],
        ]);

        try {
            return DB::connection($connectionName)
                ->table($this->db_table ?: 'users')
                ->where($this->db_identity_column ?: 'nrk', $nrk)
                ->exists();
        } catch (\Throwable $e) {
            Log::warning("Gagal cek akses aplikasi [{$this->application->code}/{$this->environment}] untuk NRK {$nrk}: " . $e->getMessage());
            return false;
        } finally {
            DB::purge($connectionName);
            DB::disconnect($connectionName);
        }
    }
}

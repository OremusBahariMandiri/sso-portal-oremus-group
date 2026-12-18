<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Application extends Model
{
    use HasFactory;

    protected $table = 'a05_applications';

    protected $fillable = [
        'name', 'code', 'base_url', 'callback_path', 'icon',
        'db_connection', 'db_host', 'db_port', 'db_database',
        'db_username', 'db_password', 'db_table', 'db_identity_column',
        'secret_key', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'db_password' => 'encrypted',
        'secret_key' => 'encrypted',
    ];

    public function accesses()
    {
        return $this->hasMany(UserApplicationAccess::class, 'application_id');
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
            Log::warning("Gagal cek akses aplikasi [{$this->code}] untuk NRK {$nrk}: " . $e->getMessage());
            return false;
        } finally {
            DB::purge($connectionName);
            DB::disconnect($connectionName);
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Department;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class MigrateDepartemenFromSiska extends Command
{
    protected $signature = 'migrate:departemen-from-siska
        {--host= : Host MySQL sumber (default: LEGACY_SISKA_HOST di .env)}
        {--port= : Port MySQL sumber (default: LEGACY_SISKA_PORT di .env)}
        {--database= : Nama database sumber (default: LEGACY_SISKA_DATABASE di .env)}
        {--username= : Username MySQL sumber (default: LEGACY_SISKA_USERNAME di .env)}
        {--password= : Password MySQL sumber (default: LEGACY_SISKA_PASSWORD di .env)}
        {--table=103_dm_departemen : Nama tabel sumber}
        {--dry-run : Tampilkan saja tanpa menyimpan ke database}';

    protected $description = 'Migrasi data departemen dari database SISKA-V2 (103_dm_departemen) ke a02_departments di SSO Portal';

    public function handle(): int
    {
        $connectionName = 'legacy_siska_departemen';

        $host = $this->option('host') ?: env('LEGACY_SISKA_HOST');
        $port = $this->option('port') ?: env('LEGACY_SISKA_PORT');
        $database = $this->option('database') ?: env('LEGACY_SISKA_DATABASE');
        $username = $this->option('username') ?: env('LEGACY_SISKA_USERNAME');
        $password = $this->option('password') ?: env('LEGACY_SISKA_PASSWORD');

        if (!$host || !$database || !$username) {
            $this->error('Koneksi sumber belum lengkap. Isi LEGACY_SISKA_* di .env, atau pakai opsi --host --port --database --username --password.');
            return self::FAILURE;
        }

        Config::set("database.connections.{$connectionName}", [
            'driver' => 'mysql',
            'host' => $host,
            'port' => $port ?: 3306,
            'database' => $database,
            'username' => $username,
            'password' => $password,
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ]);

        try {
            $rows = DB::connection($connectionName)->table($this->option('table'))->get();
        } catch (\Throwable $e) {
            $this->error('Gagal konek ke database sumber: ' . $e->getMessage());
            return self::FAILURE;
        } finally {
            DB::purge($connectionName);
            DB::disconnect($connectionName);
        }

        if ($rows->isEmpty()) {
            $this->warn('Tidak ada data departemen ditemukan di sumber.');
            return self::SUCCESS;
        }

        $this->info("Ditemukan {$rows->count()} baris departemen dari sumber.");

        $created = 0;
        $updated = 0;

        foreach ($rows as $row) {
            $attributes = [
                'id_kode' => $row->id_kode ?? null,
                'nama_dep' => $row->nama_dep,
                'singkatan_dep' => $row->singkatan_dep ?? null,
                'nama_jbt' => $row->nama_jbt,
                'singkatan_jbt' => $row->singkatan_jbt ?? null,
                'created_by' => $row->created_by ?? null,
                'updated_by' => $row->updated_by ?? null,
            ];

            if ($this->option('dry-run')) {
                $this->line("[DRY-RUN] kode_dep={$row->kode_dep} -> " . json_encode($attributes));
                continue;
            }

            $existing = Department::where('kode_dep', $row->kode_dep)->first();

            Department::updateOrCreate(['kode_dep' => $row->kode_dep], $attributes);

            $existing ? $updated++ : $created++;
        }

        if (!$this->option('dry-run')) {
            $this->info("Selesai. {$created} data baru ditambahkan, {$updated} data diperbarui.");
        }

        return self::SUCCESS;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ApplicationController extends Controller
{
    /** Isian yang menandakan sebuah environment memang sedang dikonfigurasi. */
    private const ENVIRONMENT_MARKERS = [
        'is_active', 'base_url', 'extra_base_urls', 'db_host', 'db_database', 'db_username', 'db_password', 'secret_key',
        'extra_db_connections',
    ];

    /** Aturan tiap koneksi database tambahan; {path} diganti path barisnya. */
    private const EXTRA_DB_RULES = [
        'id' => 'nullable|string|max:36',
        'name' => 'required|string|max:100|distinct:ignore_case',
        'db_connection' => 'required|in:mysql,pgsql,sqlite',
        'db_host' => 'nullable|required_unless:{path}.db_connection,sqlite|string|max:255',
        'db_port' => 'nullable|string|max:10',
        'db_database' => 'required|string|max:255',
        'db_username' => 'nullable|string|max:255',
        'db_password' => 'nullable|string|max:255',
        'db_table' => 'nullable|string|max:255',
        'db_identity_column' => 'nullable|string|max:255',
    ];

    public function index()
    {
        $applications = Application::with(['environments', 'company'])->orderBy('code')->paginate(15);
        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        return view('applications.form', ['item' => new Application(), 'companies' => Company::orderBy('NamaPrsh')->get()]);
    }

    public function store(Request $request)
    {
        $this->save($request, new Application());

        return redirect()->route('applications.index')->with('status', 'Aplikasi berhasil ditambahkan.');
    }

    public function edit(Application $application)
    {
        return view('applications.form', ['item' => $application, 'companies' => Company::orderBy('NamaPrsh')->get()]);
    }

    public function update(Request $request, Application $application)
    {
        $this->save($request, $application);

        return redirect()->route('applications.index')->with('status', 'Aplikasi berhasil diperbarui.');
    }

    public function destroy(Application $application)
    {
        $application->delete();
        $this->deleteImage($application->image_path);

        return redirect()->route('applications.index')->with('status', 'Aplikasi berhasil dihapus.');
    }

    private function save(Request $request, Application $application): void
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:255', Rule::unique('a05_applications', 'code')->ignore($application->id)],
            'company_id' => 'nullable|exists:a01_companies,id',
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'remove_image' => 'boolean',
            'is_active' => 'boolean',
        ]);
        unset($data['image'], $data['remove_image']);
        $data['is_active'] = $request->boolean('is_active');

        $environments = $this->validatedEnvironments($request, $application);

        $oldImage = $application->image_path;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('applications', 'public');
            if (! $path) {
                throw ValidationException::withMessages(['image' => 'Gambar gagal disimpan. Coba lagi.']);
            }
            $data['image_path'] = $path;
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        DB::transaction(function () use ($application, $data, $environments) {
            $application->fill($data)->save();

            foreach ($environments as $key => $values) {
                $application->environments()->updateOrCreate(['environment' => $key], $values);
            }
        });

        if ($oldImage !== $application->image_path) {
            $this->deleteImage($oldImage);
        }
    }

    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Konfigurasi per environment yang diisi admin. Tab yang dibiarkan kosong
     * dilewati, kecuali environment-nya sudah tersimpan sebelumnya.
     */
    private function validatedEnvironments(Request $request, Application $application): array
    {
        $existing = $application->environments->keyBy('environment');
        $labels = config('sso.environments');

        $keys = array_filter(array_keys($labels), function ($key) use ($request, $existing) {
            if ($existing->has($key)) {
                return true;
            }
            foreach (self::ENVIRONMENT_MARKERS as $field) {
                if ($request->input("environments.{$key}.{$field}")) {
                    return true;
                }
            }
            return false;
        });

        if (! $keys) {
            throw ValidationException::withMessages([
                'environments' => 'Isi konfigurasi minimal satu environment.',
            ]);
        }

        $rules = [];
        $attributes = [];
        foreach ($keys as $key) {
            $fields = [
                'base_url' => 'required|string|max:255',
                'extra_base_urls' => 'nullable|string|max:5000',
                'callback_path' => 'nullable|string|max:255',
                'db_connection' => 'nullable|string|max:50',
                'db_host' => 'nullable|string|max:255',
                'db_port' => 'nullable|string|max:10',
                'db_database' => 'nullable|string|max:255',
                'db_username' => 'nullable|string|max:255',
                'db_password' => 'nullable|string',
                'db_table' => 'nullable|string|max:255',
                'db_identity_column' => 'nullable|string|max:255',
                'secret_key' => 'nullable|string',
                'is_active' => 'boolean',
            ];
            if (in_array($key, config('sso.multiple_databases'), true)) {
                $fields['extra_db_connections'] = 'nullable|array|max:20';
                foreach (self::EXTRA_DB_RULES as $field => $rule) {
                    $path = "environments.{$key}.extra_db_connections.*";
                    $rules["{$path}.{$field}"] = str_replace('{path}', $path, $rule);
                    $attributes["{$path}.{$field}"] = str_replace('_', ' ', $field) . " (koneksi tambahan {$labels[$key]})";
                }
            }
            foreach ($fields as $field => $rule) {
                $rules["environments.{$key}.{$field}"] = $rule;
                $attributes["environments.{$key}.{$field}"] = str_replace('_', ' ', $field) . " ({$labels[$key]})";
            }
        }

        $input = $request->validate($rules, [], $attributes)['environments'];

        $result = [];
        $secrets = $existing->map(fn ($env) => $env->secret_key)->all();

        foreach ($keys as $key) {
            $values = $input[$key];
            $values['is_active'] = $request->boolean("environments.{$key}.is_active");
            $values['callback_path'] = ($values['callback_path'] ?? null) ?: '/sso/callback';
            $values['db_connection'] = ($values['db_connection'] ?? null) ?: 'mysql';
            $values['db_table'] = ($values['db_table'] ?? null) ?: 'users';
            $values['db_identity_column'] = ($values['db_identity_column'] ?? null) ?: 'nrk';

            if (! in_array($key, config('sso.multiple_urls'), true)) {
                unset($values['extra_base_urls']);
            } elseif (array_key_exists('extra_base_urls', $values)) {
                $values['extra_base_urls'] = $this->parseExtraUrls($key, $values['extra_base_urls'], $values['base_url']);
            }

            if (array_key_exists('extra_db_connections', $values)) {
                $values['extra_db_connections'] = $this->extraDbConnections(
                    $values['extra_db_connections'] ?? [],
                    $existing->get($key)?->extra_db_connections ?? []
                );
            }

            // Kosong berarti tidak diubah
            if (empty($values['db_password'])) {
                unset($values['db_password']);
            }
            if (empty($values['secret_key'])) {
                unset($values['secret_key']);
                if (empty($secrets[$key])) {
                    $values['secret_key'] = bin2hex(random_bytes(32));
                }
            }

            $secrets[$key] = $values['secret_key'] ?? $secrets[$key];
            $result[$key] = $values;
        }

        // Secret yang sama membuat tanda tangan dev berlaku juga di production
        foreach ($keys as $key) {
            if (isset($input[$key]['secret_key']) && count(array_keys($secrets, $secrets[$key], true)) > 1) {
                throw ValidationException::withMessages([
                    "environments.{$key}.secret_key" => "Secret key {$labels[$key]} harus berbeda dari environment lain.",
                ]);
            }
        }

        return $result;
    }

    /**
     * Rapikan koneksi tambahan sebelum disimpan. Password kosong berarti tetap
     * memakai password lama dari koneksi dengan id yang sama.
     */
    private function extraDbConnections(array $connections, array $existing): ?array
    {
        $existing = array_column($existing, null, 'id');

        $result = array_map(function (array $connection) use ($existing) {
            $old = $existing[$connection['id'] ?? ''] ?? null;

            return [
                'id' => $old['id'] ?? (string) Str::uuid(),
                'name' => $connection['name'],
                'db_connection' => $connection['db_connection'],
                'db_host' => $connection['db_host'] ?? null,
                'db_port' => $connection['db_port'] ?? null,
                'db_database' => $connection['db_database'],
                'db_username' => $connection['db_username'] ?? null,
                'db_password' => $connection['db_password'] ?? $old['db_password'] ?? null,
                'db_table' => ($connection['db_table'] ?? null) ?: 'users',
                'db_identity_column' => ($connection['db_identity_column'] ?? null) ?: 'nrk',
            ];
        }, array_values($connections));

        return $result ?: null;
    }

    /** Satu URL per baris menjadi array, tanpa duplikat dan tanpa URL utama. */
    private function parseExtraUrls(string $key, ?string $text, string $baseUrl): ?array
    {
        $urls = [];
        foreach (preg_split('/\s+/', (string) $text, -1, PREG_SPLIT_NO_EMPTY) as $url) {
            if (strlen($url) > 255 || ! Str::isUrl($url, ['http', 'https'])) {
                throw ValidationException::withMessages([
                    "environments.{$key}.extra_base_urls" => "Base URL tambahan tidak valid: {$url}. Awali dengan http:// atau https://.",
                ]);
            }
            $url = rtrim($url, '/');
            if ($url !== rtrim($baseUrl, '/')) {
                $urls[$url] = $url;
            }
        }

        return array_values($urls) ?: null;
    }
}

<div class="row g-3">
    <div class="col-12">
        <div class="form-check">
            <input type="hidden" name="environments[{{ $key }}][is_active]" value="0">
            <input type="checkbox" name="environments[{{ $key }}][is_active]" value="1" class="form-check-input" id="is_active-{{ $key }}" {{ old("environments.{$key}.is_active", $env->exists ? $env->is_active : (! $item->exists && $key === 'production')) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active-{{ $key }}">Aktifkan {{ $label }}</label>
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="base_url-{{ $key }}">Base URL Aplikasi{{ in_array($key, config('sso.multiple_urls'), true) ? ' (utama)' : '' }}</label>
        <input type="text" name="environments[{{ $key }}][base_url]" id="base_url-{{ $key }}" class="form-control" value="{{ old("environments.{$key}.base_url", $env->base_url) }}" placeholder="https://siskav2.oremus.id">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="callback_path-{{ $key }}">Callback Path</label>
        <input type="text" name="environments[{{ $key }}][callback_path]" id="callback_path-{{ $key }}" class="form-control" value="{{ old("environments.{$key}.callback_path", $env->callback_path ?: '/sso/callback') }}">
    </div>
    @if (in_array($key, config('sso.multiple_urls'), true))
    <div class="col-12">
        <label class="form-label" for="extra_base_urls-{{ $key }}">Base URL Tambahan (opsional, satu per baris)</label>
        <textarea name="environments[{{ $key }}][extra_base_urls]" id="extra_base_urls-{{ $key }}" class="form-control" rows="3" placeholder="http://localhost:8002&#10;https://dev-siskav2.oremus.id">{{ old("environments.{$key}.extra_base_urls", implode("\n", $env->extra_base_urls ?? [])) }}</textarea>
        <small class="text-muted">Semua URL memakai callback path dan secret key yang sama.</small>
    </div>
    @endif

    <div class="col-12"><hr class="my-1"><strong>Koneksi Database{{ in_array($key, config('sso.multiple_databases'), true) ? ' (utama)' : '' }}</strong>
        <small class="text-muted">{{ $key === 'production' ? 'Dipakai untuk cek NRK saat user login.' : 'Opsional. Cek NRK hanya dilakukan ke Production.' }}</small>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="db_connection-{{ $key }}">Driver</label>
        <select name="environments[{{ $key }}][db_connection]" id="db_connection-{{ $key }}" class="form-select">
            @foreach (['mysql','pgsql','sqlite'] as $drv)
                <option value="{{ $drv }}" {{ old("environments.{$key}.db_connection", $env->db_connection ?: 'mysql') == $drv ? 'selected' : '' }}>{{ $drv }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-5">
        <label class="form-label" for="db_host-{{ $key }}">DB Host</label>
        <input type="text" name="environments[{{ $key }}][db_host]" id="db_host-{{ $key }}" class="form-control" value="{{ old("environments.{$key}.db_host", $env->db_host) }}" placeholder="127.0.0.1">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="db_port-{{ $key }}">DB Port</label>
        <input type="text" name="environments[{{ $key }}][db_port]" id="db_port-{{ $key }}" class="form-control" value="{{ old("environments.{$key}.db_port", $env->db_port ?: 3306) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="db_database-{{ $key }}">Nama Database</label>
        <input type="text" name="environments[{{ $key }}][db_database]" id="db_database-{{ $key }}" class="form-control" value="{{ old("environments.{$key}.db_database", $env->db_database) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="db_username-{{ $key }}">DB Username</label>
        <input type="text" name="environments[{{ $key }}][db_username]" id="db_username-{{ $key }}" class="form-control" value="{{ old("environments.{$key}.db_username", $env->db_username) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label" for="db_password-{{ $key }}">DB Password {{ $env->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <input type="password" name="environments[{{ $key }}][db_password]" id="db_password-{{ $key }}" class="form-control" autocomplete="new-password">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="db_table-{{ $key }}">Nama Tabel User di Aplikasi Tsb</label>
        <input type="text" name="environments[{{ $key }}][db_table]" id="db_table-{{ $key }}" class="form-control" value="{{ old("environments.{$key}.db_table", $env->db_table ?: 'users') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label" for="db_identity_column-{{ $key }}">Nama Kolom NRK di Tabel Tsb</label>
        <input type="text" name="environments[{{ $key }}][db_identity_column]" id="db_identity_column-{{ $key }}" class="form-control" value="{{ old("environments.{$key}.db_identity_column", $env->db_identity_column ?: 'nrk') }}">
    </div>

    @if (in_array($key, config('sso.multiple_databases'), true))
    @php($connections = old("environments.{$key}.extra_db_connections", $env->extra_db_connections) ?: [])
    <div class="col-12" data-db-connections data-next-index="{{ $connections ? max(array_keys($connections)) + 1 : 0 }}">
        {{-- Tetap terkirim saat semua koneksi dihapus --}}
        <input type="hidden" name="environments[{{ $key }}][extra_db_connections]" value="">
        <div data-db-connection-list>
            @foreach ($connections as $index => $connection)
                @include('applications._db_connection')
            @endforeach
        </div>
        <template>
            @include('applications._db_connection', ['index' => '__INDEX__', 'connection' => []])
        </template>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-add-db-connection>+ Tambah Koneksi Database</button>
    </div>
    @endif

    <div class="col-12"><hr class="my-1">
        <label class="form-label" for="secret_key-{{ $key }}">Secret Key {{ $env->exists ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <div class="input-group">
            <input type="text" name="environments[{{ $key }}][secret_key]" id="secret_key-{{ $key }}" class="form-control" autocomplete="off" value="{{ old("environments.{$key}.secret_key") }}" placeholder="{{ $env->exists ? '••••••••••••••••' : 'Klik Buat Secret, lalu salin sebelum menyimpan' }}">
            <button type="button" class="btn btn-outline-secondary" data-generate-secret="secret_key-{{ $key }}">Buat Secret</button>
        </div>
        <small class="text-muted">Salin ke `SSO_SECRET` di `.env` aplikasi {{ $label }}. Setelah disimpan tidak ditampilkan lagi, dan harus berbeda di tiap environment.</small>
    </div>
</div>

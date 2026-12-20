@php
    $path = "environments.{$key}.extra_db_connections.{$index}";
    $name = "environments[{$key}][extra_db_connections][{$index}]";
    $id = "extra-db-{$key}-{$index}";
    $fields = [
        'name' => ['Nama Koneksi', 'col-md-6', 'Contoh: Laptop Budi', ''],
        'db_connection' => ['Driver', 'col-md-6', '', 'mysql'],
        'db_host' => ['DB Host', 'col-md-8', '127.0.0.1', ''],
        'db_port' => ['DB Port', 'col-md-4', '', '3306'],
        'db_database' => ['Nama Database', 'col-md-4', '', ''],
        'db_username' => ['DB Username', 'col-md-4', '', ''],
        'db_password' => ['DB Password' . (empty($connection['id']) ? '' : ' (kosongkan jika tidak diubah)'), 'col-md-4', '', ''],
        'db_table' => ['Nama Tabel User di Aplikasi Tsb', 'col-md-6', '', 'users'],
        'db_identity_column' => ['Nama Kolom NRK di Tabel Tsb', 'col-md-6', '', 'nrk'],
    ];
@endphp
<div class="border rounded p-3 mb-3" data-db-connection>
    <input type="hidden" name="{{ $name }}[id]" value="{{ $connection['id'] ?? '' }}">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong>Koneksi Tambahan</strong>
        <button type="button" class="btn btn-sm btn-outline-danger" data-remove-db-connection>Hapus Koneksi</button>
    </div>
    <div class="row g-3">
        @foreach ($fields as $field => [$label, $column, $placeholder, $default])
        <div class="{{ $column }}">
            <label class="form-label" for="{{ $id }}-{{ $field }}">{{ $label }}</label>
            @if ($field === 'db_connection')
            <select name="{{ $name }}[{{ $field }}]" id="{{ $id }}-{{ $field }}" class="form-select @error("{$path}.{$field}") is-invalid @enderror">
                @foreach (['mysql', 'pgsql', 'sqlite'] as $driver)
                    <option value="{{ $driver }}" @selected(($connection[$field] ?? $default) === $driver)>{{ $driver }}</option>
                @endforeach
            </select>
            @elseif ($field === 'db_password')
            <input type="password" name="{{ $name }}[{{ $field }}]" id="{{ $id }}-{{ $field }}" class="form-control @error("{$path}.{$field}") is-invalid @enderror" autocomplete="new-password">
            @else
            <input type="text" name="{{ $name }}[{{ $field }}]" id="{{ $id }}-{{ $field }}" class="form-control @error("{$path}.{$field}") is-invalid @enderror" value="{{ $connection[$field] ?? $default }}" placeholder="{{ $placeholder }}">
            @endif
            @error("{$path}.{$field}") <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        @endforeach
    </div>
</div>

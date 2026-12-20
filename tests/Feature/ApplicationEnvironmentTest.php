<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\User;
use App\Models\UserApplicationAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationEnvironmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function user(bool $admin): User
    {
        return User::factory()->create(['NrkKry' => $admin ? '1' : '2', 'is_admin' => $admin, 'is_active' => true]);
    }

    private function application(array $environments = ['production', 'development']): Application
    {
        $app = Application::create(['name' => 'SISKA', 'code' => 'siskav2', 'is_active' => true]);
        foreach ($environments as $key) {
            $app->environments()->create([
                'environment' => $key, 'base_url' => "https://{$key}.test", 'secret_key' => "secret-{$key}", 'is_active' => true,
            ]);
        }
        return $app;
    }

    private function grant(User $user, Application $app): void
    {
        UserApplicationAccess::create(['user_id' => $user->id, 'application_id' => $app->id, 'has_access' => true]);
    }

    private function assertSignedRedirect($response, string $environment): void
    {
        $url = $response->assertRedirect()->headers->get('Location');
        $this->assertStringStartsWith("https://{$environment}.test/sso/callback?", $url);
        parse_str(parse_url($url, PHP_URL_QUERY), $query);
        $this->assertSame(hash_hmac('sha256', $query['data'], "secret-{$environment}"), $query['sig']);
    }

    public function test_launch_uses_url_and_secret_of_the_environment(): void
    {
        $app = $this->application();
        $this->actingAs($this->user(true));

        $this->assertSignedRedirect($this->get("/apps/{$app->id}/launch"), 'production');
        $this->assertSignedRedirect($this->get("/apps/{$app->id}/launch/development"), 'development');
        $this->get("/apps/{$app->id}/launch/staging")->assertNotFound();
    }

    public function test_regular_user_can_only_launch_production(): void
    {
        $app = $this->application();
        $user = $this->user(false);
        $this->actingAs($user)->get("/apps/{$app->id}/launch")->assertForbidden();

        $this->grant($user, $app);
        $this->assertSignedRedirect($this->get("/apps/{$app->id}/launch"), 'production');
        $this->get("/apps/{$app->id}/launch/development")->assertForbidden();
        $this->get('/home')->assertOk()->assertSee('Buka Aplikasi')->assertDontSee('launch/development');
    }

    public function test_login_returns_to_requested_environment_and_defaults_to_production(): void
    {
        $app = $this->application();
        $this->user(true);
        $cases = ['' => 'production', '&env=development' => 'development'];

        foreach ($cases as $query => $expected) {
            $this->get("/login?app=siskav2{$query}")->assertOk();
            $this->post('/login', ['NrkKry' => '1', 'password' => 'password'])
                ->assertRedirect("/apps/{$app->id}/launch/{$expected}");
            $this->post('/logout');
        }
    }

    public function test_login_with_unknown_environment_does_not_fall_back_to_production(): void
    {
        $this->application();
        $this->user(true);
        $this->get('/login?app=siskav2&env=salah')->assertOk();
        $this->post('/login', ['NrkKry' => '1', 'password' => 'password'])->assertRedirect('/home')->assertSessionHas('status');
    }

    public function test_admin_can_save_and_update_environments(): void
    {
        $this->actingAs($this->user(true));
        $this->get('/applications/create')->assertOk()->assertSee('Development');

        $payload = ['code' => 'silap', 'name' => 'SILAP', 'is_active' => '1', 'environments' => [
            'production' => ['base_url' => 'https://silap.test', 'is_active' => '1', 'db_password' => 'rahasia', 'callback_path' => ''],
            'staging' => ['base_url' => '', 'is_active' => '0', 'db_port' => '3306', 'db_table' => 'users'],
            'development' => ['base_url' => 'http://localhost:8002', 'is_active' => '1', 'secret_key' => 'dev'],
        ]];
        $this->post('/applications', $payload)->assertSessionHasNoErrors()->assertRedirect('/applications');

        $app = Application::where('code', 'silap')->firstOrFail();
        $this->assertSame(['production', 'development'], $app->sortedEnvironments()->pluck('environment')->all());
        $secret = $app->activeEnvironment('production')->secret_key;
        $this->assertSame(64, strlen($secret));

        $payload['environments']['production']['db_password'] = '';
        $payload['environments']['development'] = ['base_url' => 'http://localhost:9000', 'is_active' => '0'];
        $this->put("/applications/{$app->id}", $payload)->assertSessionHasNoErrors();

        $app = $app->fresh();
        $this->assertSame($secret, $app->activeEnvironment('production')->secret_key);
        $this->assertSame('rahasia', $app->activeEnvironment('production')->db_password);
        $this->assertNull($app->activeEnvironment('development'));
        $this->assertSame('dev', $app->environments->firstWhere('environment', 'development')->secret_key);

        $this->get('/applications')->assertOk()->assertSee('http://localhost:9000');
        $this->get("/applications/{$app->id}/edit")->assertOk()->assertDontSee($secret)->assertDontSee('rahasia');
    }

    public function test_invalid_environment_input_is_rejected(): void
    {
        $this->actingAs($this->user(true));
        $base = ['code' => 'x', 'name' => 'X', 'is_active' => '1'];

        $this->post('/applications', $base)->assertSessionHasErrors('environments');
        $this->post('/applications', $base + ['environments' => ['staging' => ['is_active' => '1']]])
            ->assertSessionHasErrors('environments.staging.base_url');
        $this->post('/applications', $base + ['environments' => [
            'production' => ['base_url' => 'https://a.test', 'secret_key' => 'sama'],
            'development' => ['base_url' => 'https://b.test', 'secret_key' => 'sama'],
        ]])->assertSessionHasErrors('environments.production.secret_key');
        $this->assertSame(0, Application::count());
    }

    public function test_login_checks_nrk_against_production_database_only(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'nrk');
        try {
            $pdo = new \PDO("sqlite:{$file}");
            $pdo->exec("create table users (nrk text); insert into users values ('2')");
            $app = $this->application();
            $user = $this->user(false);
            $db = ['db_connection' => 'sqlite', 'db_host' => 'x', 'db_database' => $file];

            $app->environments()->where('environment', 'development')->update($db);
            app(\App\Services\ApplicationAccessService::class)->syncForUser($user);
            $this->assertFalse(UserApplicationAccess::firstOrFail()->has_access);

            $app->environments()->where('environment', 'production')->update($db);
            app(\App\Services\ApplicationAccessService::class)->syncForUser($user);
            $this->assertTrue(UserApplicationAccess::firstOrFail()->has_access);
        } finally {
            @unlink($file);
        }
    }

    public function test_development_can_have_multiple_base_urls(): void
    {
        $this->actingAs($this->user(true));
        $payload = ['code' => 'silap', 'name' => 'SILAP', 'is_active' => '1', 'environments' => [
            'production' => ['base_url' => 'https://silap.test', 'is_active' => '1', 'extra_base_urls' => 'https://lain.test'],
            'development' => ['base_url' => 'http://localhost:8001', 'is_active' => '1',
                'extra_base_urls' => "http://localhost:8002/\r\n\r\nhttp://localhost:8001\r\nhttp://localhost:8002\r\nhttps://dev.test"],
        ]];
        $this->post('/applications', $payload)->assertSessionHasNoErrors();

        $app = Application::firstOrFail();
        $this->assertSame(['https://silap.test'], $app->activeEnvironment('production')->baseUrls());
        $this->assertSame(
            ['http://localhost:8001', 'http://localhost:8002', 'https://dev.test'],
            $app->activeEnvironment('development')->baseUrls()
        );
        foreach (['/home', '/applications', "/applications/{$app->id}/edit"] as $page) {
            $this->get($page)->assertOk()->assertSee('localhost:8002');
        }

        $payload['environments']['development']['extra_base_urls'] = 'javascript:alert(1)';
        $this->put("/applications/{$app->id}", $payload)->assertSessionHasErrors('environments.development.extra_base_urls');

        $payload['environments']['development']['extra_base_urls'] = '';
        $this->put("/applications/{$app->id}", $payload)->assertSessionHasNoErrors();
        $this->assertSame(['http://localhost:8001'], $app->fresh()->activeEnvironment('development')->baseUrls());
    }

    public function test_development_can_have_multiple_database_connections(): void
    {
        $this->actingAs($this->user(true));
        $this->get('/applications/create')->assertOk()->assertSee('Tambah Koneksi Database');
        $budi = ['id' => '', 'name' => 'Budi', 'db_connection' => 'mysql', 'db_host' => '10.0.0.1', 'db_database' => 'siska_budi', 'db_password' => 'pw-budi'];
        $siti = ['id' => '', 'name' => 'Siti', 'db_connection' => 'sqlite', 'db_database' => '/tmp/siti.sqlite'];
        $payload = ['code' => 'silap', 'name' => 'SILAP', 'is_active' => '1', 'environments' => [
            'production' => ['base_url' => 'https://silap.test', 'is_active' => '1', 'extra_db_connections' => [$budi]],
            'development' => ['base_url' => 'http://localhost:8001', 'is_active' => '1', 'extra_db_connections' => [$budi, 3 => $siti]],
        ]];
        $this->post('/applications', $payload)->assertSessionHasNoErrors();

        $app = Application::firstOrFail();
        $connections = fn () => $app->fresh()->activeEnvironment('development')->extra_db_connections;
        $saved = $connections();
        $this->assertNull($app->activeEnvironment('production')->extra_db_connections);
        $this->assertSame(['Budi', 'Siti'], array_column($saved, 'name'));
        $this->assertSame('nrk', $saved[0]['db_identity_column']);
        $raw = \Illuminate\Support\Facades\DB::table('a07_application_environments')->where('environment', 'development')->value('extra_db_connections');
        $this->assertStringNotContainsString('siska_budi', $raw);
        $this->get("/applications/{$app->id}/edit")->assertOk()->assertSee('siska_budi')->assertDontSee('pw-budi');

        // Password kosong dipertahankan walau urutan baris berubah; id asing tidak mewarisi password
        $path = 'environments.development.extra_db_connections';
        data_set($payload, $path, [
            ['id' => 'asing', 'db_password' => ''] + $siti,
            ['id' => $saved[0]['id'], 'db_password' => '', 'db_host' => '10.0.0.2'] + $budi,
        ]);
        $this->put("/applications/{$app->id}", $payload)->assertSessionHasNoErrors();
        $this->assertNull($connections()[0]['db_password']);
        $this->assertSame(['10.0.0.2', 'pw-budi'], [$connections()[1]['db_host'], $connections()[1]['db_password']]);

        $before = $connections();
        foreach ([['name' => ''], ['name' => 'siti'], ['db_host' => ''], ['db_database' => ''], ['db_connection' => 'oracle']] as $bad) {
            data_set($payload, $path, [$siti, $bad + $budi]);
            $this->put("/applications/{$app->id}", $payload)->assertSessionHasErrors("{$path}.1." . key($bad));
        }
        $this->get("/applications/{$app->id}/edit")->assertOk()->assertSee('is-invalid');
        $this->assertSame($before, $connections());

        data_set($payload, $path, '');
        $this->put("/applications/{$app->id}", $payload)->assertSessionHasNoErrors();
        $this->assertNull($connections());
    }

    public function test_launch_and_login_only_accept_registered_base_urls(): void
    {
        $app = $this->application();
        $app->environments()->where('environment', 'development')->first()->update(['extra_base_urls' => ['http://localhost:8002']]);
        $this->user(true);
        $login = ['NrkKry' => '1', 'password' => 'password'];

        $this->get('/login?app=siskav2&env=development&url=' . urlencode('http://localhost:8002/'));
        $launch = $this->post('/login', $login)->assertRedirect()->headers->get('Location');
        $this->assertStringStartsWith('http://localhost:8002/sso/callback?', $this->get($launch)->headers->get('Location'));

        $this->assertSignedRedirect($this->get("/apps/{$app->id}/launch/development"), 'development');
        $this->get("/apps/{$app->id}/launch/development?url=https://jahat.test")->assertNotFound();
        $this->get("/apps/{$app->id}/launch?url=http://localhost:8002")->assertNotFound();
        $this->post('/logout');

        $this->get('/login?app=siskav2&env=development&url=https://jahat.test');
        $this->post('/login', $login)->assertRedirect('/home')->assertSessionHas('status');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NewUserSetupTest extends TestCase
{
    use RefreshDatabase;

    private const NRK = '1234567890';

    private const SETUP = ['email' => 'budi@oremus.test', 'password' => 'rahasia-baru', 'password_confirmation' => 'rahasia-baru'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function newUser(): User
    {
        return User::factory()->newUser()->create(['NrkKry' => self::NRK, 'password' => self::NRK]);
    }

    private function login(string $password)
    {
        return $this->post('/login', ['NrkKry' => self::NRK, 'password' => $password]);
    }

    public function test_new_user_must_finish_setup_once(): void
    {
        $user = $this->newUser();
        $this->login(self::NRK)->assertRedirect('/home');
        $this->get('/home')->assertRedirect('/account/setup');
        $this->get('/account/setup')->assertOk()->assertSee('Lengkapi akun Anda');

        $this->put('/account/setup', self::SETUP)->assertSessionHasNoErrors()->assertRedirect('/home');
        $user->refresh();
        $this->assertFalse($user->is_new_user);
        $this->assertSame('budi@oremus.test', $user->email);
        $this->assertTrue(Hash::check('rahasia-baru', $user->password));
        $this->get('/home')->assertOk();
        $this->get('/account/setup')->assertRedirect('/home');

        $this->post('/logout');
        $this->login(self::NRK)->assertSessionHasErrors('NrkKry');
        $this->login('rahasia-baru')->assertRedirect('/home');
        $this->get('/home')->assertOk();
    }

    public function test_invalid_setup_keeps_user_flagged(): void
    {
        $user = $this->newUser();
        User::factory()->create(['email' => 'dipakai@oremus.test']);
        $this->actingAs($user);

        $cases = [
            [['email' => ''], 'email'],
            [['email' => 'dipakai@oremus.test'], 'email'],
            [['password' => self::NRK, 'password_confirmation' => self::NRK], 'password'],
            [['password' => 'pendek', 'password_confirmation' => 'pendek'], 'password'],
            [['password_confirmation' => 'beda-sekali'], 'password'],
        ];
        foreach ($cases as [$input, $field]) {
            $this->put('/account/setup', [...self::SETUP, ...$input])->assertSessionHasErrors($field);
        }
        $this->assertTrue($user->fresh()->is_new_user);
        $this->assertTrue(Hash::check(self::NRK, $user->fresh()->password));
    }

    public function test_sso_login_continues_to_application_after_setup(): void
    {
        $db = tempnam(sys_get_temp_dir(), 'nrk');
        try {
            (new \PDO("sqlite:{$db}"))->exec("create table users (nrk text); insert into users values ('".self::NRK."')");
            $app = Application::create(['name' => 'SISKA', 'code' => 'siskav2', 'is_active' => true]);
            $app->environments()->create([
                'environment' => 'production', 'base_url' => 'https://siska.test', 'secret_key' => 'rahasia', 'is_active' => true,
                'db_connection' => 'sqlite', 'db_host' => 'x', 'db_database' => $db,
            ]);
            $this->newUser();

            $this->get('/login?app=siskav2');
            $launch = $this->login(self::NRK)->headers->get('Location');
            $this->assertStringContainsString("/apps/{$app->id}/launch", $launch);
            $this->get($launch)->assertRedirect('/account/setup');

            $this->put('/account/setup', self::SETUP)->assertRedirect($launch);
            $url = $this->get($launch)->assertRedirect()->headers->get('Location');
            $this->assertStringStartsWith('https://siska.test/sso/callback?', $url);
            parse_str(parse_url($url, PHP_URL_QUERY), $query);
            $this->assertSame('budi@oremus.test', json_decode(base64_decode($query['data']), true)['email']);
        } finally {
            @unlink($db);
        }
    }

    public function test_admin_never_sees_setup(): void
    {
        $admin = User::create(['NrkKry' => self::NRK, 'name' => 'Admin', 'password' => self::NRK, 'is_admin' => true]);
        $this->assertFalse($admin->fresh()->is_new_user);

        // Walau flag-nya terlanjur true lewat impor langsung ke database
        DB::table('users')->where('id', $admin->id)->update(['is_new_user' => true]);
        $this->login(self::NRK)->assertRedirect('/home');
        $this->get('/home')->assertOk();
    }

    public function test_existing_set_up_user_is_unaffected(): void
    {
        User::factory()->create(['NrkKry' => self::NRK]);
        $this->login('password')->assertRedirect('/home');
        $this->get('/home')->assertOk();
    }

    public function test_migration_flags_everyone_except_admins(): void
    {
        $migration = require database_path('migrations/2026_12_20_000001_add_is_new_user_to_users_table.php');
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $migration->down();
        $migration->up();

        $this->assertFalse($admin->fresh()->is_new_user);
        $this->assertTrue($user->fresh()->is_new_user);
    }

    public function test_master_user_shows_and_updates_status(): void
    {
        $this->actingAs(User::factory()->create(['NrkKry' => '1', 'is_admin' => true]));
        $this->get('/users')->assertOk()->assertSee('User Baru')->assertDontSee('>Ya<', false)->assertDontSee('>Tidak<', false);

        $this->post('/users', ['NrkKry' => '2', 'name' => 'Budi', 'password' => 'rahasia', 'is_new_user' => '1'])->assertSessionHasNoErrors();
        $user = User::where('NrkKry', '2')->firstOrFail();
        $this->assertTrue($user->is_new_user);
        $this->get('/users')->assertSee('>Ya<', false);
        $this->get("/users/{$user->id}/edit")->assertOk()->assertSee('id="is_new_user" checked', false);

        $this->put("/users/{$user->id}", ['NrkKry' => '2', 'name' => 'Budi', 'is_new_user' => '0'])->assertSessionHasNoErrors();
        $this->assertFalse($user->fresh()->is_new_user);
        $this->get('/users')->assertSee('>Tidak<', false);
    }
}

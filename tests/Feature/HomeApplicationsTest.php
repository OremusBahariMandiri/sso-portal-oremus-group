<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\User;
use App\Models\UserApplicationAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeApplicationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function application(string $name, array $environments = ['production'], bool $active = true): Application
    {
        $app = Application::create(['name' => $name, 'code' => $name, 'is_active' => $active]);
        foreach ($environments as $env) {
            $app->environments()->create(['environment' => $env, 'base_url' => 'https://a.test', 'is_active' => true]);
        }

        return $app;
    }

    public function test_user_sees_every_active_application_but_can_only_open_granted_ones(): void
    {
        $granted = $this->application('Boleh');
        $denied = $this->application('Ditolak');
        $unchecked = $this->application('BelumDicek');
        $devOnly = $this->application('HanyaDev', ['development']);
        $this->application('Dimatikan', active: false);

        $user = User::factory()->create();
        foreach ([[$granted, true], [$denied, false], [$devOnly, true]] as [$app, $access]) {
            UserApplicationAccess::create(['user_id' => $user->id, 'application_id' => $app->id, 'has_access' => $access]);
        }

        $response = $this->actingAs($user)->get('/home')->assertOk()
            ->assertSee(['Boleh', 'Ditolak', 'BelumDicek', 'HanyaDev', '1 dari 4 aplikasi'])
            ->assertDontSee('Dimatikan')
            ->assertSee(route('apps.launch', $granted));
        $this->assertSame(3, substr_count($response->getContent(), 'Tidak Ada Akses'));
        foreach ([$denied, $unchecked, $devOnly] as $app) {
            $response->assertDontSee(route('apps.launch', $app));
            $this->get("/apps/{$app->id}/launch")->assertStatus($app->is($devOnly) ? 404 : 403);
        }
    }

    public function test_granted_applications_come_first_within_their_company(): void
    {
        $user = User::factory()->create();
        foreach (['1' => ['Aaa' => false, 'Ccc' => true, 'Bbb' => true], '2' => ['Ddd' => false, 'Eee' => true]] as $code => $apps) {
            $company = Company::create(['IdKode' => $code, 'NamaPrsh' => "PT Nomor {$code}"]);
            foreach ($apps as $name => $access) {
                $app = $this->application($name);
                $app->update(['company_id' => $company->id]);
                UserApplicationAccess::create(['user_id' => $user->id, 'application_id' => $app->id, 'has_access' => $access]);
            }
        }

        $this->actingAs($user)->get('/home')->assertOk()
            ->assertSeeInOrder([
                // Ringkasan lintas perusahaan: hanya yang bisa dibuka
                'Aplikasi Sesuai Akses Anda', '3 aplikasi', 'Bbb', 'PT Nomor 1', 'Ccc', 'PT Nomor 1', 'Eee', 'PT Nomor 2',
                // Panel per perusahaan tetap lengkap
                'PT Nomor 1', 'Bbb', 'Ccc', 'Aaa', 'PT Nomor 2', 'Eee', 'Ddd',
            ]);
        $mine = strstr(strstr($this->get('/home')->getContent(), 'is-mine'), '</section>', true);
        $this->assertStringNotContainsString('Aaa', $mine);
        $this->assertStringNotContainsString('Ddd', $mine);
    }

    public function test_user_without_any_access_sees_explanation(): void
    {
        $this->application('Ditolak');
        $this->actingAs(User::factory()->create())->get('/home')->assertOk()
            ->assertSee('Ditolak')->assertSee('NRK Anda belum terdaftar')->assertDontSee('Aplikasi Sesuai Akses Anda')->assertDontSee('Buka Aplikasi');
    }

    public function test_admin_can_open_every_configured_application(): void
    {
        $this->application('HanyaDev', ['development']);
        $this->application('Kosong', []);
        $response = $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/home')->assertOk()
            ->assertSee(['HanyaDev', 'launch/development', 'Kosong'])->assertDontSee('Aplikasi Sesuai Akses Anda');
        $this->assertSame(1, substr_count($response->getContent(), 'Tidak Ada Akses'));
    }
}

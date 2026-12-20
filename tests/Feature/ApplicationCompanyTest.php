<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Company;
use App\Models\User;
use App\Models\UserApplicationAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationCompanyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function application(string $name, ?Company $company): Application
    {
        $app = Application::create(['name' => $name, 'code' => $name, 'is_active' => true, 'company_id' => $company?->id]);
        $app->environments()->create(['environment' => 'production', 'base_url' => 'https://a.test', 'is_active' => true]);

        return $app;
    }

    public function test_dashboard_groups_applications_by_company(): void
    {
        $b = Company::create(['IdKode' => '2', 'NamaPrsh' => 'PT Beta']);
        $a = Company::create(['IdKode' => '10', 'NamaPrsh' => 'PT Alfa']);
        $apps = [$this->application('Umumku', null), $this->application('Zeta', $b), $this->application('Delta', $b), $this->application('Gamma', $a)];
        $order = ['PT Beta', 'Delta', 'Zeta', 'PT Alfa', 'Gamma', 'Lainnya', 'Umumku'];

        $this->actingAs(User::factory()->create(['NrkKry' => '1', 'is_admin' => true]))
            ->get('/home')->assertOk()->assertSee('login-port.svg')->assertSeeInOrder($order);

        foreach ([true, false] as $hasAccess) {
            $user = User::factory()->create(['NrkKry' => $hasAccess ? '2' : '3']);
            foreach ($apps as $app) {
                UserApplicationAccess::create(['user_id' => $user->id, 'application_id' => $app->id, 'has_access' => $hasAccess]);
            }
            $this->actingAs($user)->get('/home')->assertOk()->assertSee('login-port.svg')->assertSeeInOrder($order);
        }
    }

    public function test_no_company_heading_when_no_application_has_one(): void
    {
        $this->application('Umumku', null);
        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get('/home')->assertOk()->assertSee('Umumku')->assertDontSee('Lainnya');
    }

    public function test_admin_can_set_company_and_deleting_it_keeps_application(): void
    {
        $company = Company::create(['IdKode' => '1', 'NamaPrsh' => 'PT Beta']);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $payload = ['code' => 'x', 'name' => 'X', 'is_active' => '1', 'company_id' => $company->id,
            'environments' => ['production' => ['base_url' => 'https://x.test', 'is_active' => '1']]];

        $this->post('/applications', ['company_id' => 99] + $payload)->assertSessionHasErrors('company_id');
        $this->post('/applications', $payload)->assertSessionHasNoErrors();
        $app = Application::firstOrFail();
        $this->assertSame($company->id, $app->company_id);
        $this->get('/applications')->assertSee('PT Beta');
        $this->get("/applications/{$app->id}/edit")->assertSee("value=\"{$company->id}\" selected", false);

        $this->delete("/companies/{$company->id}");
        $this->assertNull($app->fresh()->company_id);
        $this->get('/home')->assertOk()->assertSee('X');
    }
}

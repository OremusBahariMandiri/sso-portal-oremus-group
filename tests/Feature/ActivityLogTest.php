<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\User;
use App\Models\UserApplicationAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function application(string $name = 'SISKA'): Application
    {
        $app = Application::create(['name' => $name, 'code' => $name, 'is_active' => true]);
        foreach (['production', 'development'] as $env) {
            $app->environments()->create(['environment' => $env, 'base_url' => "https://{$env}.test", 'secret_key' => 'x', 'is_active' => true]);
        }

        return $app;
    }

    private function log(array $data): ActivityLog
    {
        return (new ActivityLog)->forceFill($data + ['nrk' => '1', 'user_name' => 'Budi', 'activity' => 'login', 'created_at' => now()]);
    }

    public function test_login_launch_and_logout_are_recorded(): void
    {
        $app = $this->application();
        $user = User::factory()->create(['NrkKry' => '777', 'name' => 'Budi', 'is_admin' => true]);

        $this->post('/login', ['NrkKry' => '777', 'password' => 'salah']);
        $this->assertSame(0, ActivityLog::count());

        $this->post('/login', ['NrkKry' => '777', 'password' => 'password'])->assertRedirect('/home');
        $this->get("/apps/{$app->id}/launch")->assertRedirect();
        $this->get("/apps/{$app->id}/launch/development")->assertRedirect();
        $this->post('/logout');

        $this->assertSame(
            [['login', null, null], ['launch', 'SISKA', 'production'], ['launch', 'SISKA', 'development'], ['logout', null, null]],
            ActivityLog::orderBy('id')->get()->map(fn ($l) => [$l->activity, $l->application_name, $l->environment])->all()
        );
        $first = ActivityLog::first();
        $this->assertSame([$user->id, '777', 'Budi', '127.0.0.1'], [$first->user_id, $first->nrk, $first->user_name, $first->ip_address]);

        // Log tetap ada setelah user dan aplikasinya dihapus
        $user->delete();
        $app->delete();
        $this->assertSame(4, ActivityLog::whereNull('user_id')->where('nrk', '777')->count());
        $this->assertSame(2, ActivityLog::whereNull('application_id')->where('application_name', 'SISKA')->count());
    }

    public function test_denied_launch_is_not_recorded(): void
    {
        $app = $this->application();
        $user = User::factory()->create(['NrkKry' => '2']);
        UserApplicationAccess::create(['user_id' => $user->id, 'application_id' => $app->id, 'has_access' => false]);

        $this->actingAs($user)->get("/apps/{$app->id}/launch")->assertForbidden();
        $this->assertSame(0, ActivityLog::count());
    }

    public function test_missing_log_table_does_not_break_login_or_sso(): void
    {
        $app = $this->application();
        User::factory()->create(['NrkKry' => '777', 'is_admin' => true]);
        Schema::drop('a08_activity_logs');

        $this->post('/login', ['NrkKry' => '777', 'password' => 'password'])->assertRedirect('/home');
        $this->assertStringStartsWith('https://production.test', $this->get("/apps/{$app->id}/launch")->headers->get('Location'));
        $this->post('/logout')->assertRedirect();
        $this->assertGuest();
    }

    public function test_admin_can_filter_logs(): void
    {
        $siska = $this->application();
        // 20 Des 18:00 UTC = 21 Des 01:00 WIB
        $this->log(['nrk' => '111', 'user_name' => 'Andi Satu', 'created_at' => '2026-12-20 18:00:00'])->save();
        $this->log(['nrk' => '222', 'user_name' => 'Citra Dua', 'activity' => 'launch', 'application_id' => $siska->id, 'application_name' => 'SISKA', 'environment' => 'development', 'created_at' => '2026-12-20 10:00:00'])->save();

        $this->actingAs(User::factory()->create(['NrkKry' => '9', 'is_admin' => true]));
        $this->get('/activity-logs')->assertOk()->assertSeeInOrder(['Citra Dua', 'Buka Aplikasi', 'SISKA', 'Development', 'Andi Satu'])->assertSee('21/12/2026 01:00:00');

        $cases = [
            'search=111' => 'Andi Satu', 'search=Citra' => 'Citra Dua', 'activity=login' => 'Andi Satu',
            "application_id={$siska->id}" => 'Citra Dua', 'from=2026-12-21' => 'Andi Satu', 'to=2026-12-20' => 'Citra Dua',
        ];
        foreach ($cases as $query => $expected) {
            $this->get("/activity-logs?{$query}")->assertOk()->assertSee($expected)
                ->assertDontSee($expected === 'Andi Satu' ? 'Citra Dua' : 'Andi Satu');
        }
        $this->get('/activity-logs?from=kemarin')->assertSessionHasErrors('from');
    }

    public function test_only_admin_can_view_logs(): void
    {
        $this->get('/activity-logs')->assertRedirect('/login');
        $response = $this->actingAs(User::factory()->create())->get('/activity-logs');
        $this->assertNotSame(200, $response->status());
    }
}

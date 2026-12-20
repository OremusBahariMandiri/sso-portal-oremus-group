<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private const CHANGE = ['current_password' => 'password', 'password' => 'rahasia-baru', 'password_confirmation' => 'rahasia-baru'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_user_can_open_profile_from_menu_and_change_password(): void
    {
        $user = User::factory()->create(['NrkKry' => '1234567890', 'name' => 'Budi', 'email' => 'budi@oremus.test']);
        $this->actingAs($user);
        $this->get('/home')->assertOk()->assertSee(route('profile.show'));
        $this->get('/profile')->assertOk()->assertSee('1234567890')->assertSee('budi@oremus.test')
            ->assertSeeInOrder([route('home'), 'Kembali ke Dashboard']);

        $this->put('/profile/password', self::CHANGE)->assertSessionHasNoErrors()->assertRedirect('/profile');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout');

        $this->post('/login', ['NrkKry' => '1234567890', 'password' => 'password'])->assertSessionHasErrors('NrkKry');
        $this->post('/login', ['NrkKry' => '1234567890', 'password' => 'rahasia-baru'])->assertRedirect('/home');
    }

    public function test_invalid_password_change_is_rejected(): void
    {
        $user = User::factory()->create(['NrkKry' => '1234567890']);
        $this->actingAs($user);

        $cases = [
            [['current_password' => 'salah'], 'current_password'],
            [['current_password' => ''], 'current_password'],
            [['password' => 'pendek', 'password_confirmation' => 'pendek'], 'password'],
            [['password_confirmation' => 'beda-sekali'], 'password'],
            [['password' => '1234567890', 'password_confirmation' => '1234567890'], 'password'],
            [['password' => 'password', 'password_confirmation' => 'password'], 'password'],
        ];
        foreach ($cases as [$input, $field]) {
            $this->put('/profile/password', [...self::CHANGE, ...$input])->assertSessionHasErrors($field);
        }
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
        // Menebak password saat ini dibatasi 6 kali per menit
        $this->put('/profile/password', self::CHANGE)->assertTooManyRequests();
    }

    public function test_guest_and_new_user_cannot_open_profile(): void
    {
        $this->get('/profile')->assertRedirect('/login');
        $this->actingAs(User::factory()->newUser()->create());
        $this->get('/profile')->assertRedirect('/account/setup');
        $this->get('/account/setup')->assertOk()->assertDontSee(route('profile.show'));
    }

    public function test_admin_can_open_profile(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get('/profile')->assertOk();
    }
}

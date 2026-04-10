<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed roles
        $this->artisan('db:seed', ['--class' => 'RoleSeeder']);
        $this->artisan('db:seed', ['--class' => 'PermissionSeeder']);
    }

    /** @test */
    public function it_can_login_with_email(): void
    {
        $user = User::factory()->create([
            'email' => 'test@gumpla.web.id',
            'username' => 'testuser',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
        $user->assignRole('Super Admin');

        $response = $this->post('/admin/login', [
            'login' => 'test@gumpla.web.id',
            'password' => 'password',
        ]);

        $response->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function it_can_login_with_username(): void
    {
        $user = User::factory()->create([
            'email' => 'user2@gumpla.web.id',
            'username' => 'userdua',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
        $user->assignRole('Super Admin');

        $response = $this->post('/admin/login', [
            'login' => 'userdua',
            'password' => 'password',
        ]);

        $response->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function it_rejects_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'wrongpass@gumpla.web.id',
            'username' => 'wrongpass',
            'password' => bcrypt('correct_password'),
            'is_active' => true,
        ]);

        $response = $this->post('/admin/login', [
            'login' => 'wrongpass',
            'password' => 'wrong_password',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }
}

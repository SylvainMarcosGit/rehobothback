<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_with_correct_password_returns_token(): void
    {
        $response = $this->postJson('/api/auth/login', [
            'password' => config('admin.password'),
        ]);

        $response->assertOk()
            ->assertJsonStructure(['token', 'user' => ['name', 'email']]);

        $this->assertDatabaseHas('users', ['email' => 'admin@rehoboth.local']);
    }

    public function test_login_with_wrong_password_is_rejected(): void
    {
        $this->postJson('/api/auth/login', ['password' => 'mauvais'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('password');
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/auth/login', ['password' => 'mauvais']);
        }

        $this->postJson('/api/auth/login', ['password' => 'mauvais'])
            ->assertStatus(429);
    }

    public function test_protected_route_requires_authentication(): void
    {
        $this->getJson('/api/admin/dashboard')->assertStatus(401);
    }

    public function test_authenticated_admin_can_access_dashboard(): void
    {
        $user = User::create([
            'name' => 'Admin', 'email' => 'admin@rehoboth.local', 'password' => 'secret-pass',
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'totals' => ['registrations', 'videos', 'publications', 'badges'],
                'registrationsByFormation',
                'registrationsOverTime',
                'topVideos',
                'recentRegistrations',
            ]);
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class AuthenticationTest extends TestCase
{
    public function test_login_with_valid_credentials(): void
    {
        $user = User::where('email', 'admin@fdss.local')->first();

        $response = $this->postJson('/login', [
            'email' => 'admin@fdss.local',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.role', 'admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_with_invalid_password(): void
    {
        $response = $this->postJson('/login', [
            'email' => 'admin@fdss.local',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Email atau password salah');
    }

    public function test_login_with_nonexistent_email(): void
    {
        $response = $this->postJson('/login', [
            'email' => 'notexist@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_login_with_inactive_user(): void
    {
        $response = $this->postJson('/login', [
            'email' => 'kepala2@desa.local',
            'password' => 'password123',
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Your account has been deactivated');
    }

    public function test_logout(): void
    {
        $this->actingAs(User::where('email', 'admin@fdss.local')->first());

        $response = $this->postJson('/logout');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Logout berhasil');

        $this->assertGuest();
    }

    public function test_get_current_user(): void
    {
        $user = User::where('email', 'admin@fdss.local')->first();
        $this->actingAs($user);

        $response = $this->getJson('/me');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.email', 'admin@fdss.local')
            ->assertJsonPath('data.role', 'admin');
    }

    public function test_get_current_user_without_auth(): void
    {
        $response = $this->getJson('/me');

        $response->assertStatus(401)
            ->assertJsonPath('success', false);
    }

    public function test_admin_can_access_linguistic_scales(): void
    {
        $admin = User::where('email', 'admin@fdss.local')->first();
        $this->actingAs($admin);

        $response = $this->getJson('/linguistic-scales');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_kepala_desa_cannot_access_linguistic_scales(): void
    {
        $kepala = User::where('email', 'kepala@desa.local')->first();
        $this->actingAs($kepala);

        $response = $this->getJson('/linguistic-scales');

        $response->assertStatus(403)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Forbidden - Admin access required');
    }

    public function test_admin_can_access_assessments(): void
    {
        $admin = User::where('email', 'admin@fdss.local')->first();
        $this->actingAs($admin);

        $response = $this->getJson('/assessments');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_kepala_desa_can_access_assessments(): void
    {
        $kepala = User::where('email', 'kepala@desa.local')->first();
        $this->actingAs($kepala);

        $response = $this->getJson('/assessments');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_admin_can_create_user(): void
    {
        $admin = User::where('email', 'admin@fdss.local')->first();
        $this->actingAs($admin);

        $response = $this->postJson('/register', [
            'name' => 'Kepala Desa Baru',
            'email' => 'kepala_baru@desa.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'kepala_desa',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.role', 'kepala_desa');

        $this->assertDatabaseHas('users', [
            'email' => 'kepala_baru@desa.local',
            'role' => 'kepala_desa',
        ]);
    }

    public function test_kepala_desa_cannot_create_user(): void
    {
        $kepala = User::where('email', 'kepala@desa.local')->first();
        $this->actingAs($kepala);

        $response = $this->postJson('/register', [
            'name' => 'New User',
            'email' => 'new@user.local',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'kepala_desa',
        ]);

        $response->assertStatus(403)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Forbidden - Admin access required');
    }

    public function test_inactive_user_cannot_access_protected_routes(): void
    {
        $inactive = User::where('email', 'kepala2@desa.local')->first();
        $inactive->update(['is_active' => false]);
        $this->actingAs($inactive);

        $response = $this->getJson('/assessments');

        $response->assertStatus(403)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Forbidden - Your account is not active');
    }

    public function test_unauthenticated_user_cannot_access_protected_routes(): void
    {
        $response = $this->getJson('/assessments');

        $response->assertStatus(401)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Unauthorized - Please login first');
    }

    public function test_validate_login_required_fields(): void
    {
        $response = $this->postJson('/login', [
            'email' => '',
            'password' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_validate_register_required_fields(): void
    {
        $admin = User::where('email', 'admin@fdss.local')->first();
        $this->actingAs($admin);

        $response = $this->postJson('/register', [
            'name' => '',
            'email' => '',
            'password' => '',
            'role' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password', 'role']);
    }

    public function test_validate_register_unique_email(): void
    {
        $admin = User::where('email', 'admin@fdss.local')->first();
        $this->actingAs($admin);

        $response = $this->postJson('/register', [
            'name' => 'Duplicate User',
            'email' => 'kepala@desa.local', // Already exists
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'kepala_desa',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }
}

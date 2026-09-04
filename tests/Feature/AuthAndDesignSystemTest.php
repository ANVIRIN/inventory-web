<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Tests\TestCase;

class AuthAndDesignSystemTest extends TestCase
{
    public function test_login_page_renders_successfully_with_diskominfo_branding(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('SI-TIK INVENTORY');
        $response->assertSee('Diskominfo Kabupaten Sidoarjo');
        $response->assertSee('Email Kedinasan');
    }

    public function test_login_validates_required_fields(): void
    {
        $response = $this->from('/login')->post('/login', []);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'superadmin@sidoarjokab.go.id',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_super_admin_can_login_and_activity_is_logged(): void
    {
        $user = User::where('email', 'superadmin@sidoarjokab.go.id')->first();
        $this->assertNotNull($user);

        $response = $this->post('/login', [
            'email' => 'superadmin@sidoarjokab.go.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        // Verify activity log recorded
        $log = ActivityLog::where('user_id', $user->id)
            ->where('action', 'LOGIN')
            ->latest()
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals('auth', $log->module);
    }

    public function test_authenticated_user_can_access_dashboard_with_design_system(): void
    {
        $user = User::where('email', 'superadmin@sidoarjokab.go.id')->first();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Ringkasan Inventaris TIK');
        $response->assertSee('Total Perangkat TIK');
        $response->assertSee('MikroTik Cloud Core Router');
        $response->assertSee('Pratama Wicaksono, M.Kom');
        $response->assertSee('Design System Showcase');
    }

    public function test_deactivated_user_cannot_login(): void
    {
        $user = User::where('email', 'admin.jaringan@sidoarjokab.go.id')->first();
        $user->update(['is_active' => false]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin.jaringan@sidoarjokab.go.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();

        // Restore active status
        $user->update(['is_active' => true]);
    }

    public function test_role_middleware_restricts_access(): void
    {
        $admin = User::where('email', 'admin.jaringan@sidoarjokab.go.id')->first();
        $superAdmin = User::where('email', 'superadmin@sidoarjokab.go.id')->first();

        // Admin cannot access super_admin settings
        $response = $this->actingAs($admin)->get('/settings');
        $response->assertStatus(403);

        // Super Admin can access settings
        $response = $this->actingAs($superAdmin)->get('/settings');
        $response->assertStatus(200);
    }

    public function test_user_can_logout_and_activity_is_logged(): void
    {
        $user = User::where('email', 'superadmin@sidoarjokab.go.id')->first();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();

        $log = ActivityLog::where('user_id', $user->id)
            ->where('action', 'LOGOUT')
            ->latest()
            ->first();

        $this->assertNotNull($log);
    }
}
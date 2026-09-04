<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementAndSecurityTest extends TestCase
{
    use DatabaseTransactions;

    protected User $superAdmin;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::where('email', 'superadmin@sidoarjokab.go.id')->firstOrFail();
        $this->admin = User::where('email', 'admin.jaringan@sidoarjokab.go.id')->firstOrFail();
    }

    public function test_super_admin_can_access_user_management_index(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('users.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Pengguna & Hak Akses', false);
        $response->assertSee('Daftar Akun Pengguna Terdaftar');
        $response->assertSee($this->superAdmin->name);
        $response->assertSee($this->admin->name);
    }

    public function test_admin_cannot_access_user_management_and_gets_403(): void
    {
        $response = $this->actingAs($this->admin)->get(route('users.index'));

        $response->assertStatus(403);
        $response->assertSee('403');
        $response->assertSee('Akses Dibatasi Sistem');
    }

    public function test_super_admin_can_create_new_admin_user(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('users.store'), [
            'name' => 'Budi Setiawan, S.Kom',
            'email' => 'budi.setiawan@sidoarjokab.go.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $user = User::where('email', 'budi.setiawan@sidoarjokab.go.id')->first();
        $this->assertNotNull($user);
        $this->assertEquals('Budi Setiawan, S.Kom', $user->name);
        $this->assertEquals('admin', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('password123', $user->password));

        // Verify activity log recorded
        $log = ActivityLog::where('action', 'CREATE')
            ->where('module', 'user')
            ->latest('id')
            ->first();
        $this->assertNotNull($log);
        $this->assertStringContainsString('Budi Setiawan', $log->description);
    }

    public function test_create_user_validates_required_fields_and_email_unique(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('users.store'), [
            'name' => '',
            'email' => 'superadmin@sidoarjokab.go.id', // Duplicate email
            'password' => '123', // Too short
            'password_confirmation' => '456', // Mismatched
            'role' => 'invalid_role',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password', 'role']);
    }

    public function test_super_admin_can_update_user_and_reset_password(): void
    {
        $testUser = User::create([
            'name' => 'Original Name',
            'email' => 'original@sidoarjokab.go.id',
            'password' => Hash::make('oldpassword'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->put(route('users.update', $testUser), [
            'name' => 'Updated Name',
            'email' => 'updated@sidoarjokab.go.id',
            'role' => 'admin',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $testUser->refresh();
        $this->assertEquals('Updated Name', $testUser->name);
        $this->assertEquals('updated@sidoarjokab.go.id', $testUser->email);
        $this->assertTrue(Hash::check('newpassword123', $testUser->password));
    }

    public function test_super_admin_cannot_delete_own_account(): void
    {
        $response = $this->actingAs($this->superAdmin)->delete(route('users.destroy', $this->superAdmin));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('error');

        $this->assertNotNull(User::find($this->superAdmin->id));
    }

    public function test_super_admin_can_delete_other_admin_user(): void
    {
        $tempUser = User::create([
            'name' => 'Admin To Delete',
            'email' => 'delete.me@sidoarjokab.go.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->superAdmin)->delete(route('users.destroy', $tempUser));

        $response->assertRedirect(route('users.index'));

        // Verify either deleted or deactivated
        $check = User::find($tempUser->id);
        $this->assertTrue($check === null || $check->is_active === false);
    }

    public function test_super_admin_cannot_deactivate_own_account(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('users.toggle-status', $this->superAdmin));

        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('error');

        $this->superAdmin->refresh();
        $this->assertTrue($this->superAdmin->is_active);
    }

    public function test_super_admin_can_toggle_other_user_status(): void
    {
        $tempUser = User::create([
            'name' => 'Toggle User',
            'email' => 'toggle.user@sidoarjokab.go.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Toggle to inactive
        $response = $this->actingAs($this->superAdmin)->post(route('users.toggle-status', $tempUser));
        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('success');

        $tempUser->refresh();
        $this->assertFalse($tempUser->is_active);

        // Toggle back to active
        $response = $this->actingAs($this->superAdmin)->post(route('users.toggle-status', $tempUser));
        $tempUser->refresh();
        $this->assertTrue($tempUser->is_active);
    }

    public function test_super_admin_can_access_and_update_settings(): void
    {
        // 1. Can view settings
        $response = $this->actingAs($this->superAdmin)->get(route('settings.index'));
        $response->assertStatus(200);
        $response->assertSee('Pengaturan Sistem & Parameter Instansi', false);
        $response->assertSee('Dinas Komunikasi dan Informatika Kabupaten Sidoarjo');

        // 2. Can update settings
        $response = $this->actingAs($this->superAdmin)->put(route('settings.update'), [
            'app_name' => 'SI-TIK INVENTORY V2',
            'agency_name' => 'Dinas Komunikasi dan Informatika Kabupaten Sidoarjo',
            'division_name' => 'Bidang Tata Kelola Informatika dan Komunikasi (TIK)',
            'office_address' => 'Jl. Diponegoro No. 139 Sidoarjo',
            'contact_email' => 'diskominfo@sidoarjokab.go.id',
            'contact_phone' => '(031) 8941121',
            'low_stock_threshold' => '3',
            'max_borrow_days' => '21',
            'default_item_unit' => 'unit',
            'currency_symbol' => 'Rp',
            'report_footer_text' => 'Diskominfo Pemkab Sidoarjo Official',
        ]);

        $response->assertRedirect(route('settings.index'));
        $response->assertSessionHas('success');

        $this->assertEquals('SI-TIK INVENTORY V2', SystemSetting::get('app_name'));
        $this->assertEquals('3', SystemSetting::get('low_stock_threshold'));
        $this->assertEquals('21', SystemSetting::get('max_borrow_days'));
    }

    public function test_admin_cannot_access_settings(): void
    {
        $response = $this->actingAs($this->admin)->get(route('settings.index'));

        $response->assertStatus(403);
    }

    public function test_authenticated_user_can_view_activity_logs_and_filter(): void
    {
        $response = $this->actingAs($this->admin)->get(route('activity-logs.index'));

        $response->assertStatus(200);
        $response->assertSee('Log Aktivitas & Audit Keamanan', false);
        $response->assertSee('Daftar Rekaman Jejak Audit Sistem');

        // Test filtering by module
        $filterResponse = $this->actingAs($this->admin)->get(route('activity-logs.index', ['module' => 'auth']));
        $filterResponse->assertStatus(200);
    }

    public function test_custom_404_error_view_renders_properly(): void
    {
        $response = $this->actingAs($this->admin)->get('/route-that-definitely-does-not-exist-404');

        $response->assertStatus(404);
        $response->assertSee('404');
        $response->assertSee('Halaman / Data Tidak Ditemukan');
    }
}

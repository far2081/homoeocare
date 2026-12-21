<?php

namespace Tests\Feature;

use App\Livewire\AdminLogin;
use App\Models\Doctor;
use App\Models\User;
use Database\Seeders\HomeocareSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_credentials_and_autofill_are_hidden_and_disabled_outside_local(): void
    {
        app()->detectEnvironment(fn () => 'production');

        $this->get('/admin/login')
            ->assertOk()
            ->assertDontSee('password123')
            ->assertDontSee('Auto-fill');

        Livewire::test(AdminLogin::class)
            ->call('fillDemoCredentials')
            ->assertSet('email', '')
            ->assertSet('password', '');
    }

    public function test_unauthenticated_user_is_redirected_from_admin_route(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_is_blocked_from_admin_route(): void
    {
        $doctorUser = User::create([
            'name' => 'Doctor User',
            'email' => 'doc@example.pk',
            'password' => Hash::make('secret1234'),
            'role' => 'doctor',
        ]);

        $this->actingAs($doctorUser)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_user_can_access_admin_route(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'real-admin@homeocare.pk',
            'password' => Hash::make('StrongPass!123'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('HOMEOCARE Admin Dashboard');
    }

    public function test_admin_login_is_rate_limited_and_uses_generic_error_message(): void
    {
        $component = Livewire::test(AdminLogin::class)
            ->set('email', 'unknown@homeocare.pk')
            ->set('password', 'wrong-pass');

        for ($i = 0; $i < 5; $i++) {
            $component->call('login')
                ->assertSet('errorMessage', 'Invalid credentials or insufficient permissions.');
        }

        $component->call('login');
        $this->assertStringContainsString('Too many login attempts', $component->get('errorMessage'));
    }

    public function test_demo_seeder_does_not_run_in_production(): void
    {
        app()->detectEnvironment(fn () => 'production');

        $this->artisan('db:seed', ['--class' => HomeocareSeeder::class, '--force' => true]);

        $this->assertDatabaseMissing('users', ['email' => 'admin@homeocare.pk']);
        $this->assertSame(0, Doctor::count());
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BaselineTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_loads(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
    }

    public function test_super_admin_can_access_dashboard(): void
    {
        // Setup Super Admin
        $role = Role::create(['name' => 'super-admin']);
        $user = User::factory()->create();
        $user->assignRole($role);

        $response = $this->actingAs($user)->get('/admin');

        $response->assertStatus(200);
    }

    public function test_regular_user_cannot_access_dashboard_without_permission(): void
    {
        // Setup Regular User
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/admin');

        // Filament usually redirects to login or shows 403
        $response->assertStatus(403);
    }
}

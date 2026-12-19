<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_access_admin_but_not_cashier_dashboard(): void
    {
        $admin = $this->staff(UserRole::Admin);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/cashier/dashboard')
            ->assertForbidden();
    }

    public function test_cashier_can_access_cashier_but_not_admin_dashboard(): void
    {
        $cashier = $this->staff(UserRole::Cashier);

        $this->actingAs($cashier)
            ->get('/cashier/dashboard')
            ->assertOk();

        $this->actingAs($cashier)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_inactive_user_is_blocked_from_dashboard(): void
    {
        $inactive = $this->staff(UserRole::Admin, UserStatus::Inactive);

        $this->actingAs($inactive)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    private function staff(UserRole $role, UserStatus $status = UserStatus::Active): User
    {
        return User::create([
            'name' => 'Test '.uniqid(),
            'email' => 'test-'.uniqid().'@example.test',
            'password' => bcrypt('password'),
            'role' => $role,
            'status' => $status,
        ]);
    }
}

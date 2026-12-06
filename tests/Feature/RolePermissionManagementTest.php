<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WarehouseMasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RolePermissionManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            WarehouseMasterSeeder::class,
            UserSeeder::class,
        ]);
    }

    #[Test]
    public function super_admin_can_update_role_permissions_and_it_logs_activity(): void
    {
        $superAdmin = User::query()->where('email', 'superadmin@wms.test')->firstOrFail();
        $operatorRole = Role::query()->where('name', RoleName::WAREHOUSE_OPERATOR->value)->firstOrFail();

        $this->actingAs($superAdmin)
            ->put("/master/roles/{$operatorRole->id}/permissions", [
                'permissions' => ['warehouse.view', 'putaway.execute', 'picking.execute'],
            ])
            ->assertRedirect('/master/roles');

        $operatorRole->refresh();
        $this->assertTrue($operatorRole->hasPermissionTo('putaway.execute'));
        $this->assertFalse($operatorRole->hasPermissionTo('transfer.execute'));

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => Role::class,
            'subject_id' => $operatorRole->id,
            'causer_id' => $superAdmin->id,
        ]);
    }

    #[Test]
    public function super_admin_cannot_remove_core_user_management_permissions_from_self_role(): void
    {
        $superAdmin = User::query()->where('email', 'superadmin@wms.test')->firstOrFail();
        $superAdminRole = Role::query()->where('name', RoleName::SUPER_ADMIN->value)->firstOrFail();

        $this->actingAs($superAdmin)
            ->put("/master/roles/{$superAdminRole->id}/permissions", [
                'permissions' => ['warehouse.view'],
            ])
            ->assertRedirect();

        $this->assertTrue($superAdminRole->fresh()->hasPermissionTo('user.update'));
    }

    #[Test]
    public function non_super_admin_cannot_modify_role_permissions(): void
    {
        $manager = User::query()->where('email', 'manager@wms.test')->firstOrFail();
        $operatorRole = Role::query()->where('name', RoleName::WAREHOUSE_OPERATOR->value)->firstOrFail();

        $this->actingAs($manager)
            ->put("/master/roles/{$operatorRole->id}/permissions", [
                'permissions' => ['warehouse.view'],
            ])
            ->assertStatus(403);
    }
}

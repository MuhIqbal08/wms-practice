<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AdjustmentReason;
use App\Enums\AdjustmentStatus;
use App\Enums\RotationMethod;
use App\Models\StockAdjustment;
use App\Models\User;
use App\Models\Warehouse;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WarehouseMasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AuthDashboardAndMasterTest extends TestCase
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
    public function guests_are_redirected_to_login_and_can_authenticate(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');

        $response = $this->post('/login', [
            'email' => 'manager@wms.test',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->get('/dashboard')->assertStatus(200);
    }

    #[Test]
    public function inactive_users_are_logged_out_and_blocked(): void
    {
        $manager = User::query()->where('email', 'manager@wms.test')->firstOrFail();
        $manager->update(['is_active' => false]);

        $this->actingAs($manager)
            ->get('/dashboard')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    #[Test]
    public function warehouse_switcher_enforces_user_warehouse_access(): void
    {
        $inboundAdmin = User::query()->where('email', 'inbound@wms.test')->firstOrFail();
        $surabaya = Warehouse::query()->where('code', 'WH-SBY-01')->firstOrFail();
        $jakarta = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();

        $this->actingAs($inboundAdmin)
            ->post('/warehouse/switch', ['warehouse_id' => $jakarta->id])
            ->assertRedirect();

        $this->actingAs($inboundAdmin)
            ->post('/warehouse/switch', ['warehouse_id' => $surabaya->id])
            ->assertStatus(403);
    }

    #[Test]
    public function manager_and_super_admin_can_access_and_create_master_data(): void
    {
        $superAdmin = User::query()->where('email', 'superadmin@wms.test')->firstOrFail();

        $this->actingAs($superAdmin)->get('/master/warehouses')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/master/products')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/master/suppliers')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/master/customers')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/master/users')->assertStatus(200);
        $this->actingAs($superAdmin)->get('/master/roles')->assertStatus(200);

        $this->actingAs($superAdmin)
            ->post('/master/products', [
                'sku' => 'TEST-SKU-999',
                'name' => 'Test Product 999',
                'base_uom' => 'PCS',
                'rotation_method' => RotationMethod::FEFO->value,
                'uoms' => [
                    ['uom_name' => 'BOX', 'conversion_factor' => 12],
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('products', ['sku' => 'TEST-SKU-999']);
        $this->assertDatabaseHas('product_uoms', ['uom_name' => 'BOX', 'conversion_factor' => 12]);
    }

    #[Test]
    public function operator_cannot_create_products_or_warehouses(): void
    {
        $operator = User::query()->where('email', 'operator@wms.test')->firstOrFail();

        $this->actingAs($operator)
            ->post('/master/products', [
                'sku' => 'UNAUTH-001',
                'name' => 'Unauthorized',
                'base_uom' => 'PCS',
                'rotation_method' => RotationMethod::FIFO->value,
            ])
            ->assertStatus(403);

        $this->actingAs($operator)
            ->post('/master/warehouses', [
                'code' => 'WH-TEST',
                'name' => 'Unauthorized Warehouse',
            ])
            ->assertStatus(403);
    }

    #[Test]
    public function stock_adjustment_policy_enforces_segregation_of_duties(): void
    {
        $manager = User::query()->where('email', 'manager@wms.test')->firstOrFail();
        $ic = User::query()->where('email', 'ic@wms.test')->firstOrFail();
        $warehouse = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();

        // Even if the manager created the adjustment, they CANNOT approve their own request.
        $selfAdjustment = StockAdjustment::query()->create([
            'adjustment_number' => 'ADJ-TEST-0001',
            'warehouse_id' => $warehouse->id,
            'reason_code' => AdjustmentReason::DAMAGED,
            'notes' => 'Self-created test',
            'status' => AdjustmentStatus::PENDING_APPROVAL,
            'requested_by' => $manager->id,
        ]);

        $this->assertFalse($manager->can('approve', $selfAdjustment));

        // Adjustment created by Inventory Controller CAN be approved by Manager, NOT by IC.
        $icAdjustment = StockAdjustment::query()->create([
            'adjustment_number' => 'ADJ-TEST-0002',
            'warehouse_id' => $warehouse->id,
            'reason_code' => AdjustmentReason::OPNAME_VARIANCE,
            'notes' => 'IC-created test',
            'status' => AdjustmentStatus::PENDING_APPROVAL,
            'requested_by' => $ic->id,
        ]);

        $this->assertFalse($ic->can('approve', $icAdjustment));
        $this->assertTrue($manager->can('approve', $icAdjustment));
    }
}

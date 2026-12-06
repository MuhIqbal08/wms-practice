<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AdjustmentReason;
use App\Enums\AdjustmentStatus;
use App\Enums\InboundStatus;
use App\Enums\OutboundStatus;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\StockAdjustment;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WarehouseMasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RbacAndWarehouseScopingTest extends TestCase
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
    public function operator_assigned_to_warehouse_a_is_denied_access_to_warehouse_b_resources(): void
    {
        $operator = User::query()->where('email', 'operator@wms.test')->firstOrFail();
        $warehouseA = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();
        $warehouseB = Warehouse::query()->where('code', 'WH-SBY-01')->firstOrFail();
        $supplier = Supplier::query()->firstOrFail();

        $poInB = PurchaseOrder::query()->create([
            'po_number' => 'PO-SBY-9999',
            'warehouse_id' => $warehouseB->id,
            'supplier_id' => $supplier->id,
            'status' => InboundStatus::SCHEDULED->value,
            'created_by' => $operator->id,
        ]);

        $soInB = SalesOrder::query()->create([
            'so_number' => 'SO-SBY-9999',
            'warehouse_id' => $warehouseB->id,
            'customer_name' => 'RS Surabaya',
            'shipping_address' => 'Surabaya',
            'requested_ship_date' => now()->addDay()->toDateString(),
            'status' => OutboundStatus::DRAFT,
            'created_by' => $operator->id,
        ]);

        $this->actingAs($operator)
            ->withSession(['current_warehouse_id' => $warehouseA->id])
            ->get("/master/warehouses/{$warehouseB->id}")
            ->assertStatus(403);

        $this->actingAs($operator)
            ->withSession(['current_warehouse_id' => $warehouseA->id])
            ->post('/warehouse/switch', ['warehouse_id' => $warehouseB->id])
            ->assertStatus(403);

        $this->actingAs($operator)
            ->withSession(['current_warehouse_id' => $warehouseA->id])
            ->get("/inbound/po/{$poInB->id}")
            ->assertStatus(403);

        $this->actingAs($operator)
            ->withSession(['current_warehouse_id' => $warehouseA->id])
            ->get("/outbound/orders/{$soInB->id}")
            ->assertStatus(403);
    }

    #[Test]
    public function operator_cannot_approve_stock_adjustment(): void
    {
        $operator = User::query()->where('email', 'operator@wms.test')->firstOrFail();
        $ic = User::query()->where('email', 'ic@wms.test')->firstOrFail();
        $warehouseA = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();

        $adjustment = StockAdjustment::query()->create([
            'adjustment_number' => 'ADJ-RBAC-0001',
            'warehouse_id' => $warehouseA->id,
            'reason_code' => AdjustmentReason::LOST,
            'notes' => 'Missing stock',
            'status' => AdjustmentStatus::PENDING_APPROVAL,
            'requested_by' => $ic->id,
        ]);

        $this->actingAs($operator)
            ->withSession(['current_warehouse_id' => $warehouseA->id])
            ->post("/inventory/adjustments/{$adjustment->id}/approve")
            ->assertStatus(403);
    }
}

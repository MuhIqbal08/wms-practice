<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\MovementType;
use App\Enums\OutboundStatus;
use App\Enums\PickListStatus;
use App\Models\Customer;
use App\Models\DeliveryOrder;
use App\Models\InventoryBalance;
use App\Models\PickList;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\User;
use App\Models\Warehouse;
use Database\Seeders\DummyInventorySeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WarehouseMasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class OutboundFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            WarehouseMasterSeeder::class,
            UserSeeder::class,
            DummyInventorySeeder::class,
        ]);
    }

    #[Test]
    public function full_outbound_flow_fefo_allocation_picking_packing_and_dispatch(): void
    {
        $outboundAdmin = User::query()->where('email', 'outbound@wms.test')->firstOrFail();
        $operator = User::query()->where('email', 'operator@wms.test')->firstOrFail();
        $warehouse = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();
        $customer = Customer::query()->firstOrFail();

        // FEFO product with 2 batches seeded (LOT-A expires in 2 months, LOT-B in 14 months)
        $product = Product::query()->where('sku', 'MED-PARA-500')->firstOrFail();
        $earliestBatch = $product->batches()->orderBy('expiry_date')->firstOrFail();

        $balance = InventoryBalance::query()
            ->where('warehouse_id', $warehouse->id)
            ->where('product_id', $product->id)
            ->where('batch_id', $earliestBatch->id)
            ->firstOrFail();

        $initialOnHand = (float) $balance->qty_on_hand;

        // 1. Outbound Admin creates SO -> auto-allocates earliest-expiring batch (FEFO)
        $this->actingAs($outboundAdmin)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->post('/outbound/orders', [
                'customer_id' => $customer->id,
                'shipping_address' => 'Jl. Diponegoro No. 71, Jakarta',
                'requested_ship_date' => now()->addDay()->toDateString(),
                'items' => [
                    ['product_id' => $product->id, 'requested_qty' => 40],
                ],
            ])
            ->assertRedirect();

        $salesOrder = SalesOrder::query()->latest('id')->firstOrFail();
        $this->assertSame(OutboundStatus::ALLOCATED, $salesOrder->status);

        $balance->refresh();
        $this->assertSame(40.0, (float) $balance->qty_allocated);

        $pickList = PickList::query()->where('sales_order_id', $salesOrder->id)->firstOrFail();
        $pickItem = $pickList->items()->firstOrFail();
        $this->assertSame($earliestBatch->id, $pickItem->batch_id);

        // 2. Operator confirms pick item
        $this->actingAs($operator)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->post("/outbound/picking/{$pickList->id}/confirm", [
                'pick_list_item_id' => $pickItem->id,
                'qty_picked' => 40,
            ])
            ->assertRedirect();

        $pickList->refresh();
        $salesOrder->refresh();
        $this->assertSame(PickListStatus::COMPLETED, $pickList->status);
        $this->assertSame(OutboundStatus::PICKED, $salesOrder->status);

        // 3. Operator packs order -> generates Delivery Order
        $this->actingAs($operator)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->post("/outbound/packing/{$salesOrder->id}/pack", [
                'courier_name' => 'JNE Cargo',
                'tracking_number' => 'JNE-TEST-001',
            ])
            ->assertRedirect();

        $salesOrder->refresh();
        $this->assertSame(OutboundStatus::PACKED, $salesOrder->status);

        $do = DeliveryOrder::query()->where('sales_order_id', $salesOrder->id)->firstOrFail();

        // Printable Surat Jalan works
        $this->actingAs($outboundAdmin)
            ->get("/outbound/shipping/{$do->id}/surat-jalan")
            ->assertStatus(200);

        // 4. Outbound Admin dispatches -> permanently deducts qty_on_hand & releases qty_allocated
        $this->actingAs($outboundAdmin)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->post("/outbound/shipping/{$do->id}/dispatch", [
                'courier_name' => 'JNE Cargo',
                'tracking_number' => 'JNE-TEST-001',
            ])
            ->assertRedirect();

        $salesOrder->refresh();
        $do->refresh();
        $balance->refresh();

        $this->assertSame(OutboundStatus::SHIPPED, $salesOrder->status);
        $this->assertSame('SHIPPED', $do->status);
        $this->assertSame(0.0, (float) $balance->qty_allocated);
        $this->assertSame($initialOnHand - 40.0, (float) $balance->qty_on_hand);

        $this->assertDatabaseHas('stock_movements', [
            'warehouse_id' => $warehouse->id,
            'product_id' => $product->id,
            'batch_id' => $earliestBatch->id,
            'movement_type' => MovementType::OUTBOUND_SHIP->value,
            'qty_change' => -40,
        ]);
    }

    #[Test]
    public function reports_and_scanner_pages_render_with_real_database_data(): void
    {
        $manager = User::query()->where('email', 'manager@wms.test')->firstOrFail();
        $operator = User::query()->where('email', 'operator@wms.test')->firstOrFail();
        $warehouse = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();

        $this->actingAs($manager)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->get('/reports')
            ->assertStatus(200);

        $this->actingAs($operator)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->get('/scanner')
            ->assertStatus(200);

        $this->actingAs($operator)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->get('/scanner/putaway')
            ->assertStatus(200);

        $this->actingAs($operator)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->get('/scanner/picking')
            ->assertStatus(200);
    }
}

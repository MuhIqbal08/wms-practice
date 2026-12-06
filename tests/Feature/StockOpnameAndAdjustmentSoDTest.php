<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AdjustmentReason;
use App\Enums\AdjustmentStatus;
use App\Enums\OpnameStatus;
use App\Exceptions\SegregationOfDutiesException;
use App\Models\Bin;
use App\Models\InventoryBalance;
use App\Models\StockAdjustment;
use App\Models\StockOpname;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Inventory\StockAdjustmentService;
use Database\Seeders\DummyInventorySeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WarehouseMasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StockOpnameAndAdjustmentSoDTest extends TestCase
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
    public function opname_freezes_bins_supports_blind_count_and_unfreezes_on_finalize(): void
    {
        $ic = User::query()->where('email', 'ic@wms.test')->firstOrFail();
        $operator = User::query()->where('email', 'operator@wms.test')->firstOrFail();
        $warehouse = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();

        // 1. IC creates opname session
        $this->actingAs($ic)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->post('/inventory/opname', [
                'scheduled_date' => now()->toDateString(),
            ])
            ->assertRedirect('/inventory/opname');

        $opname = StockOpname::query()->latest('id')->firstOrFail();
        $this->assertSame(OpnameStatus::DRAFT, $opname->status);

        // 2. IC starts counting -> involved bins become frozen
        $this->actingAs($ic)
            ->post("/inventory/opname/{$opname->id}/start")
            ->assertRedirect('/inventory/opname');

        $opname->refresh();
        $this->assertSame(OpnameStatus::COUNTING, $opname->status);

        $firstItem = $opname->items()->firstOrFail();
        $this->assertTrue(Bin::query()->findOrFail($firstItem->bin_id)->is_frozen);

        // 3. Operator submits blind count
        $this->actingAs($operator)
            ->post("/inventory/opname/{$opname->id}/count", [
                'opname_item_id' => $firstItem->id,
                'counted_qty' => (float) $firstItem->system_qty - 5,
            ])
            ->assertRedirect();

        // 4. IC finalizes review -> bins are unfrozen
        $this->actingAs($ic)
            ->post("/inventory/opname/{$opname->id}/finalize")
            ->assertRedirect('/inventory/opname');

        $opname->refresh();
        $this->assertSame(OpnameStatus::REVIEW, $opname->status);
        $this->assertFalse(Bin::query()->findOrFail($firstItem->bin_id)->is_frozen);
    }

    #[Test]
    public function adjustment_enforces_maker_checker_sod_and_logs_activity(): void
    {
        $ic = User::query()->where('email', 'ic@wms.test')->firstOrFail();
        $manager = User::query()->where('email', 'manager@wms.test')->firstOrFail();
        $warehouse = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();

        $balance = InventoryBalance::query()
            ->where('warehouse_id', $warehouse->id)
            ->where('qty_on_hand', '>=', 10)
            ->firstOrFail();

        $initialQty = (float) $balance->qty_on_hand;

        // 1. IC requests -5 adjustment
        $this->actingAs($ic)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->post('/inventory/adjustments', [
                'reason_code' => AdjustmentReason::DAMAGED->value,
                'bin_id' => $balance->bin_id,
                'product_id' => $balance->product_id,
                'batch_id' => $balance->batch_id,
                'qty_adjustment' => -5,
                'notes' => 'Damaged carton during handling',
            ])
            ->assertRedirect('/inventory/adjustments');

        $adjustment = StockAdjustment::query()->latest('id')->firstOrFail();
        $this->assertSame(AdjustmentStatus::PENDING_APPROVAL, $adjustment->status);

        // 2. Requester (IC) cannot approve via HTTP (403) or Service (SegregationOfDutiesException)
        $this->actingAs($ic)
            ->post("/inventory/adjustments/{$adjustment->id}/approve")
            ->assertStatus(403);

        try {
            app(StockAdjustmentService::class)->approve($adjustment->id, $ic->id);
            $this->fail('Expected SegregationOfDutiesException was not thrown.');
        } catch (SegregationOfDutiesException $e) {
            $this->assertStringContainsString($adjustment->adjustment_number, $e->getMessage());
        }

        // 3. Manager approves -> balance deducted, activity logged
        $this->actingAs($manager)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->post("/inventory/adjustments/{$adjustment->id}/approve")
            ->assertRedirect('/inventory/adjustments');

        $adjustment->refresh();
        $this->assertSame(AdjustmentStatus::APPROVED, $adjustment->status);

        $balance->refresh();
        $this->assertSame($initialQty - 5.0, (float) $balance->qty_on_hand);

        $this->assertDatabaseHas('activity_log', [
            'subject_type' => StockAdjustment::class,
            'subject_id' => $adjustment->id,
            'causer_id' => $manager->id,
        ]);
    }
}

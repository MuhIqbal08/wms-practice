<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\InboundStatus;
use App\Enums\QcStatus;
use App\Enums\ZoneType;
use App\Models\Bin;
use App\Models\GoodsReceipt;
use App\Models\Product;
use App\Models\PutawayTask;
use App\Models\QcInspection;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WarehouseMasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class InboundFlowTest extends TestCase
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
    public function full_inbound_flow_po_to_receiving_to_qc_to_putaway_updates_ledger(): void
    {
        $inboundAdmin = User::query()->where('email', 'inbound@wms.test')->firstOrFail();
        $qcInspector = User::query()->where('email', 'qc@wms.test')->firstOrFail();
        $operator = User::query()->where('email', 'operator@wms.test')->firstOrFail();

        $warehouse = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();
        $supplier = Supplier::query()->firstOrFail();
        $qcProduct = Product::query()->where('sku', 'MED-PARA-500')->firstOrFail();

        $receivingBin = Bin::query()
            ->where('warehouse_id', $warehouse->id)
            ->whereHas('rack.zone', fn ($q) => $q->where('type', ZoneType::RECEIVING))
            ->firstOrFail();

        $storageBin = Bin::query()
            ->where('warehouse_id', $warehouse->id)
            ->whereHas('rack.zone', fn ($q) => $q->where('type', ZoneType::PICK_FACE))
            ->orderByDesc('pick_sequence')
            ->firstOrFail();

        // 1. Create PO
        $this->actingAs($inboundAdmin)
            ->post('/inbound/po', [
                'supplier_id' => $supplier->id,
                'expected_date' => now()->addDay()->toDateString(),
                'items' => [
                    ['product_id' => $qcProduct->id, 'ordered_qty' => 200, 'unit_cost' => 1200],
                ],
            ])
            ->assertRedirect();

        // 2. Receive Goods at Receiving Dock (requires_qc = true -> enters quarantine)
        $this->actingAs($inboundAdmin)
            ->post('/inbound/receipts', [
                'supplier_id' => $supplier->id,
                'staging_bin_id' => $receivingBin->id,
                'items' => [
                    [
                        'product_id' => $qcProduct->id,
                        'received_qty' => 200,
                        'batch_number' => 'LOT-INB-TEST-01',
                        'expiry_date' => now()->addYear()->toDateString(),
                    ],
                ],
            ])
            ->assertRedirect('/inbound/receipts');

        $grn = GoodsReceipt::query()->latest('id')->firstOrFail();
        $this->assertSame(InboundStatus::QC_PENDING, $grn->status);

        $qc = QcInspection::query()->latest('id')->firstOrFail();
        $this->assertSame(QcStatus::QUARANTINE, $qc->status);

        $this->assertDatabaseHas('inventory_balances', [
            'warehouse_id' => $warehouse->id,
            'bin_id' => $receivingBin->id,
            'product_id' => $qcProduct->id,
            'qty_quarantine' => 200,
        ]);

        // 3. QC Inspector inspects: 180 passed, 20 rejected
        $this->actingAs($qcInspector)
            ->post("/inbound/qc/{$qc->id}/inspect", [
                'passed_qty' => 180,
                'quarantine_qty' => 0,
                'rejected_qty' => 20,
                'failure_reason' => 'Damaged carton',
            ])
            ->assertRedirect('/inbound/qc');

        $qc->refresh();
        $this->assertSame(QcStatus::PASSED, $qc->status);

        $grn->refresh();
        $this->assertSame(InboundStatus::PUTAWAY_PENDING, $grn->status);

        // 4. Operator executes Put-away of 180 units to Storage Bin
        $putawayTask = PutawayTask::query()->latest('id')->firstOrFail();
        $this->actingAs($operator)
            ->post("/inbound/putaway/{$putawayTask->id}/execute", [
                'destination_bin_id' => $storageBin->id,
                'qty' => 180,
            ])
            ->assertRedirect('/inbound/putaway');

        $grn->refresh();
        $this->assertSame(InboundStatus::COMPLETED, $grn->status);

        $this->assertDatabaseHas('inventory_balances', [
            'warehouse_id' => $warehouse->id,
            'bin_id' => $storageBin->id,
            'product_id' => $qcProduct->id,
            'qty_on_hand' => 180,
        ]);
    }
}

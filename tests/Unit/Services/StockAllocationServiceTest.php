<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\DTOs\Inventory\StockMutationDTO;
use App\DTOs\Outbound\CreateSalesOrderDTO;
use App\Enums\MovementType;
use App\Enums\RotationMethod;
use App\Enums\ZoneType;
use App\Models\Bin;
use App\Models\PickList;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Rack;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Zone;
use App\Services\Inventory\StockLedgerService;
use App\Services\Outbound\SalesOrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StockAllocationServiceTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function fefo_allocation_picks_earliest_expiry_batch_first_and_spills_over_to_next_batch(): void
    {
        $ledger = app(StockLedgerService::class);
        $soService = app(SalesOrderService::class);

        $actor = User::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $zone = Zone::factory()->create(['warehouse_id' => $warehouse->id, 'type' => ZoneType::PICK_FACE]);
        $rack = Rack::factory()->create(['zone_id' => $zone->id]);

        $binEarly = Bin::factory()->create(['warehouse_id' => $warehouse->id, 'rack_id' => $rack->id, 'pick_sequence' => 20]);
        $binLater = Bin::factory()->create(['warehouse_id' => $warehouse->id, 'rack_id' => $rack->id, 'pick_sequence' => 10]);

        $product = Product::factory()->create([
            'sku' => 'FEFO-001',
            'rotation_method' => RotationMethod::FEFO,
            'requires_batch' => true,
            'requires_expiry' => true,
        ]);

        // Batch 1 expires sooner (30 days), has only 30 units
        $batchSoon = ProductBatch::factory()->create([
            'product_id' => $product->id,
            'batch_number' => 'LOT-SOON',
            'expiry_date' => now()->addDays(30)->toDateString(),
        ]);

        // Batch 2 expires later (180 days), has 100 units
        $batchLater = ProductBatch::factory()->create([
            'product_id' => $product->id,
            'batch_number' => 'LOT-LATER',
            'expiry_date' => now()->addDays(180)->toDateString(),
        ]);

        $ledger->recordInbound(new StockMutationDTO(
            warehouseId: $warehouse->id,
            binId: $binEarly->id,
            productId: $product->id,
            batchId: $batchSoon->id,
            movementType: MovementType::INBOUND_RECEIVE,
            qtyChange: 30.0,
            referenceType: 'goods_receipt',
            referenceId: 1,
            actorId: $actor->id,
        ));

        $ledger->recordInbound(new StockMutationDTO(
            warehouseId: $warehouse->id,
            binId: $binLater->id,
            productId: $product->id,
            batchId: $batchLater->id,
            movementType: MovementType::INBOUND_RECEIVE,
            qtyChange: 100.0,
            referenceType: 'goods_receipt',
            referenceId: 2,
            actorId: $actor->id,
        ));

        // Request 50 units -> should take all 30 from LOT-SOON and 20 from LOT-LATER
        $so = $soService->createAndAllocate(new CreateSalesOrderDTO(
            warehouseId: $warehouse->id,
            customerId: null,
            customerName: 'RS Test',
            shippingAddress: 'Jakarta',
            requestedShipDate: now()->addDay()->toDateString(),
            notes: null,
            createdBy: $actor->id,
            items: [
                ['product_id' => $product->id, 'requested_qty' => 50.0],
            ],
        ));

        $pickList = PickList::query()->where('sales_order_id', $so->id)->with('items.bin')->firstOrFail();
        $items = $pickList->items;

        $this->assertCount(2, $items);

        // Pick list items are ordered by bin.pick_sequence ASC (binLater seq 10 first, binEarly seq 20 second)
        $this->assertSame($binLater->id, $items[0]->bin_id);
        $this->assertSame($batchLater->id, $items[0]->batch_id);
        $this->assertSame(20.0, (float) $items[0]->qty_to_pick);

        $this->assertSame($binEarly->id, $items[1]->bin_id);
        $this->assertSame($batchSoon->id, $items[1]->batch_id);
        $this->assertSame(30.0, (float) $items[1]->qty_to_pick);
    }
}

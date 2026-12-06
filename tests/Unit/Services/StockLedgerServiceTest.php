<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\DTOs\Inventory\StockMutationDTO;
use App\Enums\MovementType;
use App\Enums\ZoneType;
use App\Exceptions\BinFrozenException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\QuarantineStockException;
use App\Models\Bin;
use App\Models\InventoryBalance;
use App\Models\Product;
use App\Models\Rack;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Zone;
use App\Services\Inventory\StockLedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StockLedgerServiceTest extends TestCase
{
    use RefreshDatabase;

    private StockLedgerService $service;

    private Warehouse $warehouse;

    private Bin $binA;

    private Bin $binB;

    private Product $product;

    private User $actor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(StockLedgerService::class);
        $this->actor = User::factory()->create();
        $this->warehouse = Warehouse::factory()->create();
        $zone = Zone::factory()->create(['warehouse_id' => $this->warehouse->id, 'type' => ZoneType::PICK_FACE]);
        $rack = Rack::factory()->create(['zone_id' => $zone->id]);
        $this->binA = Bin::factory()->create(['warehouse_id' => $this->warehouse->id, 'rack_id' => $rack->id, 'code' => 'BIN-A']);
        $this->binB = Bin::factory()->create(['warehouse_id' => $this->warehouse->id, 'rack_id' => $rack->id, 'code' => 'BIN-B']);
        $this->product = Product::factory()->create(['sku' => 'TEST-001', 'requires_batch' => false]);
    }

    #[Test]
    public function it_records_inbound_and_prevents_negative_outbound_stock(): void
    {
        $this->service->recordInbound(new StockMutationDTO(
            warehouseId: $this->warehouse->id,
            binId: $this->binA->id,
            productId: $this->product->id,
            batchId: null,
            movementType: MovementType::INBOUND_RECEIVE,
            qtyChange: 100.0,
            referenceType: 'goods_receipt',
            referenceId: 1,
            actorId: $this->actor->id,
        ));

        $balance = InventoryBalance::query()->firstOrFail();
        $this->assertSame(100.0, (float) $balance->qty_on_hand);
        $this->assertDatabaseHas('stock_movements', [
            'bin_id' => $this->binA->id,
            'qty_before' => 0,
            'qty_change' => 100,
            'qty_after' => 100,
        ]);

        $this->expectException(InsufficientStockException::class);

        $this->service->recordOutbound(new StockMutationDTO(
            warehouseId: $this->warehouse->id,
            binId: $this->binA->id,
            productId: $this->product->id,
            batchId: null,
            movementType: MovementType::OUTBOUND_SHIP,
            qtyChange: 150.0,
            referenceType: 'sales_order',
            referenceId: 1,
            actorId: $this->actor->id,
        ));
    }

    #[Test]
    public function it_blocks_allocating_quarantined_stock_until_released(): void
    {
        $this->service->recordInbound(new StockMutationDTO(
            warehouseId: $this->warehouse->id,
            binId: $this->binA->id,
            productId: $this->product->id,
            batchId: null,
            movementType: MovementType::QC_QUARANTINE,
            qtyChange: 50.0,
            referenceType: 'goods_receipt',
            referenceId: 1,
            actorId: $this->actor->id,
        ), toQuarantine: true);

        $this->expectException(QuarantineStockException::class);

        $this->service->allocateStock($this->warehouse->id, $this->binA->id, $this->product->id, null, 10.0);
    }

    #[Test]
    public function it_transfers_stock_atomically_between_bins_and_blocks_frozen_bins(): void
    {
        $this->service->recordInbound(new StockMutationDTO(
            warehouseId: $this->warehouse->id,
            binId: $this->binA->id,
            productId: $this->product->id,
            batchId: null,
            movementType: MovementType::INBOUND_RECEIVE,
            qtyChange: 80.0,
            referenceType: 'goods_receipt',
            referenceId: 1,
            actorId: $this->actor->id,
        ));

        $this->service->transferStock(
            warehouseId: $this->warehouse->id,
            fromBinId: $this->binA->id,
            toBinId: $this->binB->id,
            productId: $this->product->id,
            batchId: null,
            qty: 30.0,
            referenceType: 'putaway_task',
            referenceId: 1,
            actorId: $this->actor->id,
        );

        $this->assertDatabaseHas('inventory_balances', ['bin_id' => $this->binA->id, 'qty_on_hand' => 50]);
        $this->assertDatabaseHas('inventory_balances', ['bin_id' => $this->binB->id, 'qty_on_hand' => 30]);

        $this->binB->update(['is_frozen' => true]);

        $this->expectException(BinFrozenException::class);
        $this->service->transferStock(
            warehouseId: $this->warehouse->id,
            fromBinId: $this->binA->id,
            toBinId: $this->binB->id,
            productId: $this->product->id,
            batchId: null,
            qty: 10.0,
            referenceType: 'putaway_task',
            referenceId: 2,
            actorId: $this->actor->id,
        );
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\DTOs\Inventory\CreateStockAdjustmentDTO;
use App\Enums\AdjustmentReason;
use App\Enums\AdjustmentStatus;
use App\Enums\InboundStatus;
use App\Enums\OutboundStatus;
use App\Enums\ZoneType;
use App\Exceptions\InvalidStateTransitionException;
use App\Exceptions\SegregationOfDutiesException;
use App\Models\Bin;
use App\Models\Product;
use App\Models\Rack;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Zone;
use App\Services\Inventory\StockAdjustmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StateMachineAndAdjustmentTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function document_state_machines_reject_illegal_transitions(): void
    {
        $this->assertFalse(InboundStatus::DRAFT->canTransitionTo(InboundStatus::COMPLETED));
        $this->assertFalse(OutboundStatus::DRAFT->canTransitionTo(OutboundStatus::SHIPPED));
        $this->assertFalse(AdjustmentStatus::APPROVED->canTransitionTo(AdjustmentStatus::REJECTED));

        $this->expectException(InvalidStateTransitionException::class);
        InboundStatus::DRAFT->transitionTo(InboundStatus::COMPLETED, 'GRN-TEST-001');
    }

    #[Test]
    public function maker_checker_blocks_requester_from_approving_own_adjustment(): void
    {
        $adjustmentService = app(StockAdjustmentService::class);
        $requester = User::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $zone = Zone::factory()->create(['warehouse_id' => $warehouse->id, 'type' => ZoneType::PICK_FACE]);
        $rack = Rack::factory()->create(['zone_id' => $zone->id]);
        $bin = Bin::factory()->create(['warehouse_id' => $warehouse->id, 'rack_id' => $rack->id]);
        $product = Product::factory()->create();

        $adjustment = $adjustmentService->requestAdjustment(new CreateStockAdjustmentDTO(
            warehouseId: $warehouse->id,
            stockOpnameId: null,
            reasonCode: AdjustmentReason::FOUND,
            notes: 'Found extra unit',
            requestedBy: $requester->id,
            items: [
                ['bin_id' => $bin->id, 'product_id' => $product->id, 'batch_id' => null, 'qty_adjustment' => 5.0],
            ],
        ));

        $this->expectException(SegregationOfDutiesException::class);
        $adjustmentService->approve($adjustment->id, $requester->id);
    }
}

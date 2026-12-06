<?php

declare(strict_types=1);

namespace App\Services\Outbound;

use App\DTOs\Inventory\StockMutationDTO;
use App\DTOs\Outbound\DispatchOrderDTO;
use App\Enums\MovementType;
use App\Enums\OutboundStatus;
use App\Models\DeliveryOrder;
use App\Services\Inventory\StockLedgerService;
use Illuminate\Support\Facades\DB;

class ShippingService
{
    public function __construct(
        private readonly StockLedgerService $stockLedgerService,
    ) {}

    public function dispatch(DispatchOrderDTO $dto): DeliveryOrder
    {
        return DB::transaction(function () use ($dto): DeliveryOrder {
            $deliveryOrder = DeliveryOrder::query()
                ->with(['salesOrder.pickLists.items'])
                ->lockForUpdate()
                ->findOrFail($dto->deliveryOrderId);

            $salesOrder = $deliveryOrder->salesOrder;

            // Transition validates that order is currently PACKED before dispatching.
            $salesOrder->status = $salesOrder->status->transitionTo(OutboundStatus::SHIPPED, $salesOrder->so_number);
            $salesOrder->save();

            foreach ($salesOrder->pickLists as $pickList) {
                foreach ($pickList->items as $pickItem) {
                    $qty = (float) $pickItem->qty_picked;
                    if ($qty <= 0) {
                        continue;
                    }

                    $this->stockLedgerService->releaseAllocation(
                        warehouseId: $salesOrder->warehouse_id,
                        binId: $pickItem->bin_id,
                        productId: $pickItem->product_id,
                        batchId: $pickItem->batch_id,
                        qty: $qty,
                    );

                    $this->stockLedgerService->recordOutbound(
                        new StockMutationDTO(
                            warehouseId: $salesOrder->warehouse_id,
                            binId: $pickItem->bin_id,
                            productId: $pickItem->product_id,
                            batchId: $pickItem->batch_id,
                            movementType: MovementType::OUTBOUND_SHIP,
                            qtyChange: $qty,
                            referenceType: 'delivery_order',
                            referenceId: $deliveryOrder->id,
                            actorId: $dto->dispatcherId,
                            notes: "Dispatched via {$deliveryOrder->do_number} ({$salesOrder->so_number})",
                        ),
                    );
                }
            }

            $deliveryOrder->update([
                'courier_name' => $dto->courierName ?? $deliveryOrder->courier_name,
                'tracking_number' => $dto->trackingNumber ?? $deliveryOrder->tracking_number,
                'shipped_at' => now(),
                'dispatched_by' => $dto->dispatcherId,
                'status' => OutboundStatus::SHIPPED->value,
            ]);

            return $deliveryOrder;
        });
    }
}

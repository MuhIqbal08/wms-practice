<?php

declare(strict_types=1);

namespace App\Services\Outbound;

use App\DTOs\Outbound\PackOrderDTO;
use App\Enums\OutboundStatus;
use App\Models\DeliveryOrder;
use App\Models\SalesOrder;
use App\Support\DocumentNumberGenerator;
use Illuminate\Support\Facades\DB;

class PackingService
{
    public function packOrder(PackOrderDTO $dto): DeliveryOrder
    {
        return DB::transaction(function () use ($dto): DeliveryOrder {
            $salesOrder = SalesOrder::query()
                ->with('items')
                ->lockForUpdate()
                ->findOrFail($dto->salesOrderId);

            if ($salesOrder->status === OutboundStatus::PICKED) {
                $salesOrder->status = $salesOrder->status->transitionTo(OutboundStatus::PACKING, $salesOrder->so_number);
            }

            foreach ($salesOrder->items as $item) {
                $item->packed_qty = $item->picked_qty;
                $item->save();
            }

            $salesOrder->status = $salesOrder->status->transitionTo(OutboundStatus::PACKED, $salesOrder->so_number);
            $salesOrder->save();

            return DeliveryOrder::query()->create([
                'do_number' => DocumentNumberGenerator::generate('DO'),
                'warehouse_id' => $salesOrder->warehouse_id,
                'sales_order_id' => $salesOrder->id,
                'courier_name' => $dto->courierName,
                'tracking_number' => $dto->trackingNumber,
                'status' => OutboundStatus::PACKED->value,
                'notes' => $dto->notes,
            ]);
        });
    }
}

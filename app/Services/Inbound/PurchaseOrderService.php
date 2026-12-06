<?php

declare(strict_types=1);

namespace App\Services\Inbound;

use App\DTOs\Inbound\CreatePurchaseOrderDTO;
use App\Enums\InboundStatus;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Support\DocumentNumberGenerator;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    public function create(CreatePurchaseOrderDTO $dto): PurchaseOrder
    {
        return DB::transaction(function () use ($dto): PurchaseOrder {
            $po = PurchaseOrder::query()->create([
                'po_number' => DocumentNumberGenerator::generate('PO'),
                'warehouse_id' => $dto->warehouseId,
                'supplier_id' => $dto->supplierId,
                'expected_date' => $dto->expectedDate,
                'status' => InboundStatus::SCHEDULED->value,
                'notes' => $dto->notes,
                'created_by' => $dto->createdBy,
            ]);

            foreach ($dto->items as $item) {
                PurchaseOrderItem::query()->create([
                    'purchase_order_id' => $po->id,
                    'product_id' => $item['product_id'],
                    'ordered_qty' => $item['ordered_qty'],
                    'received_qty' => 0,
                    'unit_cost' => $item['unit_cost'],
                ]);
            }

            return $po;
        });
    }
}

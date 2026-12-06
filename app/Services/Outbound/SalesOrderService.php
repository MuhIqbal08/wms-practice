<?php

declare(strict_types=1);

namespace App\Services\Outbound;

use App\DTOs\Outbound\CreateSalesOrderDTO;
use App\Enums\OutboundStatus;
use App\Enums\PickListStatus;
use App\Enums\RotationMethod;
use App\Exceptions\InsufficientStockException;
use App\Models\InventoryBalance;
use App\Models\PickList;
use App\Models\PickListItem;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Services\Inventory\StockLedgerService;
use App\Support\DocumentNumberGenerator;
use Illuminate\Support\Facades\DB;

class SalesOrderService
{
    public function __construct(
        private readonly StockLedgerService $stockLedgerService,
    ) {}

    public function createAndAllocate(CreateSalesOrderDTO $dto): SalesOrder
    {
        return DB::transaction(function () use ($dto): SalesOrder {
            $salesOrder = SalesOrder::query()->create([
                'so_number' => DocumentNumberGenerator::generate('SO'),
                'warehouse_id' => $dto->warehouseId,
                'customer_id' => $dto->customerId,
                'customer_name' => $dto->customerName,
                'shipping_address' => $dto->shippingAddress,
                'requested_ship_date' => $dto->requestedShipDate,
                'status' => OutboundStatus::DRAFT,
                'notes' => $dto->notes,
                'created_by' => $dto->createdBy,
            ]);

            foreach ($dto->items as $item) {
                SalesOrderItem::query()->create([
                    'sales_order_id' => $salesOrder->id,
                    'product_id' => $item['product_id'],
                    'requested_qty' => $item['requested_qty'],
                    'allocated_qty' => 0,
                    'picked_qty' => 0,
                    'packed_qty' => 0,
                ]);
            }

            return $this->allocate($salesOrder->id, $dto->createdBy);
        });
    }

    public function allocate(int $salesOrderId, int $actorId): SalesOrder
    {
        return DB::transaction(function () use ($salesOrderId): SalesOrder {
            $salesOrder = SalesOrder::query()
                ->with(['items.product'])
                ->lockForUpdate()
                ->findOrFail($salesOrderId);

            $pickList = PickList::query()->create([
                'pick_number' => DocumentNumberGenerator::generate('PCK'),
                'warehouse_id' => $salesOrder->warehouse_id,
                'sales_order_id' => $salesOrder->id,
                'status' => PickListStatus::PENDING,
            ]);

            $pendingPickLines = [];

            foreach ($salesOrder->items as $soItem) {
                $product = $soItem->product;
                $remainingToAllocate = (float) $soItem->requested_qty - (float) $soItem->allocated_qty;

                if ($remainingToAllocate <= 0) {
                    continue;
                }

                $query = InventoryBalance::query()
                    ->select('inventory_balances.*', 'bins.pick_sequence')
                    ->join('bins', 'bins.id', '=', 'inventory_balances.bin_id')
                    ->leftJoin('product_batches', 'product_batches.id', '=', 'inventory_balances.batch_id')
                    ->where('inventory_balances.warehouse_id', $salesOrder->warehouse_id)
                    ->where('inventory_balances.product_id', $product->id)
                    ->where('bins.is_active', true)
                    ->where('bins.is_frozen', false)
                    ->whereRaw('(inventory_balances.qty_on_hand - inventory_balances.qty_allocated) > 0');

                if ($product->rotation_method === RotationMethod::FEFO) {
                    $query->orderByRaw("COALESCE(product_batches.expiry_date, '9999-12-31') ASC")
                        ->orderBy('product_batches.created_at')
                        ->orderBy('bins.pick_sequence');
                } else {
                    $query->orderBy('inventory_balances.created_at')
                        ->orderBy('bins.pick_sequence');
                }

                $candidates = $query->lockForUpdate()->get();
                $totalAvailable = $candidates->sum(fn (InventoryBalance $b): float => max(0.0, (float) $b->qty_on_hand - (float) $b->qty_allocated));

                if ($totalAvailable < $remainingToAllocate) {
                    throw InsufficientStockException::forProduct($product->sku, $remainingToAllocate, $totalAvailable);
                }

                foreach ($candidates as $balance) {
                    if ($remainingToAllocate <= 0) {
                        break;
                    }

                    $available = (float) $balance->qty_on_hand - (float) $balance->qty_allocated;
                    if ($available <= 0) {
                        continue;
                    }

                    $allocQty = min($remainingToAllocate, $available);

                    $this->stockLedgerService->allocateStock(
                        warehouseId: $salesOrder->warehouse_id,
                        binId: $balance->bin_id,
                        productId: $product->id,
                        batchId: $balance->batch_id,
                        qty: $allocQty,
                    );

                    $pendingPickLines[] = [
                        'pick_sequence' => (int) $balance->pick_sequence,
                        'pick_list_id' => $pickList->id,
                        'sales_order_item_id' => $soItem->id,
                        'bin_id' => $balance->bin_id,
                        'product_id' => $product->id,
                        'batch_id' => $balance->batch_id,
                        'qty_to_pick' => $allocQty,
                        'qty_picked' => 0,
                    ];

                    $remainingToAllocate -= $allocQty;
                    $soItem->allocated_qty = (float) $soItem->allocated_qty + $allocQty;
                }

                $soItem->save();
            }

            // Sort pick list items by bin pick_sequence ASC for optimal warehouse route.
            usort($pendingPickLines, fn (array $a, array $b): int => $a['pick_sequence'] <=> $b['pick_sequence']);

            foreach ($pendingPickLines as $line) {
                unset($line['pick_sequence']);
                PickListItem::query()->create($line);
            }

            $salesOrder->status = $salesOrder->status->transitionTo(OutboundStatus::ALLOCATED, $salesOrder->so_number);
            $salesOrder->save();

            return $salesOrder;
        });
    }

    public function cancel(int $salesOrderId): SalesOrder
    {
        return DB::transaction(function () use ($salesOrderId): SalesOrder {
            $salesOrder = SalesOrder::query()
                ->with(['pickLists.items', 'items'])
                ->lockForUpdate()
                ->findOrFail($salesOrderId);

            foreach ($salesOrder->pickLists as $pickList) {
                foreach ($pickList->items as $pickItem) {
                    $unpicked = max(0.0, (float) $pickItem->qty_to_pick - (float) $pickItem->qty_picked);
                    if ($unpicked > 0) {
                        $this->stockLedgerService->releaseAllocation(
                            warehouseId: $salesOrder->warehouse_id,
                            binId: $pickItem->bin_id,
                            productId: $pickItem->product_id,
                            batchId: $pickItem->batch_id,
                            qty: $unpicked,
                        );
                    }
                }

                if ($pickList->status->canTransitionTo(PickListStatus::CANCELLED)) {
                    $pickList->status = $pickList->status->transitionTo(PickListStatus::CANCELLED, $pickList->pick_number);
                    $pickList->save();
                }
            }

            $salesOrder->status = $salesOrder->status->transitionTo(OutboundStatus::CANCELLED, $salesOrder->so_number);
            $salesOrder->save();

            return $salesOrder;
        });
    }
}

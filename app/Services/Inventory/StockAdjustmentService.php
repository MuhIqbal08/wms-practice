<?php

declare(strict_types=1);

namespace App\Services\Inventory;

use App\DTOs\Inventory\CreateStockAdjustmentDTO;
use App\DTOs\Inventory\StockMutationDTO;
use App\Enums\AdjustmentStatus;
use App\Enums\MovementType;
use App\Exceptions\SegregationOfDutiesException;
use App\Models\InventoryBalance;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Support\DocumentNumberGenerator;
use Illuminate\Support\Facades\DB;

class StockAdjustmentService
{
    public function __construct(
        private readonly StockLedgerService $stockLedgerService,
    ) {}

    public function requestAdjustment(CreateStockAdjustmentDTO $dto): StockAdjustment
    {
        return DB::transaction(function () use ($dto): StockAdjustment {
            $adjustment = StockAdjustment::query()->create([
                'adjustment_number' => DocumentNumberGenerator::generate('ADJ'),
                'warehouse_id' => $dto->warehouseId,
                'stock_opname_id' => $dto->stockOpnameId,
                'reason_code' => $dto->reasonCode,
                'notes' => $dto->notes,
                'status' => AdjustmentStatus::PENDING_APPROVAL,
                'requested_by' => $dto->requestedBy,
            ]);

            foreach ($dto->items as $item) {
                $balanceQuery = InventoryBalance::query()
                    ->where('warehouse_id', $dto->warehouseId)
                    ->where('bin_id', $item['bin_id'])
                    ->where('product_id', $item['product_id']);

                if ($item['batch_id'] === null) {
                    $balanceQuery->whereNull('batch_id');
                } else {
                    $balanceQuery->where('batch_id', $item['batch_id']);
                }

                $qtyBefore = (float) ($balanceQuery->value('qty_on_hand') ?? 0);
                $qtyAfter = $qtyBefore + $item['qty_adjustment'];

                StockAdjustmentItem::query()->create([
                    'stock_adjustment_id' => $adjustment->id,
                    'bin_id' => $item['bin_id'],
                    'product_id' => $item['product_id'],
                    'batch_id' => $item['batch_id'],
                    'qty_before' => $qtyBefore,
                    'qty_adjustment' => $item['qty_adjustment'],
                    'qty_after' => $qtyAfter,
                ]);
            }

            activity()
                ->performedOn($adjustment)
                ->causedBy($dto->requestedBy)
                ->withProperties(['reason_code' => $dto->reasonCode->value])
                ->log("Requested stock adjustment {$adjustment->adjustment_number}");

            return $adjustment;
        });
    }

    public function approve(int $adjustmentId, int $approverId): StockAdjustment
    {
        return DB::transaction(function () use ($adjustmentId, $approverId): StockAdjustment {
            $adjustment = StockAdjustment::query()
                ->with('items')
                ->lockForUpdate()
                ->findOrFail($adjustmentId);

            if ($adjustment->requested_by === $approverId) {
                throw SegregationOfDutiesException::sameActor($adjustment->adjustment_number, $approverId);
            }

            $adjustment->status = $adjustment->status->transitionTo(
                AdjustmentStatus::APPROVED,
                $adjustment->adjustment_number,
            );
            $adjustment->approved_by = $approverId;
            $adjustment->approved_at = now();
            $adjustment->save();

            foreach ($adjustment->items as $item) {
                $delta = (float) $item->qty_adjustment;
                $movementType = $delta >= 0 ? MovementType::ADJUSTMENT_PLUS : MovementType::ADJUSTMENT_MINUS;

                $this->stockLedgerService->adjustStock(
                    new StockMutationDTO(
                        warehouseId: $adjustment->warehouse_id,
                        binId: $item->bin_id,
                        productId: $item->product_id,
                        batchId: $item->batch_id,
                        movementType: $movementType,
                        qtyChange: $delta,
                        referenceType: 'adjustment',
                        referenceId: $adjustment->id,
                        actorId: $approverId,
                        notes: "Approved adjustment {$adjustment->adjustment_number}: {$adjustment->notes}",
                    ),
                );
            }

            activity()
                ->performedOn($adjustment)
                ->causedBy($approverId)
                ->withProperties(['status' => AdjustmentStatus::APPROVED->value])
                ->log("Approved stock adjustment {$adjustment->adjustment_number}");

            return $adjustment;
        });
    }

    public function reject(int $adjustmentId, int $approverId, string $reason): StockAdjustment
    {
        return DB::transaction(function () use ($adjustmentId, $approverId, $reason): StockAdjustment {
            $adjustment = StockAdjustment::query()
                ->lockForUpdate()
                ->findOrFail($adjustmentId);

            if ($adjustment->requested_by === $approverId) {
                throw SegregationOfDutiesException::sameActor($adjustment->adjustment_number, $approverId);
            }

            $adjustment->status = $adjustment->status->transitionTo(
                AdjustmentStatus::REJECTED,
                $adjustment->adjustment_number,
            );
            $adjustment->approved_by = $approverId;
            $adjustment->approved_at = now();
            $adjustment->rejection_reason = $reason;
            $adjustment->save();

            activity()
                ->performedOn($adjustment)
                ->causedBy($approverId)
                ->withProperties(['status' => AdjustmentStatus::REJECTED->value, 'reason' => $reason])
                ->log("Rejected stock adjustment {$adjustment->adjustment_number}");

            return $adjustment;
        });
    }
}

<?php

declare(strict_types=1);

namespace App\Services\Inbound;

use App\DTOs\Inbound\ExecutePutawayDTO;
use App\Enums\InboundStatus;
use App\Enums\MovementType;
use App\Exceptions\InvalidStateTransitionException;
use App\Models\PutawayTask;
use App\Services\Inventory\StockLedgerService;
use Illuminate\Support\Facades\DB;

class PutawayService
{
    public function __construct(
        private readonly StockLedgerService $stockLedgerService,
    ) {}

    public function execute(ExecutePutawayDTO $dto): PutawayTask
    {
        return DB::transaction(function () use ($dto): PutawayTask {
            $task = PutawayTask::query()
                ->with(['goodsReceiptItem.goodsReceipt'])
                ->lockForUpdate()
                ->findOrFail($dto->putawayTaskId);

            if ($task->status === 'COMPLETED') {
                throw new InvalidStateTransitionException("Put-away task [{$task->task_number}] is already completed.");
            }

            $remaining = (float) $task->qty_to_putaway - (float) $task->qty_putaway;
            if ($dto->qty <= 0 || $dto->qty > $remaining) {
                throw new InvalidStateTransitionException(
                    sprintf('Invalid put-away quantity %.4f; remaining quantity is %.4f.', $dto->qty, $remaining),
                );
            }

            $this->stockLedgerService->transferStock(
                warehouseId: $task->warehouse_id,
                fromBinId: $task->source_bin_id,
                toBinId: $dto->destinationBinId,
                productId: $task->product_id,
                batchId: $task->batch_id,
                qty: $dto->qty,
                referenceType: 'putaway_task',
                referenceId: $task->id,
                actorId: $dto->actorId,
                outType: MovementType::PUTAWAY_OUT,
                inType: MovementType::PUTAWAY_IN,
                notes: "Put-away via {$task->task_number}",
            );

            $newPutawayQty = (float) $task->qty_putaway + $dto->qty;
            $isFullyDone = $newPutawayQty >= (float) $task->qty_to_putaway;

            $task->update([
                'destination_bin_id' => $dto->destinationBinId,
                'qty_putaway' => $newPutawayQty,
                'status' => $isFullyDone ? 'COMPLETED' : 'IN_PROGRESS',
                'completed_by' => $isFullyDone ? $dto->actorId : null,
                'completed_at' => $isFullyDone ? now() : null,
            ]);

            $grnItem = $task->goodsReceiptItem;
            $grnItem->increment('putaway_qty', $dto->qty);

            $grn = $grnItem->goodsReceipt;
            if ($grn->status === InboundStatus::PUTAWAY_PENDING) {
                $pendingTasks = PutawayTask::query()
                    ->whereHas('goodsReceiptItem', fn ($q) => $q->where('goods_receipt_id', $grn->id))
                    ->where('status', '!=', 'COMPLETED')
                    ->exists();

                if (! $pendingTasks) {
                    $grn->status = $grn->status->transitionTo(InboundStatus::COMPLETED, $grn->grn_number);
                    $grn->save();
                }
            }

            return $task;
        });
    }
}

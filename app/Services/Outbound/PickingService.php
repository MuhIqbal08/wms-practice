<?php

declare(strict_types=1);

namespace App\Services\Outbound;

use App\DTOs\Outbound\ConfirmPickItemDTO;
use App\Enums\OutboundStatus;
use App\Enums\PickListStatus;
use App\Exceptions\InvalidStateTransitionException;
use App\Models\PickListItem;
use Illuminate\Support\Facades\DB;

class PickingService
{
    public function confirmPickItem(ConfirmPickItemDTO $dto): PickListItem
    {
        return DB::transaction(function () use ($dto): PickListItem {
            $pickItem = PickListItem::query()
                ->with(['pickList.salesOrder', 'salesOrderItem'])
                ->lockForUpdate()
                ->findOrFail($dto->pickListItemId);

            $remaining = (float) $pickItem->qty_to_pick - (float) $pickItem->qty_picked;
            if ($dto->qtyPicked <= 0 || $dto->qtyPicked > $remaining) {
                throw new InvalidStateTransitionException(
                    sprintf('Invalid picked quantity %.4f; remaining to pick is %.4f.', $dto->qtyPicked, $remaining),
                );
            }

            $pickItem->qty_picked = (float) $pickItem->qty_picked + $dto->qtyPicked;
            $pickItem->picked_by = $dto->operatorId;
            $pickItem->picked_at = now();
            $pickItem->save();

            $soItem = $pickItem->salesOrderItem;
            $soItem->increment('picked_qty', $dto->qtyPicked);

            $pickList = $pickItem->pickList;
            if ($pickList->status === PickListStatus::PENDING) {
                $pickList->status = $pickList->status->transitionTo(PickListStatus::IN_PROGRESS, $pickList->pick_number);
                $pickList->started_at = now();
            }

            $hasRemainingLines = PickListItem::query()
                ->where('pick_list_id', $pickList->id)
                ->whereColumn('qty_picked', '<', 'qty_to_pick')
                ->exists();

            if (! $hasRemainingLines) {
                $pickList->status = $pickList->status->transitionTo(PickListStatus::COMPLETED, $pickList->pick_number);
                $pickList->completed_at = now();
            }
            $pickList->save();

            $salesOrder = $pickList->salesOrder;
            if ($salesOrder->status === OutboundStatus::ALLOCATED) {
                $salesOrder->status = $salesOrder->status->transitionTo(OutboundStatus::PICKING, $salesOrder->so_number);
            }

            if ($pickList->status === PickListStatus::COMPLETED && $salesOrder->status === OutboundStatus::PICKING) {
                $salesOrder->status = $salesOrder->status->transitionTo(OutboundStatus::PICKED, $salesOrder->so_number);
            }
            $salesOrder->save();

            return $pickItem;
        });
    }
}

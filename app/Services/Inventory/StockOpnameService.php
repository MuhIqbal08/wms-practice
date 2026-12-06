<?php

declare(strict_types=1);

namespace App\Services\Inventory;

use App\DTOs\Inventory\CreateOpnameDTO;
use App\Enums\OpnameStatus;
use App\Models\Bin;
use App\Models\InventoryBalance;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Support\DocumentNumberGenerator;
use Illuminate\Support\Facades\DB;

class StockOpnameService
{
    public function createOpnameSession(CreateOpnameDTO $dto): StockOpname
    {
        return DB::transaction(function () use ($dto): StockOpname {
            $opname = StockOpname::query()->create([
                'opname_number' => DocumentNumberGenerator::generate('OPN'),
                'warehouse_id' => $dto->warehouseId,
                'zone_id' => $dto->zoneId,
                'status' => OpnameStatus::DRAFT,
                'scheduled_date' => $dto->scheduledDate,
                'created_by' => $dto->createdBy,
            ]);

            $balanceQuery = InventoryBalance::query()
                ->where('warehouse_id', $dto->warehouseId)
                ->where('qty_on_hand', '>', 0);

            if ($dto->zoneId !== null) {
                $balanceQuery->whereHas('bin.rack', fn ($q) => $q->where('zone_id', $dto->zoneId));
            }

            $balances = $balanceQuery->get();

            foreach ($balances as $balance) {
                StockOpnameItem::query()->create([
                    'stock_opname_id' => $opname->id,
                    'bin_id' => $balance->bin_id,
                    'product_id' => $balance->product_id,
                    'batch_id' => $balance->batch_id,
                    'system_qty' => $balance->qty_on_hand,
                ]);
            }

            return $opname;
        });
    }

    public function startCounting(int $opnameId): StockOpname
    {
        return DB::transaction(function () use ($opnameId): StockOpname {
            $opname = StockOpname::query()
                ->with('items')
                ->lockForUpdate()
                ->findOrFail($opnameId);

            $opname->status = $opname->status->transitionTo(OpnameStatus::COUNTING, $opname->opname_number);
            $opname->save();

            $binIds = $opname->items->pluck('bin_id')->unique()->values();
            if ($binIds->isNotEmpty()) {
                Bin::query()->whereIn('id', $binIds)->update(['is_frozen' => true]);
            }

            return $opname;
        });
    }

    public function submitBlindCount(int $opnameItemId, float $countedQty, int $operatorId): StockOpnameItem
    {
        return DB::transaction(function () use ($opnameItemId, $countedQty, $operatorId): StockOpnameItem {
            $item = StockOpnameItem::query()->lockForUpdate()->findOrFail($opnameItemId);

            $item->update([
                'counted_qty' => $countedQty,
                'counted_by' => $operatorId,
                'counted_at' => now(),
            ]);

            return $item;
        });
    }

    /**
     * Unfreeze bins, move opname to REVIEW (or COMPLETED), and return discrepancies.
     *
     * @return list<array{item_id: int, bin_id: int, product_id: int, batch_id: int|null, system_qty: float, counted_qty: float, variance: float}>
     */
    public function finalizeReview(int $opnameId): array
    {
        return DB::transaction(function () use ($opnameId): array {
            $opname = StockOpname::query()
                ->with('items')
                ->lockForUpdate()
                ->findOrFail($opnameId);

            $opname->status = $opname->status->transitionTo(OpnameStatus::REVIEW, $opname->opname_number);
            $opname->save();

            $binIds = $opname->items->pluck('bin_id')->unique()->values();
            if ($binIds->isNotEmpty()) {
                Bin::query()->whereIn('id', $binIds)->update(['is_frozen' => false]);
            }

            $discrepancies = [];
            foreach ($opname->items as $item) {
                $counted = (float) ($item->counted_qty ?? $item->system_qty);
                $system = (float) $item->system_qty;
                $variance = $counted - $system;

                if (abs($variance) > 0.0001) {
                    $discrepancies[] = [
                        'item_id' => $item->id,
                        'bin_id' => $item->bin_id,
                        'product_id' => $item->product_id,
                        'batch_id' => $item->batch_id,
                        'system_qty' => $system,
                        'counted_qty' => $counted,
                        'variance' => $variance,
                    ];
                }
            }

            if ($discrepancies === []) {
                $opname->status = $opname->status->transitionTo(OpnameStatus::COMPLETED, $opname->opname_number);
                $opname->completed_at = now();
                $opname->save();
            }

            return $discrepancies;
        });
    }
}

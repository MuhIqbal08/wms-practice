<?php

declare(strict_types=1);

namespace App\Services\Inventory;

use App\DTOs\Inventory\StockMutationDTO;
use App\Enums\MovementType;
use App\Exceptions\BinFrozenException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\QuarantineStockException;
use App\Models\Bin;
use App\Models\InventoryBalance;
use App\Models\Product;
use App\Models\StockMovement;
use App\Support\DocumentNumberGenerator;
use Illuminate\Support\Facades\DB;

class StockLedgerService
{
    public function recordInbound(StockMutationDTO $dto, bool $toQuarantine = false): StockMovement
    {
        if ($dto->qtyChange <= 0) {
            throw new InsufficientStockException('Inbound quantity must be greater than zero.');
        }

        return DB::transaction(function () use ($dto, $toQuarantine): StockMovement {
            $this->ensureBinNotFrozen($dto->binId);
            $balance = $this->lockOrCreateBalance($dto->warehouseId, $dto->binId, $dto->productId, $dto->batchId);

            if ($toQuarantine) {
                $qtyBefore = (float) $balance->qty_quarantine;
                $qtyAfter = $qtyBefore + $dto->qtyChange;
                $balance->qty_quarantine = $qtyAfter;
            } else {
                $qtyBefore = (float) $balance->qty_on_hand;
                $qtyAfter = $qtyBefore + $dto->qtyChange;
                $balance->qty_on_hand = $qtyAfter;
            }

            $balance->save();

            return $this->insertMovement($dto, $qtyBefore, $dto->qtyChange, $qtyAfter);
        });
    }

    public function recordOutbound(StockMutationDTO $dto): StockMovement
    {
        $qtyToDeduct = abs($dto->qtyChange);

        if ($qtyToDeduct <= 0) {
            throw new InsufficientStockException('Outbound quantity must be greater than zero.');
        }

        return DB::transaction(function () use ($dto, $qtyToDeduct): StockMovement {
            $this->ensureBinNotFrozen($dto->binId);
            $balance = $this->lockOrCreateBalance($dto->warehouseId, $dto->binId, $dto->productId, $dto->batchId);
            $product = Product::query()->findOrFail($dto->productId);
            $bin = Bin::query()->findOrFail($dto->binId);

            $onHand = (float) $balance->qty_on_hand;
            $allocated = (float) $balance->qty_allocated;
            $available = $onHand - $allocated;

            if ($onHand < $qtyToDeduct || $available < $qtyToDeduct) {
                if ($onHand <= 0 && (float) $balance->qty_quarantine > 0) {
                    throw QuarantineStockException::cannotAllocate($product->sku, (float) $balance->qty_quarantine);
                }

                throw InsufficientStockException::forProduct($product->sku, $qtyToDeduct, max(0.0, $available), $bin->code);
            }

            $qtyBefore = $onHand;
            $qtyAfter = $onHand - $qtyToDeduct;
            $balance->qty_on_hand = $qtyAfter;
            $balance->save();

            return $this->insertMovement($dto, $qtyBefore, -$qtyToDeduct, $qtyAfter);
        });
    }

    public function allocateStock(int $warehouseId, int $binId, int $productId, ?int $batchId, float $qty): void
    {
        if ($qty <= 0) {
            throw new InsufficientStockException('Allocation quantity must be greater than zero.');
        }

        DB::transaction(function () use ($warehouseId, $binId, $productId, $batchId, $qty): void {
            $this->ensureBinNotFrozen($binId);
            $balance = $this->lockOrCreateBalance($warehouseId, $binId, $productId, $batchId);
            $product = Product::query()->findOrFail($productId);
            $bin = Bin::query()->findOrFail($binId);

            $available = (float) $balance->qty_on_hand - (float) $balance->qty_allocated;

            if ($available < $qty) {
                if ($available <= 0 && (float) $balance->qty_quarantine > 0) {
                    throw QuarantineStockException::cannotAllocate($product->sku, (float) $balance->qty_quarantine);
                }

                throw InsufficientStockException::forProduct($product->sku, $qty, max(0.0, $available), $bin->code);
            }

            $balance->qty_allocated = (float) $balance->qty_allocated + $qty;
            $balance->save();
        });
    }

    public function releaseAllocation(int $warehouseId, int $binId, int $productId, ?int $batchId, float $qty): void
    {
        if ($qty <= 0) {
            return;
        }

        DB::transaction(function () use ($warehouseId, $binId, $productId, $batchId, $qty): void {
            $balance = $this->lockOrCreateBalance($warehouseId, $binId, $productId, $batchId);
            $balance->qty_allocated = max(0.0, (float) $balance->qty_allocated - $qty);
            $balance->save();
        });
    }

    public function moveQuarantineStock(
        int $warehouseId,
        int $binId,
        int $productId,
        ?int $batchId,
        float $qty,
        bool $toAvailable,
        string $referenceType,
        int $referenceId,
        int $actorId,
        ?string $notes = null,
    ): StockMovement {
        if ($qty <= 0) {
            throw new QuarantineStockException('Quarantine movement quantity must be greater than zero.');
        }

        return DB::transaction(function () use (
            $warehouseId,
            $binId,
            $productId,
            $batchId,
            $qty,
            $toAvailable,
            $referenceType,
            $referenceId,
            $actorId,
            $notes,
        ): StockMovement {
            $this->ensureBinNotFrozen($binId);
            $balance = $this->lockOrCreateBalance($warehouseId, $binId, $productId, $batchId);
            $product = Product::query()->findOrFail($productId);

            $quarantineQty = (float) $balance->qty_quarantine;
            if ($quarantineQty < $qty) {
                throw QuarantineStockException::insufficientQuarantine($product->sku, $qty, $quarantineQty);
            }

            $balance->qty_quarantine = $quarantineQty - $qty;

            if ($toAvailable) {
                $qtyBefore = (float) $balance->qty_on_hand;
                $qtyAfter = $qtyBefore + $qty;
                $balance->qty_on_hand = $qtyAfter;
                $movementType = MovementType::QC_RELEASE;
                $qtyChange = $qty;
            } else {
                $qtyBefore = $quarantineQty;
                $qtyAfter = $quarantineQty - $qty;
                $movementType = MovementType::QC_REJECT;
                $qtyChange = -$qty;
            }

            $balance->save();

            return $this->insertMovement(
                new StockMutationDTO(
                    warehouseId: $warehouseId,
                    binId: $binId,
                    productId: $productId,
                    batchId: $batchId,
                    movementType: $movementType,
                    qtyChange: $qtyChange,
                    referenceType: $referenceType,
                    referenceId: $referenceId,
                    actorId: $actorId,
                    notes: $notes,
                ),
                $qtyBefore,
                $qtyChange,
                $qtyAfter,
            );
        });
    }

    public function transferStock(
        int $warehouseId,
        int $fromBinId,
        int $toBinId,
        int $productId,
        ?int $batchId,
        float $qty,
        string $referenceType,
        int $referenceId,
        int $actorId,
        MovementType $outType = MovementType::TRANSFER_OUT,
        MovementType $inType = MovementType::TRANSFER_IN,
        ?string $notes = null,
    ): void {
        if ($qty <= 0) {
            throw new InsufficientStockException('Transfer quantity must be greater than zero.');
        }

        if ($fromBinId === $toBinId) {
            return;
        }

        DB::transaction(function () use (
            $warehouseId,
            $fromBinId,
            $toBinId,
            $productId,
            $batchId,
            $qty,
            $referenceType,
            $referenceId,
            $actorId,
            $outType,
            $inType,
            $notes,
        ): void {
            // Always acquire locks ordered by bin_id ASC to prevent database deadlocks.
            $orderedBinIds = [$fromBinId, $toBinId];
            sort($orderedBinIds);

            $balances = [];
            foreach ($orderedBinIds as $binId) {
                $this->ensureBinNotFrozen($binId);
                $balances[$binId] = $this->lockOrCreateBalance($warehouseId, $binId, $productId, $batchId);
            }

            $sourceBalance = $balances[$fromBinId];
            $destBalance = $balances[$toBinId];

            $sourceOnHand = (float) $sourceBalance->qty_on_hand;
            $sourceAvailable = $sourceOnHand - (float) $sourceBalance->qty_allocated;

            if ($sourceAvailable < $qty) {
                $product = Product::query()->findOrFail($productId);
                $sourceBin = Bin::query()->findOrFail($fromBinId);
                throw InsufficientStockException::forProduct($product->sku, $qty, max(0.0, $sourceAvailable), $sourceBin->code);
            }

            $sourceBalance->qty_on_hand = $sourceOnHand - $qty;
            $sourceBalance->save();

            $destBefore = (float) $destBalance->qty_on_hand;
            $destAfter = $destBefore + $qty;
            $destBalance->qty_on_hand = $destAfter;
            $destBalance->save();

            $this->insertMovement(
                new StockMutationDTO(
                    warehouseId: $warehouseId,
                    binId: $fromBinId,
                    productId: $productId,
                    batchId: $batchId,
                    movementType: $outType,
                    qtyChange: -$qty,
                    referenceType: $referenceType,
                    referenceId: $referenceId,
                    actorId: $actorId,
                    notes: $notes,
                ),
                $sourceOnHand,
                -$qty,
                $sourceOnHand - $qty,
            );

            $this->insertMovement(
                new StockMutationDTO(
                    warehouseId: $warehouseId,
                    binId: $toBinId,
                    productId: $productId,
                    batchId: $batchId,
                    movementType: $inType,
                    qtyChange: $qty,
                    referenceType: $referenceType,
                    referenceId: $referenceId,
                    actorId: $actorId,
                    notes: $notes,
                ),
                $destBefore,
                $qty,
                $destAfter,
            );
        });
    }

    public function adjustStock(StockMutationDTO $dto): StockMovement
    {
        return DB::transaction(function () use ($dto): StockMovement {
            $this->ensureBinNotFrozen($dto->binId);
            $balance = $this->lockOrCreateBalance($dto->warehouseId, $dto->binId, $dto->productId, $dto->batchId);
            $product = Product::query()->findOrFail($dto->productId);

            $qtyBefore = (float) $balance->qty_on_hand;
            $qtyAfter = $qtyBefore + $dto->qtyChange;
            $allocated = (float) $balance->qty_allocated;

            if ($qtyAfter < 0) {
                $bin = Bin::query()->findOrFail($dto->binId);
                throw InsufficientStockException::forProduct($product->sku, abs($dto->qtyChange), $qtyBefore, $bin->code);
            }

            if ($qtyAfter < $allocated) {
                throw InsufficientStockException::allocationExceedsOnHand($product->sku, $qtyAfter, $allocated);
            }

            $balance->qty_on_hand = $qtyAfter;
            $balance->save();

            return $this->insertMovement($dto, $qtyBefore, $dto->qtyChange, $qtyAfter);
        });
    }

    private function ensureBinNotFrozen(int $binId): void
    {
        $bin = Bin::query()->findOrFail($binId);

        if ($bin->is_frozen) {
            throw BinFrozenException::forBin($bin->code);
        }
    }

    private function lockOrCreateBalance(int $warehouseId, int $binId, int $productId, ?int $batchId): InventoryBalance
    {
        $query = InventoryBalance::query()
            ->where('warehouse_id', $warehouseId)
            ->where('bin_id', $binId)
            ->where('product_id', $productId);

        if ($batchId === null) {
            $query->whereNull('batch_id');
        } else {
            $query->where('batch_id', $batchId);
        }

        $balance = $query->lockForUpdate()->first();

        if ($balance !== null) {
            return $balance;
        }

        return InventoryBalance::query()->create([
            'warehouse_id' => $warehouseId,
            'bin_id' => $binId,
            'product_id' => $productId,
            'batch_id' => $batchId,
            'qty_on_hand' => 0,
            'qty_allocated' => 0,
            'qty_quarantine' => 0,
        ]);
    }

    private function insertMovement(
        StockMutationDTO $dto,
        float $qtyBefore,
        float $qtyChange,
        float $qtyAfter,
    ): StockMovement {
        return StockMovement::query()->create([
            'movement_number' => DocumentNumberGenerator::generate('MOV'),
            'warehouse_id' => $dto->warehouseId,
            'bin_id' => $dto->binId,
            'product_id' => $dto->productId,
            'batch_id' => $dto->batchId,
            'movement_type' => $dto->movementType,
            'qty_before' => $qtyBefore,
            'qty_change' => $qtyChange,
            'qty_after' => $qtyAfter,
            'reference_type' => $dto->referenceType,
            'reference_id' => $dto->referenceId,
            'notes' => $dto->notes,
            'created_by' => $dto->actorId,
            'created_at' => now(),
        ]);
    }
}

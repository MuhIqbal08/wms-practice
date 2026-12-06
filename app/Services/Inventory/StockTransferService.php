<?php

declare(strict_types=1);

namespace App\Services\Inventory;

use App\DTOs\Inventory\CreateTransferDTO;
use App\DTOs\Inventory\StockMutationDTO;
use App\Enums\MovementType;
use App\Enums\TransferStatus;
use App\Enums\TransferType;
use App\Exceptions\InvalidStateTransitionException;
use App\Models\Bin;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Support\DocumentNumberGenerator;
use Illuminate\Support\Facades\DB;

class StockTransferService
{
    public function __construct(
        private readonly StockLedgerService $stockLedgerService,
    ) {}

    public function executeTransfer(CreateTransferDTO $dto): StockTransfer
    {
        return DB::transaction(function () use ($dto): StockTransfer {
            $isBinToBin = $dto->type === TransferType::BIN_TO_BIN;
            $status = $isBinToBin ? TransferStatus::COMPLETED : TransferStatus::IN_TRANSIT;

            $transfer = StockTransfer::query()->create([
                'transfer_number' => DocumentNumberGenerator::generate('TRF'),
                'source_warehouse_id' => $dto->sourceWarehouseId,
                'destination_warehouse_id' => $isBinToBin ? $dto->sourceWarehouseId : $dto->destinationWarehouseId,
                'type' => $dto->type,
                'status' => $status,
                'notes' => $dto->notes,
                'created_by' => $dto->actorId,
                'completed_by' => $isBinToBin ? $dto->actorId : null,
            ]);

            foreach ($dto->items as $item) {
                StockTransferItem::query()->create([
                    'stock_transfer_id' => $transfer->id,
                    'product_id' => $item['product_id'],
                    'batch_id' => $item['batch_id'],
                    'source_bin_id' => $item['source_bin_id'],
                    'destination_bin_id' => $item['destination_bin_id'],
                    'qty' => $item['qty'],
                ]);

                if ($isBinToBin) {
                    if ($item['destination_bin_id'] === null) {
                        throw new InvalidStateTransitionException('Destination bin is required for Bin-to-Bin transfer.');
                    }

                    $this->stockLedgerService->transferStock(
                        warehouseId: $dto->sourceWarehouseId,
                        fromBinId: $item['source_bin_id'],
                        toBinId: $item['destination_bin_id'],
                        productId: $item['product_id'],
                        batchId: $item['batch_id'],
                        qty: $item['qty'],
                        referenceType: 'transfer',
                        referenceId: $transfer->id,
                        actorId: $dto->actorId,
                        outType: MovementType::TRANSFER_OUT,
                        inType: MovementType::TRANSFER_IN,
                        notes: "Bin transfer via {$transfer->transfer_number}",
                    );
                } else {
                    $this->stockLedgerService->recordOutbound(
                        new StockMutationDTO(
                            warehouseId: $dto->sourceWarehouseId,
                            binId: $item['source_bin_id'],
                            productId: $item['product_id'],
                            batchId: $item['batch_id'],
                            movementType: MovementType::TRANSFER_OUT,
                            qtyChange: $item['qty'],
                            referenceType: 'transfer',
                            referenceId: $transfer->id,
                            actorId: $dto->actorId,
                            notes: "Inter-warehouse dispatch via {$transfer->transfer_number}",
                        ),
                    );
                }
            }

            return $transfer;
        });
    }

    /**
     * Complete an in-transit inter-warehouse transfer at the destination warehouse.
     *
     * @param  array<int, int>  $destinationBins  Map of transfer_item_id => destination_bin_id
     */
    public function receiveInterWarehouseTransfer(int $transferId, array $destinationBins, int $actorId): StockTransfer
    {
        return DB::transaction(function () use ($transferId, $destinationBins, $actorId): StockTransfer {
            $transfer = StockTransfer::query()
                ->with('items')
                ->lockForUpdate()
                ->findOrFail($transferId);

            if ($transfer->status !== TransferStatus::IN_TRANSIT) {
                throw InvalidStateTransitionException::between(
                    $transfer->status,
                    TransferStatus::COMPLETED,
                    $transfer->transfer_number,
                );
            }

            foreach ($transfer->items as $item) {
                $destBinId = $destinationBins[$item->id] ?? $item->destination_bin_id;

                if ($destBinId === null) {
                    $destBinId = Bin::query()
                        ->where('warehouse_id', $transfer->destination_warehouse_id)
                        ->where('is_active', true)
                        ->where('is_frozen', false)
                        ->orderBy('pick_sequence')
                        ->value('id');
                }

                if ($destBinId === null) {
                    throw new InvalidStateTransitionException('No active destination bin available.');
                }

                $item->update(['destination_bin_id' => $destBinId]);

                $this->stockLedgerService->recordInbound(
                    new StockMutationDTO(
                        warehouseId: $transfer->destination_warehouse_id,
                        binId: (int) $destBinId,
                        productId: $item->product_id,
                        batchId: $item->batch_id,
                        movementType: MovementType::TRANSFER_IN,
                        qtyChange: (float) $item->qty,
                        referenceType: 'transfer',
                        referenceId: $transfer->id,
                        actorId: $actorId,
                        notes: "Inter-warehouse receipt via {$transfer->transfer_number}",
                    ),
                );
            }

            $transfer->status = $transfer->status->transitionTo(TransferStatus::COMPLETED, $transfer->transfer_number);
            $transfer->completed_by = $actorId;
            $transfer->save();

            return $transfer;
        });
    }
}

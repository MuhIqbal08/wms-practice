<?php

declare(strict_types=1);

namespace App\Services\Inbound;

use App\DTOs\Inbound\QcInspectionDTO;
use App\Enums\InboundStatus;
use App\Enums\QcStatus;
use App\Exceptions\QuarantineStockException;
use App\Models\PutawayTask;
use App\Models\QcInspection;
use App\Services\Inventory\StockLedgerService;
use App\Support\DocumentNumberGenerator;
use Illuminate\Support\Facades\DB;

class QcInspectionService
{
    public function __construct(
        private readonly StockLedgerService $stockLedgerService,
    ) {}

    public function inspect(QcInspectionDTO $dto): QcInspection
    {
        return DB::transaction(function () use ($dto): QcInspection {
            $qc = QcInspection::query()
                ->with(['goodsReceiptItem.goodsReceipt', 'product'])
                ->lockForUpdate()
                ->findOrFail($dto->qcInspectionId);

            $totalAllocated = $dto->passedQty + $dto->quarantineQty + $dto->rejectedQty;
            $inspectedQty = (float) $qc->inspected_qty;

            if (abs($totalAllocated - $inspectedQty) > 0.0001) {
                throw new QuarantineStockException(
                    sprintf('QC quantities (%.4f) must equal inspected quantity (%.4f).', $totalAllocated, $inspectedQty),
                );
            }

            $grnItem = $qc->goodsReceiptItem;
            $binId = (int) $grnItem->staging_bin_id;

            if ($dto->passedQty > 0) {
                $this->stockLedgerService->moveQuarantineStock(
                    warehouseId: $qc->warehouse_id,
                    binId: $binId,
                    productId: $qc->product_id,
                    batchId: $qc->batch_id,
                    qty: $dto->passedQty,
                    toAvailable: true,
                    referenceType: 'qc_inspection',
                    referenceId: $qc->id,
                    actorId: $dto->inspectorId,
                    notes: "QC Passed via {$qc->qc_number}",
                );

                PutawayTask::query()->create([
                    'task_number' => DocumentNumberGenerator::generate('PUT'),
                    'warehouse_id' => $qc->warehouse_id,
                    'goods_receipt_item_id' => $grnItem->id,
                    'product_id' => $qc->product_id,
                    'batch_id' => $qc->batch_id,
                    'source_bin_id' => $binId,
                    'qty_to_putaway' => $dto->passedQty,
                    'qty_putaway' => 0,
                    'status' => 'PENDING',
                ]);
            }

            if ($dto->rejectedQty > 0) {
                $this->stockLedgerService->moveQuarantineStock(
                    warehouseId: $qc->warehouse_id,
                    binId: $binId,
                    productId: $qc->product_id,
                    batchId: $qc->batch_id,
                    qty: $dto->rejectedQty,
                    toAvailable: false,
                    referenceType: 'qc_inspection',
                    referenceId: $qc->id,
                    actorId: $dto->inspectorId,
                    notes: $dto->failureReason ?? "QC Rejected via {$qc->qc_number}",
                );
            }

            $qcStatus = match (true) {
                $dto->quarantineQty > 0 => QcStatus::QUARANTINE,
                $dto->passedQty > 0 => QcStatus::PASSED,
                default => QcStatus::REJECTED,
            };

            $qc->update([
                'passed_qty' => $dto->passedQty,
                'rejected_qty' => $dto->rejectedQty,
                'status' => $qcStatus,
                'failure_reason' => $dto->failureReason,
                'inspected_by' => $dto->inspectorId,
                'inspected_at' => now(),
            ]);

            $grnItem->update([
                'qc_passed_qty' => $dto->passedQty,
                'qc_rejected_qty' => $dto->rejectedQty,
            ]);

            $grn = $grnItem->goodsReceipt;
            if ($grn->status === InboundStatus::QC_PENDING) {
                $nextStatus = $dto->passedQty > 0 ? InboundStatus::PUTAWAY_PENDING : InboundStatus::COMPLETED;
                $grn->status = $grn->status->transitionTo($nextStatus, $grn->grn_number);
                $grn->save();
            }

            return $qc;
        });
    }
}

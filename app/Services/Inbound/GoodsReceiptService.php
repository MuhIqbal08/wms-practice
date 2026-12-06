<?php

declare(strict_types=1);

namespace App\Services\Inbound;

use App\DTOs\Inbound\ReceiveGoodsDTO;
use App\DTOs\Inventory\StockMutationDTO;
use App\Enums\InboundStatus;
use App\Enums\MovementType;
use App\Enums\QcStatus;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PutawayTask;
use App\Models\QcInspection;
use App\Services\Inventory\StockLedgerService;
use App\Support\DocumentNumberGenerator;
use Illuminate\Support\Facades\DB;

class GoodsReceiptService
{
    public function __construct(
        private readonly StockLedgerService $stockLedgerService,
    ) {}

    public function receive(ReceiveGoodsDTO $dto): GoodsReceipt
    {
        return DB::transaction(function () use ($dto): GoodsReceipt {
            $grn = GoodsReceipt::query()->create([
                'grn_number' => DocumentNumberGenerator::generate('GRN'),
                'warehouse_id' => $dto->warehouseId,
                'purchase_order_id' => $dto->purchaseOrderId,
                'supplier_id' => $dto->supplierId,
                'expected_date' => now()->toDateString(),
                'received_at' => now(),
                'status' => InboundStatus::RECEIVING,
                'notes' => $dto->notes,
                'created_by' => $dto->actorId,
            ]);

            $anyRequiresQc = false;

            foreach ($dto->items as $itemData) {
                $product = Product::query()->findOrFail($itemData['product_id']);
                $receivedQty = (float) $itemData['received_qty'];

                $batch = null;
                if (! empty($itemData['batch_number'])) {
                    $batch = ProductBatch::query()->firstOrCreate(
                        [
                            'product_id' => $product->id,
                            'batch_number' => strtoupper(trim((string) $itemData['batch_number'])),
                        ],
                        [
                            'manufactured_date' => $itemData['manufactured_date'] ?? null,
                            'expiry_date' => $itemData['expiry_date'] ?? null,
                        ],
                    );
                }

                $expectedQty = $receivedQty;
                if ($itemData['purchase_order_item_id'] !== null) {
                    $poItem = PurchaseOrderItem::query()->find($itemData['purchase_order_item_id']);
                    if ($poItem !== null) {
                        $expectedQty = (float) $poItem->ordered_qty;
                        $poItem->increment('received_qty', $receivedQty);
                    }
                }

                $grnItem = GoodsReceiptItem::query()->create([
                    'goods_receipt_id' => $grn->id,
                    'purchase_order_item_id' => $itemData['purchase_order_item_id'],
                    'product_id' => $product->id,
                    'batch_id' => $batch?->id,
                    'expected_qty' => $expectedQty,
                    'received_qty' => $receivedQty,
                    'qc_passed_qty' => $product->requires_qc ? 0 : $receivedQty,
                    'qc_rejected_qty' => 0,
                    'putaway_qty' => 0,
                    'staging_bin_id' => $dto->stagingBinId,
                ]);

                $this->stockLedgerService->recordInbound(
                    new StockMutationDTO(
                        warehouseId: $dto->warehouseId,
                        binId: $dto->stagingBinId,
                        productId: $product->id,
                        batchId: $batch?->id,
                        movementType: $product->requires_qc ? MovementType::QC_QUARANTINE : MovementType::INBOUND_RECEIVE,
                        qtyChange: $receivedQty,
                        referenceType: 'goods_receipt',
                        referenceId: $grn->id,
                        actorId: $dto->actorId,
                        notes: "Received via {$grn->grn_number}",
                    ),
                    toQuarantine: $product->requires_qc,
                );

                if ($product->requires_qc) {
                    $anyRequiresQc = true;
                    QcInspection::query()->create([
                        'qc_number' => DocumentNumberGenerator::generate('QC'),
                        'warehouse_id' => $dto->warehouseId,
                        'goods_receipt_item_id' => $grnItem->id,
                        'product_id' => $product->id,
                        'batch_id' => $batch?->id,
                        'inspected_qty' => $receivedQty,
                        'passed_qty' => 0,
                        'rejected_qty' => 0,
                        'status' => QcStatus::QUARANTINE,
                        'inspected_by' => $dto->actorId,
                        'inspected_at' => now(),
                    ]);
                } else {
                    PutawayTask::query()->create([
                        'task_number' => DocumentNumberGenerator::generate('PUT'),
                        'warehouse_id' => $dto->warehouseId,
                        'goods_receipt_item_id' => $grnItem->id,
                        'product_id' => $product->id,
                        'batch_id' => $batch?->id,
                        'source_bin_id' => $dto->stagingBinId,
                        'qty_to_putaway' => $receivedQty,
                        'qty_putaway' => 0,
                        'status' => 'PENDING',
                    ]);
                }
            }

            $nextStatus = $anyRequiresQc ? InboundStatus::QC_PENDING : InboundStatus::PUTAWAY_PENDING;
            $grn->status = $grn->status->transitionTo($nextStatus, $grn->grn_number);
            $grn->save();

            if ($dto->purchaseOrderId !== null) {
                PurchaseOrder::query()
                    ->where('id', $dto->purchaseOrderId)
                    ->update(['status' => $nextStatus->value]);
            }

            return $grn;
        });
    }
}

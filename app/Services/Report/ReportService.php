<?php

declare(strict_types=1);

namespace App\Services\Report;

use App\Enums\MovementType;
use App\Models\InventoryBalance;
use App\Models\StockMovement;

class ReportService
{
    /**
     * Build operational reports (Stock Aging/FEFO, Fast/Slow Moving, Inventory Valuation).
     *
     * @return array{
     *     totalValuation: float,
     *     nearExpiryQty: float,
     *     agingRows: list<array{sku: string, name: string, batch: string, exp: string, days_left: int|null, qty: float, bucket: string}>,
     *     velocityRows: list<array{sku: string, name: string, outbound_30d: float, class: string}>,
     *     valuationRows: list<array{category: string, skus: int, qty: float, value: float}>
     * }
     */
    public function getReportsData(int $warehouseId): array
    {
        $balances = InventoryBalance::query()
            ->with(['product', 'batch'])
            ->where('warehouse_id', $warehouseId)
            ->where('qty_on_hand', '>', 0)
            ->get();

        $agingRows = [];
        $nearExpiryQty = 0.0;
        $totalValuation = 0.0;
        $byCategory = [];

        foreach ($balances as $balance) {
            $qty = (float) $balance->qty_on_hand;
            $unitCost = (float) $balance->product->unit_cost;
            $totalValuation += $qty * $unitCost;

            $cat = $balance->product->category ?? 'Uncategorized';
            if (! isset($byCategory[$cat])) {
                $byCategory[$cat] = ['category' => $cat, 'skus' => [], 'qty' => 0.0, 'value' => 0.0];
            }
            $byCategory[$cat]['skus'][$balance->product_id] = true;
            $byCategory[$cat]['qty'] += $qty;
            $byCategory[$cat]['value'] += $qty * $unitCost;

            if ($balance->batch?->expiry_date !== null) {
                $daysLeft = (int) today()->diffInDays($balance->batch->expiry_date, false);
                if ($daysLeft <= 60) {
                    $nearExpiryQty += $qty;
                    $bucket = '0-60 Days (Critical)';
                } elseif ($daysLeft <= 90) {
                    $bucket = '61-90 Days (Warning)';
                } else {
                    $bucket = '> 90 Days (Healthy)';
                }

                $agingRows[] = [
                    'sku' => $balance->product->sku,
                    'name' => $balance->product->name,
                    'batch' => $balance->batch->batch_number,
                    'exp' => $balance->batch->expiry_date->toDateString(),
                    'days_left' => $daysLeft,
                    'qty' => $qty,
                    'bucket' => $bucket,
                ];
            }
        }

        usort($agingRows, fn (array $a, array $b): int => ($a['days_left'] ?? 9999) <=> ($b['days_left'] ?? 9999));

        $valuationRows = [];
        foreach ($byCategory as $catData) {
            $valuationRows[] = [
                'category' => $catData['category'],
                'skus' => count($catData['skus']),
                'qty' => $catData['qty'],
                'value' => $catData['value'],
            ];
        }

        $velocityMovements = StockMovement::query()
            ->with('product')
            ->where('warehouse_id', $warehouseId)
            ->where('movement_type', MovementType::OUTBOUND_SHIP->value)
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('product_id, SUM(ABS(qty_change)) as total_out')
            ->groupBy('product_id')
            ->orderByDesc('total_out')
            ->get();

        $velocityRows = [];
        foreach ($velocityMovements as $mov) {
            $out = (float) $mov->total_out;
            $velocityRows[] = [
                'sku' => $mov->product->sku,
                'name' => $mov->product->name,
                'outbound_30d' => $out,
                'class' => $out >= 100 ? 'FAST MOVING' : 'SLOW MOVING',
            ];
        }

        return [
            'totalValuation' => $totalValuation,
            'nearExpiryQty' => $nearExpiryQty,
            'agingRows' => $agingRows,
            'velocityRows' => $velocityRows,
            'valuationRows' => $valuationRows,
        ];
    }
}

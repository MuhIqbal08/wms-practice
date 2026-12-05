<?php

declare(strict_types=1);

namespace App\Services\Report;

use App\Enums\InboundStatus;
use App\Models\Bin;
use App\Models\InventoryBalance;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\Supplier;

class DashboardService
{
    /**
     * Build 8 KPI metrics and Low Stock / Near-Expiry watchlist for a warehouse without N+1 queries.
     *
     * @return array{
     *     kpis: list<array{value: string, label: string, color: string, icon: string}>,
     *     alerts: list<array{sku: string, name: string, batch: string, bin: string, available: float, min: float, expiry: string, status: string}>
     * }
     */
    public function getDashboardData(int $warehouseId): array
    {
        $activeBinsCount = Bin::query()
            ->where('warehouse_id', $warehouseId)
            ->where('is_active', true)
            ->count();

        $activeSkusCount = Product::query()
            ->where('is_active', true)
            ->count();

        $balanceTotals = InventoryBalance::query()
            ->where('warehouse_id', $warehouseId)
            ->selectRaw('COALESCE(SUM(qty_on_hand - qty_allocated), 0) as total_available')
            ->first();

        $totalAvailable = (float) ($balanceTotals?->total_available ?? 0);

        $activeSuppliersCount = Supplier::query()
            ->where('is_active', true)
            ->count();

        $pendingInboundCount = PurchaseOrder::query()
            ->where('warehouse_id', $warehouseId)
            ->whereIn('status', [
                InboundStatus::DRAFT->value,
                InboundStatus::SCHEDULED->value,
                InboundStatus::RECEIVING->value,
            ])
            ->count();

        $valuationRow = InventoryBalance::query()
            ->join('products', 'products.id', '=', 'inventory_balances.product_id')
            ->where('inventory_balances.warehouse_id', $warehouseId)
            ->selectRaw('COALESCE(SUM(inventory_balances.qty_on_hand * products.unit_cost), 0) as total_value')
            ->first();

        $totalValuation = (float) ($valuationRow?->total_value ?? 0);

        $outboundTodayCount = SalesOrder::query()
            ->where('warehouse_id', $warehouseId)
            ->whereDate('created_at', today())
            ->count();

        $nearExpiryThreshold = today()->addDays(90)->toDateString();

        $alertBalances = InventoryBalance::query()
            ->with(['product', 'batch', 'bin'])
            ->where('warehouse_id', $warehouseId)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->where(function ($query) use ($nearExpiryThreshold): void {
                $query->whereHas('batch', fn ($b) => $b->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', $nearExpiryThreshold))
                    ->orWhereRaw('(inventory_balances.qty_on_hand - inventory_balances.qty_allocated) < (SELECT min_stock_alert FROM products WHERE products.id = inventory_balances.product_id)');
            })
            ->limit(15)
            ->get();

        $alerts = [];
        foreach ($alertBalances as $balance) {
            $available = max(0.0, (float) $balance->qty_on_hand - (float) $balance->qty_allocated);
            $minAlert = (float) $balance->product->min_stock_alert;
            $expiryDate = $balance->batch?->expiry_date;
            $isNearExpiry = $expiryDate !== null && $expiryDate->lte(today()->addDays(90));

            $alerts[] = [
                'sku' => $balance->product->sku,
                'name' => $balance->product->name,
                'batch' => $balance->batch?->batch_number ?? 'NON-BATCH',
                'bin' => $balance->bin->code,
                'available' => $available,
                'min' => $minAlert,
                'expiry' => $expiryDate !== null ? $expiryDate->toDateString() : '-',
                'status' => $isNearExpiry ? 'NEAR_EXPIRY' : 'LOW_STOCK',
            ];
        }

        $kpis = [
            ['value' => number_format($activeBinsCount), 'label' => 'Total Active Bins', 'color' => 'amber', 'icon' => 'bins'],
            ['value' => number_format($activeSkusCount), 'label' => 'Total Active SKUs', 'color' => 'blue', 'icon' => 'skus'],
            ['value' => number_format($totalAvailable, 0), 'label' => 'Total Available Stock', 'color' => 'teal', 'icon' => 'stock'],
            ['value' => number_format($activeSuppliersCount), 'label' => 'Active Suppliers', 'color' => 'orange', 'icon' => 'suppliers'],
            ['value' => number_format($pendingInboundCount), 'label' => 'Pending Inbound (PO/ASN)', 'color' => 'rose', 'icon' => 'inbound'],
            ['value' => 'Rp '.$this->formatCompactCurrency($totalValuation), 'label' => 'Total Inventory Value', 'color' => 'slate', 'icon' => 'value'],
            ['value' => number_format($outboundTodayCount), 'label' => 'Outbound Orders Today', 'color' => 'purple', 'icon' => 'outbound'],
            ['value' => number_format(count($alerts)), 'label' => 'Low Stock / Near-Expiry', 'color' => 'rose', 'icon' => 'alert'],
        ];

        return [
            'kpis' => $kpis,
            'alerts' => $alerts,
        ];
    }

    private function formatCompactCurrency(float $amount): string
    {
        if ($amount >= 1_000_000_000) {
            return number_format($amount / 1_000_000_000, 2).'B';
        }
        if ($amount >= 1_000_000) {
            return number_format($amount / 1_000_000, 1).'M';
        }

        return number_format($amount, 0, ',', '.');
    }
}

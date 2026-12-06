<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\InventoryBalance;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryBalanceController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->can('inventory.balance.view'), 403);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $query = InventoryBalance::query()
            ->with(['warehouse', 'bin.rack.zone', 'product', 'batch'])
            ->where('warehouse_id', $warehouseId);

        if ($request->filled('zone_id')) {
            $zoneId = (int) $request->input('zone_id');
            $query->whereHas('bin.rack', fn ($q) => $q->where('zone_id', $zoneId));
        }

        if ($request->filled('search')) {
            $term = '%'.trim((string) $request->input('search')).'%';
            $query->where(function ($q) use ($term): void {
                $q->whereHas('product', fn ($p) => $p->where('sku', 'like', $term)->orWhere('name', 'like', $term))
                    ->orWhereHas('batch', fn ($b) => $b->where('batch_number', 'like', $term));
            });
        }

        $balances = $query->orderBy('bin_id')->paginate(20)->withQueryString();
        $zones = Zone::query()->where('warehouse_id', $warehouseId)->orderBy('code')->get();

        return view('inventory.balances.index', [
            'balances' => $balances,
            'zones' => $zones,
        ]);
    }
}

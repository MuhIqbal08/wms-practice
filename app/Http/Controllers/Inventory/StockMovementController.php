<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->can('inventory.ledger.view'), 403);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $query = StockMovement::query()
            ->with(['bin', 'product', 'batch', 'creator'])
            ->where('warehouse_id', $warehouseId);

        if ($request->filled('movement_type')) {
            $query->where('movement_type', $request->input('movement_type'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        if ($request->filled('search')) {
            $term = '%'.trim((string) $request->input('search')).'%';
            $query->whereHas('product', fn ($p) => $p->where('sku', 'like', $term)->orWhere('name', 'like', $term));
        }

        $movements = $query->orderByDesc('id')->paginate(25)->withQueryString();

        return view('inventory.movements.index', [
            'movements' => $movements,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\RejectAdjustmentRequest;
use App\Http\Requests\Inventory\StoreAdjustmentRequest;
use App\Models\Bin;
use App\Models\Product;
use App\Models\StockAdjustment;
use App\Services\Inventory\StockAdjustmentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockAdjustmentController extends Controller
{
    public function __construct(
        private readonly StockAdjustmentService $adjustmentService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', StockAdjustment::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $adjustments = StockAdjustment::query()
            ->with(['warehouse', 'requester', 'approver', 'items.product', 'items.bin'])
            ->where('warehouse_id', $warehouseId)
            ->orderByDesc('id')
            ->get();

        $bins = Bin::query()->where('warehouse_id', $warehouseId)->where('is_active', true)->orderBy('code')->get();
        $products = Product::query()->where('is_active', true)->orderBy('sku')->get();

        return view('inventory.adjustments.index', [
            'adjustments' => $adjustments,
            'bins' => $bins,
            'products' => $products,
        ]);
    }

    public function store(StoreAdjustmentRequest $request): RedirectResponse
    {
        $this->authorize('create', StockAdjustment::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $adjustment = $this->adjustmentService->requestAdjustment(
            $request->toDto($warehouseId, (int) $request->user()->id),
        );

        return redirect()
            ->route('inventory.adjustments.index')
            ->with('success', "Adjustment request [{$adjustment->adjustment_number}] submitted for approval.");
    }

    public function approve(Request $request, StockAdjustment $stockAdjustment): RedirectResponse
    {
        $this->authorize('approve', $stockAdjustment);

        try {
            $this->adjustmentService->approve($stockAdjustment->id, (int) $request->user()->id);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('inventory.adjustments.index')
            ->with('success', "Adjustment [{$stockAdjustment->adjustment_number}] approved and posted to ledger.");
    }

    public function reject(RejectAdjustmentRequest $request, StockAdjustment $stockAdjustment): RedirectResponse
    {
        $this->authorize('reject', $stockAdjustment);

        try {
            $this->adjustmentService->reject(
                $stockAdjustment->id,
                (int) $request->user()->id,
                (string) $request->validated('rejection_reason'),
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('inventory.adjustments.index')
            ->with('success', "Adjustment [{$stockAdjustment->adjustment_number}] rejected.");
    }
}

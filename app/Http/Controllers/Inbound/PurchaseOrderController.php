<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inbound;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inbound\StorePurchaseOrderRequest;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Services\Inbound\PurchaseOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseOrderController extends Controller
{
    public function __construct(
        private readonly PurchaseOrderService $purchaseOrderService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', PurchaseOrder::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $purchaseOrders = PurchaseOrder::query()
            ->with(['supplier', 'warehouse'])
            ->withCount('items')
            ->where('warehouse_id', $warehouseId)
            ->orderByDesc('id')
            ->get();

        return view('inbound.po.index', [
            'purchaseOrders' => $purchaseOrders,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', PurchaseOrder::class);

        $suppliers = Supplier::query()->where('is_active', true)->orderBy('code')->get();
        $products = Product::query()->where('is_active', true)->orderBy('sku')->get();

        return view('inbound.po.create', [
            'suppliers' => $suppliers,
            'products' => $products,
        ]);
    }

    public function store(StorePurchaseOrderRequest $request): RedirectResponse
    {
        $this->authorize('create', PurchaseOrder::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');
        $po = $this->purchaseOrderService->create($request->toDto($warehouseId, (int) $request->user()->id));

        return redirect()
            ->route('inbound.po.show', $po)
            ->with('success', "Purchase Order [{$po->po_number}] scheduled successfully.");
    }

    public function show(PurchaseOrder $purchaseOrder): View
    {
        $this->authorize('view', $purchaseOrder);

        $purchaseOrder->load(['supplier', 'warehouse', 'items.product']);

        return view('inbound.po.show', [
            'purchaseOrder' => $purchaseOrder,
        ]);
    }
}

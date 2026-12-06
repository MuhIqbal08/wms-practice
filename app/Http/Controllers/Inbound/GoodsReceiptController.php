<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inbound;

use App\Enums\ZoneType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inbound\StoreGoodsReceiptRequest;
use App\Models\Bin;
use App\Models\GoodsReceipt;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Services\Inbound\GoodsReceiptService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GoodsReceiptController extends Controller
{
    public function __construct(
        private readonly GoodsReceiptService $goodsReceiptService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', GoodsReceipt::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $receipts = GoodsReceipt::query()
            ->with(['purchaseOrder', 'supplier'])
            ->withCount('items')
            ->where('warehouse_id', $warehouseId)
            ->orderByDesc('id')
            ->get();

        return view('inbound.receipts.index', [
            'receipts' => $receipts,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', GoodsReceipt::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $purchaseOrders = PurchaseOrder::query()
            ->with(['supplier', 'items.product'])
            ->where('warehouse_id', $warehouseId)
            ->orderByDesc('id')
            ->get();

        $suppliers = Supplier::query()->where('is_active', true)->orderBy('code')->get();
        $products = Product::query()->where('is_active', true)->orderBy('sku')->get();

        $stagingBins = Bin::query()
            ->where('warehouse_id', $warehouseId)
            ->where('is_active', true)
            ->whereHas('rack.zone', fn ($q) => $q->where('type', ZoneType::RECEIVING))
            ->orderBy('code')
            ->get();

        return view('inbound.receipts.create', [
            'purchaseOrders' => $purchaseOrders,
            'suppliers' => $suppliers,
            'products' => $products,
            'stagingBins' => $stagingBins,
        ]);
    }

    public function store(StoreGoodsReceiptRequest $request): RedirectResponse
    {
        $this->authorize('create', GoodsReceipt::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        try {
            $grn = $this->goodsReceiptService->receive(
                $request->toDto($warehouseId, (int) $request->user()->id),
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('inbound.orders.index')
            ->with('success', "Goods Receipt [{$grn->grn_number}] recorded and posted to stock ledger.");
    }
}

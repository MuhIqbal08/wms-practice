<?php

declare(strict_types=1);

namespace App\Http\Controllers\Outbound;

use App\Http\Controllers\Controller;
use App\Http\Requests\Outbound\StoreSalesOrderRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Services\Outbound\SalesOrderService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesOrderController extends Controller
{
    public function __construct(
        private readonly SalesOrderService $salesOrderService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', SalesOrder::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $orders = SalesOrder::query()
            ->with(['warehouse', 'customer'])
            ->withCount('items')
            ->where('warehouse_id', $warehouseId)
            ->orderByDesc('id')
            ->get();

        return view('outbound.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', SalesOrder::class);

        $customers = Customer::query()->where('is_active', true)->orderBy('code')->get();
        $products = Product::query()->where('is_active', true)->orderBy('sku')->get();

        return view('outbound.orders.create', [
            'customers' => $customers,
            'products' => $products,
        ]);
    }

    public function store(StoreSalesOrderRequest $request): RedirectResponse
    {
        $this->authorize('create', SalesOrder::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        try {
            $salesOrder = $this->salesOrderService->createAndAllocate(
                $request->toDto($warehouseId, (int) $request->user()->id),
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('outbound.orders.show', $salesOrder)
            ->with('success', "Sales Order [{$salesOrder->so_number}] created and allocated via FEFO/FIFO.");
    }

    public function show(SalesOrder $salesOrder): View
    {
        $this->authorize('view', $salesOrder);

        $salesOrder->load([
            'warehouse',
            'customer',
            'items.product',
            'pickLists.items.bin',
            'pickLists.items.batch',
        ]);

        return view('outbound.orders.show', [
            'salesOrder' => $salesOrder,
        ]);
    }

    public function cancel(SalesOrder $salesOrder): RedirectResponse
    {
        $this->authorize('cancel', $salesOrder);

        try {
            $this->salesOrderService->cancel($salesOrder->id);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('outbound.orders.show', $salesOrder)
            ->with('success', "Sales Order [{$salesOrder->so_number}] cancelled and stock allocations released.");
    }
}

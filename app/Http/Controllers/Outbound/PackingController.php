<?php

declare(strict_types=1);

namespace App\Http\Controllers\Outbound;

use App\Enums\OutboundStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Outbound\PackOrderRequest;
use App\Models\SalesOrder;
use App\Services\Outbound\PackingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackingController extends Controller
{
    public function __construct(
        private readonly PackingService $packingService,
    ) {}

    public function index(Request $request): View
    {
        abort_unless($request->user()?->can('packing.view'), 403);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $orders = SalesOrder::query()
            ->with(['items', 'deliveryOrders'])
            ->where('warehouse_id', $warehouseId)
            ->whereIn('status', [
                OutboundStatus::PICKED->value,
                OutboundStatus::PACKING->value,
                OutboundStatus::PACKED->value,
            ])
            ->orderByDesc('id')
            ->get();

        return view('outbound.packing.index', [
            'orders' => $orders,
        ]);
    }

    public function show(Request $request, SalesOrder $salesOrder): View
    {
        abort_unless($request->user()?->can('packing.view') && $request->user()?->hasWarehouseAccess($salesOrder->warehouse_id), 403);

        $salesOrder->load('items.product');

        return view('outbound.packing.pack', [
            'salesOrder' => $salesOrder,
        ]);
    }

    public function store(PackOrderRequest $request, SalesOrder $salesOrder): RedirectResponse
    {
        try {
            $deliveryOrder = $this->packingService->packOrder(
                $request->toDto($salesOrder->id, (int) $request->user()->id),
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('outbound.shipping.show', $deliveryOrder)
            ->with('success', "Order packed and Delivery Order [{$deliveryOrder->do_number}] generated.");
    }
}

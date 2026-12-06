<?php

declare(strict_types=1);

namespace App\Http\Controllers\Outbound;

use App\Http\Controllers\Controller;
use App\Http\Requests\Outbound\DispatchOrderRequest;
use App\Models\DeliveryOrder;
use App\Services\Outbound\ShippingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShippingController extends Controller
{
    public function __construct(
        private readonly ShippingService $shippingService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', DeliveryOrder::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $deliveryOrders = DeliveryOrder::query()
            ->with(['salesOrder'])
            ->where('warehouse_id', $warehouseId)
            ->orderByDesc('id')
            ->get();

        return view('outbound.shipping.index', [
            'deliveryOrders' => $deliveryOrders,
        ]);
    }

    public function show(DeliveryOrder $deliveryOrder): View
    {
        $this->authorize('view', $deliveryOrder);

        $deliveryOrder->load([
            'warehouse',
            'salesOrder.items.product',
            'salesOrder.pickLists.items.batch',
            'salesOrder.pickLists.items.product',
        ]);

        return view('outbound.shipping.show', [
            'deliveryOrder' => $deliveryOrder,
        ]);
    }

    public function dispatch(DispatchOrderRequest $request, DeliveryOrder $deliveryOrder): RedirectResponse
    {
        $this->authorize('dispatch', $deliveryOrder);

        try {
            $this->shippingService->dispatch(
                $request->toDto($deliveryOrder->id, (int) $request->user()->id),
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('outbound.shipping.show', $deliveryOrder)
            ->with('success', "Delivery Order [{$deliveryOrder->do_number}] dispatched and stock deducted permanently.");
    }

    public function printSuratJalan(DeliveryOrder $deliveryOrder): View
    {
        $this->authorize('view', $deliveryOrder);

        $deliveryOrder->load([
            'warehouse',
            'dispatcher',
            'salesOrder.customer',
            'salesOrder.pickLists.items.product',
            'salesOrder.pickLists.items.batch',
        ]);

        return view('outbound.shipping.surat-jalan', [
            'deliveryOrder' => $deliveryOrder,
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Controllers\Outbound;

use App\Http\Controllers\Controller;
use App\Http\Requests\Outbound\ConfirmPickItemRequest;
use App\Models\PickList;
use App\Services\Outbound\PickingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PickingController extends Controller
{
    public function __construct(
        private readonly PickingService $pickingService,
    ) {}

    public function index(Request $request): View
    {
        abort_unless($request->user()?->can('picking.view'), 403);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $pickLists = PickList::query()
            ->with(['salesOrder', 'assignee'])
            ->withCount('items')
            ->where('warehouse_id', $warehouseId)
            ->orderByDesc('id')
            ->get();

        return view('outbound.picking.index', [
            'pickLists' => $pickLists,
        ]);
    }

    public function execute(Request $request, PickList $pickList): View
    {
        abort_unless($request->user()?->can('picking.view') && $request->user()?->hasWarehouseAccess($pickList->warehouse_id), 403);

        $pickList->load([
            'salesOrder',
            'items' => fn ($q) => $q->with(['bin', 'product', 'batch'])
                ->join('bins', 'bins.id', '=', 'pick_list_items.bin_id')
                ->orderBy('bins.pick_sequence')
                ->select('pick_list_items.*'),
        ]);

        return view('outbound.picking.execute', [
            'pickList' => $pickList,
        ]);
    }

    public function confirmItem(ConfirmPickItemRequest $request, PickList $pickList): RedirectResponse
    {
        try {
            $this->pickingService->confirmPickItem($request->toDto((int) $request->user()->id));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pick line confirmed.');
    }
}

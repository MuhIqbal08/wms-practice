<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\StoreTransferRequest;
use App\Models\Bin;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\StockTransfer;
use App\Models\Warehouse;
use App\Services\Inventory\StockTransferService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockTransferController extends Controller
{
    public function __construct(
        private readonly StockTransferService $transferService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', StockTransfer::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $transfers = StockTransfer::query()
            ->with(['sourceWarehouse', 'destinationWarehouse'])
            ->withCount('items')
            ->where(function ($q) use ($warehouseId): void {
                $q->where('source_warehouse_id', $warehouseId)
                    ->orWhere('destination_warehouse_id', $warehouseId);
            })
            ->orderByDesc('id')
            ->get();

        return view('inventory.transfers.index', [
            'transfers' => $transfers,
            'currentWarehouseId' => $warehouseId,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', StockTransfer::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $bins = Bin::query()
            ->where('warehouse_id', $warehouseId)
            ->where('is_active', true)
            ->where('is_frozen', false)
            ->orderBy('code')
            ->get();

        $warehouses = Warehouse::query()
            ->where('is_active', true)
            ->where('id', '!=', $warehouseId)
            ->orderBy('code')
            ->get();

        $products = Product::query()->where('is_active', true)->orderBy('sku')->get();
        $batches = ProductBatch::query()->orderBy('expiry_date')->get();

        return view('inventory.transfers.create', [
            'bins' => $bins,
            'warehouses' => $warehouses,
            'products' => $products,
            'batches' => $batches,
        ]);
    }

    public function store(StoreTransferRequest $request): RedirectResponse
    {
        $this->authorize('create', StockTransfer::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        try {
            $transfer = $this->transferService->executeTransfer(
                $request->toDto($warehouseId, (int) $request->user()->id),
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('inventory.transfers.index')
            ->with('success', "Stock Transfer [{$transfer->transfer_number}] processed.");
    }

    public function receive(Request $request, StockTransfer $stockTransfer): RedirectResponse
    {
        $this->authorize('receive', $stockTransfer);

        try {
            $this->transferService->receiveInterWarehouseTransfer(
                $stockTransfer->id,
                [],
                (int) $request->user()->id,
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('inventory.transfers.index')
            ->with('success', "Inter-warehouse transfer [{$stockTransfer->transfer_number}] received and completed.");
    }
}

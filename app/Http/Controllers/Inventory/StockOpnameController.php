<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\StoreOpnameRequest;
use App\Http\Requests\Inventory\SubmitBlindCountRequest;
use App\Models\StockOpname;
use App\Models\Zone;
use App\Services\Inventory\StockOpnameService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    public function __construct(
        private readonly StockOpnameService $opnameService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', StockOpname::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $opnames = StockOpname::query()
            ->with(['warehouse', 'zone'])
            ->withCount('items')
            ->where('warehouse_id', $warehouseId)
            ->orderByDesc('id')
            ->get();

        $zones = Zone::query()->where('warehouse_id', $warehouseId)->orderBy('code')->get();

        return view('inventory.opname.index', [
            'opnames' => $opnames,
            'zones' => $zones,
        ]);
    }

    public function store(StoreOpnameRequest $request): RedirectResponse
    {
        $this->authorize('create', StockOpname::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');
        $opname = $this->opnameService->createOpnameSession(
            $request->toDto($warehouseId, (int) $request->user()->id),
        );

        return redirect()
            ->route('inventory.opnames.index')
            ->with('success', "Opname session [{$opname->opname_number}] created.");
    }

    public function start(StockOpname $stockOpname): RedirectResponse
    {
        $this->authorize('review', $stockOpname);

        try {
            $this->opnameService->startCounting($stockOpname->id);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('inventory.opnames.index')
            ->with('success', "Opname [{$stockOpname->opname_number}] started. Involved bins are now frozen.");
    }

    public function count(StockOpname $stockOpname): View
    {
        $this->authorize('count', $stockOpname);

        // Blind count: never expose system_qty to the operator view.
        $items = $stockOpname->items()
            ->with(['bin', 'product', 'batch'])
            ->get(['id', 'stock_opname_id', 'bin_id', 'product_id', 'batch_id', 'counted_qty', 'counted_at']);

        return view('inventory.opname.count', [
            'opname' => $stockOpname,
            'items' => $items,
        ]);
    }

    public function submitCount(SubmitBlindCountRequest $request, StockOpname $stockOpname): RedirectResponse
    {
        $this->authorize('count', $stockOpname);

        $validated = $request->validated();
        $this->opnameService->submitBlindCount(
            (int) $validated['opname_item_id'],
            (float) $validated['counted_qty'],
            (int) $request->user()->id,
        );

        return back()->with('success', 'Blind count submitted.');
    }

    public function finalize(StockOpname $stockOpname): RedirectResponse
    {
        $this->authorize('review', $stockOpname);

        try {
            $discrepancies = $this->opnameService->finalizeReview($stockOpname->id);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        $count = count($discrepancies);

        return redirect()
            ->route('inventory.opnames.index')
            ->with('success', "Opname [{$stockOpname->opname_number}] finalized & bins unfrozen. Discrepancies found: {$count}.");
    }
}

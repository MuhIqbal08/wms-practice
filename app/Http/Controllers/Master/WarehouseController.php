<?php

declare(strict_types=1);

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreBinRequest;
use App\Http\Requests\Master\StoreWarehouseRequest;
use App\Models\Rack;
use App\Models\Warehouse;
use App\Services\Master\MasterDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function __construct(
        private readonly MasterDataService $masterDataService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Warehouse::class);

        $user = $request->user();
        $warehouses = $user->warehouses()
            ->withCount(['zones', 'bins'])
            ->orderBy('code')
            ->get();

        return view('master.warehouses.index', [
            'warehouses' => $warehouses,
        ]);
    }

    public function show(Warehouse $warehouse): View
    {
        $this->authorize('view', $warehouse);

        $warehouse->load([
            'zones' => fn ($q) => $q->orderBy('code'),
            'zones.racks' => fn ($q) => $q->orderBy('code'),
            'zones.racks.bins' => fn ($q) => $q->withCount('inventoryBalances')->orderBy('pick_sequence'),
        ]);

        $racks = Rack::query()
            ->whereHas('zone', fn ($q) => $q->where('warehouse_id', $warehouse->id))
            ->with('zone')
            ->orderBy('code')
            ->get();

        return view('master.warehouses.show', [
            'warehouse' => $warehouse,
            'racks' => $racks,
        ]);
    }

    public function store(StoreWarehouseRequest $request): RedirectResponse
    {
        $this->authorize('create', Warehouse::class);

        $warehouse = $this->masterDataService->createWarehouse($request->toDto());
        $request->user()?->warehouses()->attach($warehouse->id, ['is_default' => false]);

        return redirect()
            ->route('master.warehouses.index')
            ->with('success', "Warehouse [{$warehouse->code}] created successfully.");
    }

    public function storeBin(StoreBinRequest $request, Warehouse $warehouse): RedirectResponse
    {
        $this->authorize('update', $warehouse);

        $bin = $this->masterDataService->createBin($request->toDto($warehouse->id));

        return redirect()
            ->route('master.warehouses.show', $warehouse)
            ->with('success', "Bin [{$bin->code}] created successfully.");
    }
}

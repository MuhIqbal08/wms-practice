<?php

declare(strict_types=1);

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreSupplierRequest;
use App\Models\Supplier;
use App\Services\Master\MasterDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function __construct(
        private readonly MasterDataService $masterDataService,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Supplier::class);

        $suppliers = Supplier::query()->orderBy('code')->get();

        return view('master.suppliers.index', [
            'suppliers' => $suppliers,
        ]);
    }

    public function store(StoreSupplierRequest $request): RedirectResponse
    {
        $this->authorize('create', Supplier::class);

        $supplier = $this->masterDataService->createSupplier($request->toDto());

        return redirect()
            ->route('master.suppliers.index')
            ->with('success', "Supplier [{$supplier->code}] created successfully.");
    }
}

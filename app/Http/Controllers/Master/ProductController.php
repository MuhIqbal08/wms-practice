<?php

declare(strict_types=1);

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\UnitOfMeasure;
use App\Services\Master\MasterDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly MasterDataService $masterDataService,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Product::class);

        $products = Product::query()
            ->orderBy('sku')
            ->get();

        return view('master.products.index', [
            'products' => $products,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        $categories = Category::query()->where('is_active', true)->orderBy('name')->pluck('name', 'name')->all();
        $uoms = UnitOfMeasure::query()->where('is_active', true)->orderBy('code')->get(['code', 'name'])
            ->mapWithKeys(fn (UnitOfMeasure $u): array => [$u->code => "{$u->code} - {$u->name}"])
            ->all();

        return view('master.products.create', [
            'categories' => $categories,
            'uoms' => $uoms,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->authorize('create', Product::class);

        $product = $this->masterDataService->createProduct($request->toDto());

        return redirect()
            ->route('master.products.show', $product)
            ->with('success', "Product [{$product->sku}] created successfully.");
    }

    public function show(Product $product): View
    {
        $this->authorize('view', $product);

        $product->load([
            'uoms' => fn ($q) => $q->orderBy('uom_name'),
            'batches' => fn ($q) => $q->orderBy('expiry_date'),
            'inventoryBalances.bin',
            'inventoryBalances.batch',
        ]);

        return view('master.products.show', [
            'product' => $product,
        ]);
    }
}

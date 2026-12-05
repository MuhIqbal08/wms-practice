<?php

declare(strict_types=1);

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreCustomerRequest;
use App\Models\Customer;
use App\Services\Master\MasterDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(
        private readonly MasterDataService $masterDataService,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', Customer::class);

        $customers = Customer::query()->orderBy('code')->get();

        return view('master.customers.index', [
            'customers' => $customers,
        ]);
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $this->authorize('create', Customer::class);

        $customer = $this->masterDataService->createCustomer($request->toDto());

        return redirect()
            ->route('master.customers.index')
            ->with('success', "Customer [{$customer->code}] created successfully.");
    }
}

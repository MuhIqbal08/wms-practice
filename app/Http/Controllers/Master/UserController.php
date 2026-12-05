<?php

declare(strict_types=1);

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreUserRequest;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Master\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService,
    ) {}

    public function index(): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::query()
            ->with(['roles', 'warehouses'])
            ->orderBy('employee_code')
            ->get();

        $warehouses = Warehouse::query()
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        return view('master.users.index', [
            'users' => $users,
            'warehouses' => $warehouses,
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $user = $this->userService->createUser($request->toDto());

        return redirect()
            ->route('master.users.index')
            ->with('success', "User [{$user->email}] created successfully.");
    }
}

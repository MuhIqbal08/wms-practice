<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetWarehouseContext
{
    /**
     * Ensure an active warehouse context is set in the session and validated against user access.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return $next($request);
        }

        $accessibleWarehouses = $user->warehouses()
            ->where('warehouses.is_active', true)
            ->orderByDesc('warehouse_user.is_default')
            ->orderBy('warehouses.code')
            ->get();

        if ($accessibleWarehouses->isEmpty()) {
            abort(403, 'No active warehouse assigned to your account.');
        }

        $sessionWarehouseId = $request->session()->get('current_warehouse_id');
        $currentWarehouse = $accessibleWarehouses->firstWhere('id', $sessionWarehouseId);

        if ($currentWarehouse === null) {
            $currentWarehouse = $accessibleWarehouses->first();
            $request->session()->put('current_warehouse_id', $currentWarehouse->id);
        }

        $request->attributes->set('current_warehouse', $currentWarehouse);

        View::share('currentWarehouseModel', $currentWarehouse);
        View::share('currentWarehouseCode', $currentWarehouse->code);
        View::share('accessibleWarehouses', $accessibleWarehouses);

        return $next($request);
    }
}

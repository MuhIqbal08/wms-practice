<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'The provided credentials do not match our records.']);
        }

        $user = Auth::user();

        if ($user !== null && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Your account is currently inactive.']);
        }

        $request->session()->regenerate();

        if ($user !== null) {
            $user->forceFill(['last_login_at' => now()])->save();

            $defaultWarehouse = $user->warehouses()
                ->where('warehouses.is_active', true)
                ->orderByDesc('warehouse_user.is_default')
                ->first();

            if ($defaultWarehouse !== null) {
                $request->session()->put('current_warehouse_id', $defaultWarehouse->id);
            }
        }

        return redirect()->intended(route('dashboard.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function switchWarehouse(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'warehouse_id' => ['required', 'integer', 'exists:warehouses,id'],
        ]);

        $warehouseId = (int) $validated['warehouse_id'];
        $user = $request->user();

        if ($user === null || ! $user->hasWarehouseAccess($warehouseId)) {
            abort(403, 'You do not have access to the selected warehouse.');
        }

        $request->session()->put('current_warehouse_id', $warehouseId);

        return back()->with('success', 'Active warehouse switched successfully.');
    }
}

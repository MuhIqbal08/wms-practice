<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Fase 2 Static UI Preview Routes
|--------------------------------------------------------------------------
| Temporary routes for reviewing Fase 2 Blade templates in the browser
| before backend controllers & services are integrated in Fase 3.
*/

Route::get('/login', fn () => view('auth.login'))->name('login');
Route::get('/dashboard', fn () => view('dashboard.index'))->name('dashboard.index');

Route::prefix('master')->name('master.')->group(function (): void {
    Route::get('/warehouses', fn () => view('master.warehouses.index'))->name('warehouses.index');
    Route::get('/warehouses/{id}', fn () => view('master.warehouses.show'))->name('warehouses.show');
    Route::get('/locations', fn () => view('master.warehouses.show'))->name('bins.index');

    Route::get('/products', fn () => view('master.products.index'))->name('products.index');
    Route::get('/products/create', fn () => view('master.products.create'))->name('products.create');
    Route::get('/products/{id}', fn () => view('master.products.show'))->name('products.show');

    Route::get('/suppliers', fn () => view('master.suppliers.index'))->name('suppliers.index');
    Route::get('/customers', fn () => view('master.customers.index'))->name('customers.index');
    Route::get('/users', fn () => view('master.users.index'))->name('users.index');
    Route::get('/roles', fn () => view('master.roles.index'))->name('roles.index');
});

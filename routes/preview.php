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

Route::prefix('inbound')->name('inbound.')->group(function (): void {
    Route::get('/po', fn () => view('inbound.po.index'))->name('po.index');
    Route::get('/po/create', fn () => view('inbound.po.create'))->name('po.create');
    Route::get('/po/{id}', fn () => view('inbound.po.show'))->name('po.show');

    Route::get('/receipts', fn () => view('inbound.receipts.index'))->name('orders.index');
    Route::get('/receipts/list', fn () => view('inbound.receipts.index'))->name('receipts.index');
    Route::get('/receipts/create', fn () => view('inbound.receipts.create'))->name('receipts.create');

    Route::get('/qc', fn () => view('inbound.qc.index'))->name('qc.index');
    Route::get('/qc/{id}/inspect', fn () => view('inbound.qc.inspect'))->name('qc.inspect');

    Route::get('/putaway', fn () => view('inbound.putaway.index'))->name('putaway.index');
    Route::get('/putaway/{id}/execute', fn () => view('inbound.putaway.execute'))->name('putaway.execute');
});

Route::prefix('inventory')->name('inventory.')->group(function (): void {
    Route::get('/balances', fn () => view('inventory.balances.index'))->name('balances.index');
    Route::get('/ledger', fn () => view('inventory.movements.index'))->name('ledger.index');

    Route::get('/transfers', fn () => view('inventory.transfers.index'))->name('transfers.index');
    Route::get('/transfers/create', fn () => view('inventory.transfers.create'))->name('transfers.create');

    Route::get('/opname', fn () => view('inventory.opname.index'))->name('opnames.index');
    Route::get('/opname/list', fn () => view('inventory.opname.index'))->name('opname.index');
    Route::get('/opname/{id}/count', fn () => view('inventory.opname.count'))->name('opname.count');

    Route::get('/adjustments', fn () => view('inventory.adjustments.index'))->name('adjustments.index');
});

Route::prefix('outbound')->name('outbound.')->group(function (): void {
    Route::get('/orders', fn () => view('outbound.orders.index'))->name('orders.index');
    Route::get('/orders/create', fn () => view('outbound.orders.create'))->name('orders.create');
    Route::get('/orders/{id}', fn () => view('outbound.orders.show'))->name('orders.show');

    Route::get('/picking', fn () => view('outbound.picking.index'))->name('picking.index');
    Route::get('/picking/{id}/execute', fn () => view('outbound.picking.execute'))->name('picking.execute');

    Route::get('/packing', fn () => view('outbound.packing.index'))->name('packing.index');
    Route::get('/packing/{id}/pack', fn () => view('outbound.packing.pack'))->name('packing.pack');

    Route::get('/shipping', fn () => view('outbound.shipping.index'))->name('shipping.index');
    Route::get('/shipping/{id}', fn () => view('outbound.shipping.show'))->name('shipping.show');
    Route::get('/shipping/{id}/surat-jalan', fn () => view('outbound.shipping.surat-jalan'))->name('shipping.print');
});

Route::prefix('reports')->name('reports.')->group(function (): void {
    Route::get('/', fn () => view('reports.index'))->name('index');
    Route::get('/stock-card', fn () => view('reports.index'))->name('stock-card');
    Route::get('/near-expiry', fn () => view('reports.index'))->name('near-expiry');
    Route::get('/audit-logs', fn () => view('reports.index'))->name('audit-logs');
});

Route::prefix('scanner')->name('scanner.')->group(function (): void {
    Route::get('/', fn () => view('scanner.index'))->name('index');
    Route::get('/putaway', fn () => view('scanner.putaway'))->name('putaway');
    Route::get('/picking', fn () => view('scanner.picking'))->name('picking');
});

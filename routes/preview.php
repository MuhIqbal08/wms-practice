<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Fase 2 Static UI Preview Routes (Remaining Modules)
|--------------------------------------------------------------------------
| Temporary routes for Inbound, Inventory, Outbound, Reports, and Scanner
| until their controllers & services are integrated in subsequent steps.
*/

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

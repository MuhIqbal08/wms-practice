<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Inbound\GoodsReceiptController;
use App\Http\Controllers\Inbound\PurchaseOrderController;
use App\Http\Controllers\Inbound\PutawayController;
use App\Http\Controllers\Inbound\QcInspectionController;
use App\Http\Controllers\Master\CustomerController;
use App\Http\Controllers\Master\ProductController;
use App\Http\Controllers\Master\RoleController;
use App\Http\Controllers\Master\SupplierController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Master\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard.index'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(['auth', 'active.user', 'warehouse.context'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/warehouse/switch', [AuthController::class, 'switchWarehouse'])->name('warehouse.switch');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::prefix('master')->name('master.')->group(function (): void {
        Route::get('/warehouses', [WarehouseController::class, 'index'])->name('warehouses.index');
        Route::post('/warehouses', [WarehouseController::class, 'store'])->name('warehouses.store');
        Route::get('/warehouses/{warehouse}', [WarehouseController::class, 'show'])->name('warehouses.show');
        Route::post('/warehouses/{warehouse}/bins', [WarehouseController::class, 'storeBin'])->name('warehouses.bins.store');

        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

        Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
        Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');

        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');

        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    });

    Route::prefix('inbound')->name('inbound.')->group(function (): void {
        Route::get('/po', [PurchaseOrderController::class, 'index'])->name('po.index');
        Route::get('/po/create', [PurchaseOrderController::class, 'create'])->name('po.create');
        Route::post('/po', [PurchaseOrderController::class, 'store'])->name('po.store');
        Route::get('/po/{purchaseOrder}', [PurchaseOrderController::class, 'show'])->name('po.show');

        Route::get('/receipts', [GoodsReceiptController::class, 'index'])->name('orders.index');
        Route::get('/receipts/list', [GoodsReceiptController::class, 'index'])->name('receipts.index');
        Route::get('/receipts/create', [GoodsReceiptController::class, 'create'])->name('receipts.create');
        Route::post('/receipts', [GoodsReceiptController::class, 'store'])->name('receipts.store');

        Route::get('/qc', [QcInspectionController::class, 'index'])->name('qc.index');
        Route::get('/qc/{qcInspection}/inspect', [QcInspectionController::class, 'inspect'])->name('qc.inspect');
        Route::post('/qc/{qcInspection}/inspect', [QcInspectionController::class, 'store'])->name('qc.store');

        Route::get('/putaway', [PutawayController::class, 'index'])->name('putaway.index');
        Route::get('/putaway/{putawayTask}/execute', [PutawayController::class, 'showExecute'])->name('putaway.execute');
        Route::post('/putaway/{putawayTask}/execute', [PutawayController::class, 'execute'])->name('putaway.store');
    });
});

require __DIR__.'/preview.php';

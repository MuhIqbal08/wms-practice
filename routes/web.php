<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Inbound\GoodsReceiptController;
use App\Http\Controllers\Inbound\PurchaseOrderController;
use App\Http\Controllers\Inbound\PutawayController;
use App\Http\Controllers\Inbound\QcInspectionController;
use App\Http\Controllers\Inventory\InventoryBalanceController;
use App\Http\Controllers\Inventory\StockAdjustmentController;
use App\Http\Controllers\Inventory\StockMovementController;
use App\Http\Controllers\Inventory\StockOpnameController;
use App\Http\Controllers\Inventory\StockTransferController;
use App\Http\Controllers\Master\CustomerController;
use App\Http\Controllers\Master\ProductController;
use App\Http\Controllers\Master\RoleController;
use App\Http\Controllers\Master\SupplierController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Master\WarehouseController;
use App\Http\Controllers\Outbound\PackingController;
use App\Http\Controllers\Outbound\PickingController;
use App\Http\Controllers\Outbound\SalesOrderController;
use App\Http\Controllers\Outbound\ShippingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScannerController;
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
        Route::put('/roles/{role}/permissions', [RoleController::class, 'update'])->name('roles.permissions.update');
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

    Route::prefix('inventory')->name('inventory.')->group(function (): void {
        Route::get('/balances', [InventoryBalanceController::class, 'index'])->name('balances.index');
        Route::get('/ledger', [StockMovementController::class, 'index'])->name('ledger.index');

        Route::get('/transfers', [StockTransferController::class, 'index'])->name('transfers.index');
        Route::get('/transfers/create', [StockTransferController::class, 'create'])->name('transfers.create');
        Route::post('/transfers', [StockTransferController::class, 'store'])->name('transfers.store');
        Route::post('/transfers/{stockTransfer}/receive', [StockTransferController::class, 'receive'])->name('transfers.receive');

        Route::get('/opname', [StockOpnameController::class, 'index'])->name('opnames.index');
        Route::post('/opname', [StockOpnameController::class, 'store'])->name('opnames.store');
        Route::post('/opname/{stockOpname}/start', [StockOpnameController::class, 'start'])->name('opnames.start');
        Route::get('/opname/{stockOpname}/count', [StockOpnameController::class, 'count'])->name('opnames.count');
        Route::post('/opname/{stockOpname}/count', [StockOpnameController::class, 'submitCount'])->name('opnames.submit-count');
        Route::post('/opname/{stockOpname}/finalize', [StockOpnameController::class, 'finalize'])->name('opnames.finalize');

        Route::get('/adjustments', [StockAdjustmentController::class, 'index'])->name('adjustments.index');
        Route::post('/adjustments', [StockAdjustmentController::class, 'store'])->name('adjustments.store');
        Route::post('/adjustments/{stockAdjustment}/approve', [StockAdjustmentController::class, 'approve'])->name('adjustments.approve');
        Route::post('/adjustments/{stockAdjustment}/reject', [StockAdjustmentController::class, 'reject'])->name('adjustments.reject');
    });

    Route::prefix('outbound')->name('outbound.')->group(function (): void {
        Route::get('/orders', [SalesOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [SalesOrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [SalesOrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{salesOrder}', [SalesOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{salesOrder}/cancel', [SalesOrderController::class, 'cancel'])->name('orders.cancel');

        Route::get('/picking', [PickingController::class, 'index'])->name('picking.index');
        Route::get('/picking/{pickList}/execute', [PickingController::class, 'execute'])->name('picking.execute');
        Route::post('/picking/{pickList}/confirm', [PickingController::class, 'confirmItem'])->name('picking.confirm');

        Route::get('/packing', [PackingController::class, 'index'])->name('packing.index');
        Route::get('/packing/{salesOrder}/pack', [PackingController::class, 'show'])->name('packing.pack');
        Route::post('/packing/{salesOrder}/pack', [PackingController::class, 'store'])->name('packing.store');

        Route::get('/shipping', [ShippingController::class, 'index'])->name('shipping.index');
        Route::get('/shipping/{deliveryOrder}', [ShippingController::class, 'show'])->name('shipping.show');
        Route::post('/shipping/{deliveryOrder}/dispatch', [ShippingController::class, 'dispatch'])->name('shipping.dispatch');
        Route::get('/shipping/{deliveryOrder}/surat-jalan', [ShippingController::class, 'printSuratJalan'])->name('shipping.print');
    });

    Route::prefix('reports')->name('reports.')->group(function (): void {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/stock-card', [ReportController::class, 'index'])->name('stock-card');
    });

    Route::prefix('scanner')->name('scanner.')->group(function (): void {
        Route::get('/', [ScannerController::class, 'index'])->name('index');
        Route::get('/putaway', [ScannerController::class, 'putaway'])->name('putaway');
        Route::get('/picking', [ScannerController::class, 'picking'])->name('picking');
    });
});

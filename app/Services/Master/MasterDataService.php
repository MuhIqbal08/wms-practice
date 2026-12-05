<?php

declare(strict_types=1);

namespace App\Services\Master;

use App\DTOs\Master\CreateBinDTO;
use App\DTOs\Master\CreateCustomerDTO;
use App\DTOs\Master\CreateProductDTO;
use App\DTOs\Master\CreateSupplierDTO;
use App\DTOs\Master\CreateWarehouseDTO;
use App\Models\Bin;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductUom;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class MasterDataService
{
    public function createWarehouse(CreateWarehouseDTO $dto): Warehouse
    {
        return DB::transaction(fn (): Warehouse => Warehouse::query()->create([
            'code' => $dto->code,
            'name' => $dto->name,
            'address' => $dto->address,
            'city' => $dto->city,
            'is_active' => $dto->isActive,
        ]));
    }

    public function createBin(CreateBinDTO $dto): Bin
    {
        return DB::transaction(fn (): Bin => Bin::query()->create([
            'warehouse_id' => $dto->warehouseId,
            'rack_id' => $dto->rackId,
            'code' => $dto->code,
            'pick_sequence' => $dto->pickSequence,
            'max_weight_kg' => $dto->maxWeightKg,
            'max_volume_m3' => $dto->maxVolumeM3,
            'is_frozen' => false,
            'is_active' => $dto->isActive,
        ]));
    }

    public function createProduct(CreateProductDTO $dto): Product
    {
        return DB::transaction(function () use ($dto): Product {
            $product = Product::query()->create([
                'sku' => $dto->sku,
                'barcode' => $dto->barcode,
                'name' => $dto->name,
                'category' => $dto->category,
                'base_uom' => $dto->baseUom,
                'rotation_method' => $dto->rotationMethod,
                'requires_batch' => $dto->requiresBatch,
                'requires_expiry' => $dto->requiresExpiry,
                'requires_serial' => $dto->requiresSerial,
                'requires_qc' => $dto->requiresQc,
                'shelf_life_days' => $dto->shelfLifeDays,
                'min_stock_alert' => $dto->minStockAlert,
                'unit_cost' => $dto->unitCost,
                'is_active' => true,
            ]);

            foreach ($dto->uoms as $uom) {
                ProductUom::query()->create([
                    'product_id' => $product->id,
                    'uom_name' => $uom['uom_name'],
                    'conversion_factor' => $uom['conversion_factor'],
                    'barcode' => $uom['barcode'] ?? null,
                ]);
            }

            return $product;
        });
    }

    public function createSupplier(CreateSupplierDTO $dto): Supplier
    {
        return DB::transaction(fn (): Supplier => Supplier::query()->create([
            'code' => $dto->code,
            'name' => $dto->name,
            'contact_person' => $dto->contactPerson,
            'phone' => $dto->phone,
            'email' => $dto->email,
            'address' => $dto->address,
            'city' => $dto->city,
            'is_active' => true,
        ]));
    }

    public function createCustomer(CreateCustomerDTO $dto): Customer
    {
        return DB::transaction(fn (): Customer => Customer::query()->create([
            'code' => $dto->code,
            'name' => $dto->name,
            'contact_person' => $dto->contactPerson,
            'phone' => $dto->phone,
            'email' => $dto->email,
            'shipping_address' => $dto->shippingAddress,
            'city' => $dto->city,
            'is_active' => true,
        ]));
    }
}

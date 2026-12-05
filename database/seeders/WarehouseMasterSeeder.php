<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\RotationMethod;
use App\Enums\ZoneType;
use App\Models\Bin;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\ProductUom;
use App\Models\Rack;
use App\Models\Supplier;
use App\Models\UnitOfMeasure;
use App\Models\Warehouse;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class WarehouseMasterSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = [
            [
                'code' => 'WH-JKT-01',
                'name' => 'Jakarta Central Distribution Hub',
                'address' => 'Jl. Raya Bekasi KM 22, Cakung',
                'city' => 'Jakarta Timur',
            ],
            [
                'code' => 'WH-SBY-01',
                'name' => 'Surabaya East Logistics Hub',
                'address' => 'Jl. Rungkut Industri Raya No. 45',
                'city' => 'Surabaya',
            ],
        ];

        foreach ($warehouses as $warehouseData) {
            $warehouse = Warehouse::query()->firstOrCreate(
                ['code' => $warehouseData['code']],
                [...$warehouseData, 'is_active' => true],
            );

            $pickSeq = 10;

            foreach (ZoneType::cases() as $zoneIndex => $zoneType) {
                $zoneCode = sprintf('Z%d-%s', $zoneIndex + 1, substr($zoneType->value, 0, 3));
                $zone = Zone::query()->firstOrCreate(
                    ['warehouse_id' => $warehouse->id, 'code' => $zoneCode],
                    [
                        'name' => $zoneType->label(),
                        'type' => $zoneType,
                        'is_active' => true,
                    ],
                );

                for ($r = 1; $r <= 2; $r++) {
                    $rack = Rack::query()->firstOrCreate(
                        ['zone_id' => $zone->id, 'code' => sprintf('R%02d', $r)],
                        ['aisle' => sprintf('A%02d', $r)],
                    );

                    for ($b = 1; $b <= 3; $b++) {
                        $binCode = sprintf('%s-%s-B%02d', $zoneCode, $rack->code, $b);
                        Bin::query()->firstOrCreate(
                            ['warehouse_id' => $warehouse->id, 'code' => $binCode],
                            [
                                'rack_id' => $rack->id,
                                'pick_sequence' => $pickSeq,
                                'max_weight_kg' => 1000.00,
                                'max_volume_m3' => 4.5000,
                                'is_frozen' => false,
                                'is_active' => true,
                            ],
                        );
                        $pickSeq += 10;
                    }
                }
            }
        }

        $categories = [
            ['code' => 'PHARMA', 'name' => 'Pharmaceuticals'],
            ['code' => 'MEDICAL', 'name' => 'Medical Devices & Consumables'],
            ['code' => 'FMCG', 'name' => 'Fast Moving Consumer Goods'],
            ['code' => 'PACKAGING', 'name' => 'Packaging Materials'],
        ];

        foreach ($categories as $cat) {
            Category::query()->firstOrCreate(['code' => $cat['code']], [...$cat, 'is_active' => true]);
        }

        $uoms = [
            ['code' => 'PCS', 'name' => 'Pieces'],
            ['code' => 'BOX', 'name' => 'Box'],
            ['code' => 'CTN', 'name' => 'Carton'],
            ['code' => 'PLT', 'name' => 'Pallet'],
            ['code' => 'BTL', 'name' => 'Bottle'],
        ];

        foreach ($uoms as $uom) {
            UnitOfMeasure::query()->firstOrCreate(['code' => $uom['code']], [...$uom, 'is_active' => true]);
        }

        $suppliers = [
            ['code' => 'SUP-001', 'name' => 'PT Kimia Farma Trading', 'city' => 'Jakarta', 'email' => 'supply@kftd.co.id'],
            ['code' => 'SUP-002', 'name' => 'PT Kalbe Enseval Putra', 'city' => 'Bekasi', 'email' => 'orders@enseval.co.id'],
            ['code' => 'SUP-003', 'name' => 'PT Indo Packaging Utama', 'city' => 'Tangerang', 'email' => 'sales@indopack.co.id'],
        ];

        foreach ($suppliers as $sup) {
            Supplier::query()->firstOrCreate(['code' => $sup['code']], [...$sup, 'is_active' => true]);
        }

        $customers = [
            ['code' => 'CUS-001', 'name' => 'RSUP Cipto Mangunkusumo', 'city' => 'Jakarta Pusat', 'shipping_address' => 'Jl. Diponegoro No. 71, Jakarta'],
            ['code' => 'CUS-002', 'name' => 'Apotek Sehat Sentosa', 'city' => 'Bandung', 'shipping_address' => 'Jl. Asia Afrika No. 112, Bandung'],
            ['code' => 'CUS-003', 'name' => 'RSUD Dr. Soetomo', 'city' => 'Surabaya', 'shipping_address' => 'Jl. Mayjen Prof. Dr. Moestopo No. 6, Surabaya'],
        ];

        foreach ($customers as $cus) {
            Customer::query()->firstOrCreate(['code' => $cus['code']], [...$cus, 'is_active' => true]);
        }

        $products = [
            ['sku' => 'MED-PARA-500', 'name' => 'Paracetamol 500mg Tablet', 'category' => 'Pharmaceuticals', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FEFO, 'requires_batch' => true, 'requires_expiry' => true, 'requires_qc' => true, 'shelf_life_days' => 730, 'min_stock_alert' => 200, 'unit_cost' => 1200],
            ['sku' => 'MED-AMOX-500', 'name' => 'Amoxicillin 500mg Capsule', 'category' => 'Pharmaceuticals', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FEFO, 'requires_batch' => true, 'requires_expiry' => true, 'requires_qc' => true, 'shelf_life_days' => 540, 'min_stock_alert' => 150, 'unit_cost' => 2500],
            ['sku' => 'MED-VITC-1000', 'name' => 'Vitamin C 1000mg Effervescent', 'category' => 'Pharmaceuticals', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FEFO, 'requires_batch' => true, 'requires_expiry' => true, 'requires_qc' => false, 'shelf_life_days' => 365, 'min_stock_alert' => 100, 'unit_cost' => 4500],
            ['sku' => 'MED-ORS-200', 'name' => 'Oralit Sachet 200ml', 'category' => 'Pharmaceuticals', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FEFO, 'requires_batch' => true, 'requires_expiry' => true, 'requires_qc' => false, 'shelf_life_days' => 730, 'min_stock_alert' => 300, 'unit_cost' => 1500],
            ['sku' => 'MED-INSU-100', 'name' => 'Insulin Glargine Pen 100IU', 'category' => 'Pharmaceuticals', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FEFO, 'requires_batch' => true, 'requires_expiry' => true, 'requires_qc' => true, 'shelf_life_days' => 365, 'min_stock_alert' => 40, 'unit_cost' => 145000],
            ['sku' => 'DEV-MASK-N95', 'name' => 'Medical Respirator Mask N95', 'category' => 'Medical Devices & Consumables', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FEFO, 'requires_batch' => true, 'requires_expiry' => true, 'requires_qc' => true, 'shelf_life_days' => 1095, 'min_stock_alert' => 500, 'unit_cost' => 12000],
            ['sku' => 'DEV-GLOV-LTX', 'name' => 'Sterile Latex Gloves Size M', 'category' => 'Medical Devices & Consumables', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FEFO, 'requires_batch' => true, 'requires_expiry' => true, 'requires_qc' => false, 'shelf_life_days' => 1095, 'min_stock_alert' => 400, 'unit_cost' => 3500],
            ['sku' => 'DEV-SYRN-05', 'name' => 'Disposable Syringe 5ml', 'category' => 'Medical Devices & Consumables', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FEFO, 'requires_batch' => true, 'requires_expiry' => true, 'requires_qc' => true, 'shelf_life_days' => 1460, 'min_stock_alert' => 600, 'unit_cost' => 1800],
            ['sku' => 'DEV-ALCO-70', 'name' => 'Alcohol Swab 70% Isopropyl', 'category' => 'Medical Devices & Consumables', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FEFO, 'requires_batch' => true, 'requires_expiry' => true, 'requires_qc' => false, 'shelf_life_days' => 730, 'min_stock_alert' => 1000, 'unit_cost' => 500],
            ['sku' => 'DEV-THERM-IR', 'name' => 'Infrared Forehead Thermometer', 'category' => 'Medical Devices & Consumables', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FIFO, 'requires_batch' => false, 'requires_expiry' => false, 'requires_qc' => true, 'shelf_life_days' => null, 'min_stock_alert' => 20, 'unit_cost' => 285000],
            ['sku' => 'FMCG-SANI-500', 'name' => 'Hand Sanitizer Gel 500ml', 'category' => 'Fast Moving Consumer Goods', 'base_uom' => 'BTL', 'rotation_method' => RotationMethod::FEFO, 'requires_batch' => true, 'requires_expiry' => true, 'requires_qc' => false, 'shelf_life_days' => 730, 'min_stock_alert' => 120, 'unit_cost' => 24000],
            ['sku' => 'FMCG-SOAP-250', 'name' => 'Antiseptic Liquid Soap 250ml', 'category' => 'Fast Moving Consumer Goods', 'base_uom' => 'BTL', 'rotation_method' => RotationMethod::FEFO, 'requires_batch' => true, 'requires_expiry' => true, 'requires_qc' => false, 'shelf_life_days' => 730, 'min_stock_alert' => 100, 'unit_cost' => 18000],
            ['sku' => 'PKG-BOX-S', 'name' => 'Corrugated Shipping Box Small', 'category' => 'Packaging Materials', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FIFO, 'requires_batch' => false, 'requires_expiry' => false, 'requires_qc' => false, 'shelf_life_days' => null, 'min_stock_alert' => 250, 'unit_cost' => 3500],
            ['sku' => 'PKG-BOX-M', 'name' => 'Corrugated Shipping Box Medium', 'category' => 'Packaging Materials', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FIFO, 'requires_batch' => false, 'requires_expiry' => false, 'requires_qc' => false, 'shelf_life_days' => null, 'min_stock_alert' => 200, 'unit_cost' => 5500],
            ['sku' => 'PKG-TAPE-48', 'name' => 'OPP Packing Tape 48mm Clear', 'category' => 'Packaging Materials', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FIFO, 'requires_batch' => false, 'requires_expiry' => false, 'requires_qc' => false, 'shelf_life_days' => null, 'min_stock_alert' => 150, 'unit_cost' => 9500],
            ['sku' => 'PKG-BUBL-50', 'name' => 'Bubble Wrap Roll 50m', 'category' => 'Packaging Materials', 'base_uom' => 'PCS', 'rotation_method' => RotationMethod::FIFO, 'requires_batch' => false, 'requires_expiry' => false, 'requires_qc' => false, 'shelf_life_days' => null, 'min_stock_alert' => 30, 'unit_cost' => 65000],
        ];

        foreach ($products as $index => $productData) {
            $product = Product::query()->firstOrCreate(
                ['sku' => $productData['sku']],
                [
                    ...$productData,
                    'barcode' => sprintf('8990001%06d', $index + 1),
                    'requires_serial' => false,
                    'is_active' => true,
                ],
            );

            ProductUom::query()->firstOrCreate(
                ['product_id' => $product->id, 'uom_name' => 'BOX'],
                [
                    'conversion_factor' => 12.0000,
                    'barcode' => sprintf('8990002%06d', $index + 1),
                ],
            );

            if ($product->requires_batch) {
                ProductBatch::query()->firstOrCreate(
                    ['product_id' => $product->id, 'batch_number' => sprintf('LOT-%s-A', $product->sku)],
                    [
                        'manufactured_date' => now()->subMonths(4)->toDateString(),
                        'expiry_date' => now()->addMonths(2)->toDateString(),
                    ],
                );

                ProductBatch::query()->firstOrCreate(
                    ['product_id' => $product->id, 'batch_number' => sprintf('LOT-%s-B', $product->sku)],
                    [
                        'manufactured_date' => now()->subMonth()->toDateString(),
                        'expiry_date' => now()->addMonths(14)->toDateString(),
                    ],
                );
            }
        }
    }
}

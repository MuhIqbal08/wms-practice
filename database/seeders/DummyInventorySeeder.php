<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\MovementType;
use App\Enums\ZoneType;
use App\Models\Bin;
use App\Models\InventoryBalance;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyInventorySeeder extends Seeder
{
    public function run(): void
    {
        if (StockMovement::query()->exists()) {
            return;
        }

        $actor = User::query()->where('email', 'ic@wms.test')->first()
            ?? User::query()->first();

        if ($actor === null) {
            return;
        }

        $warehouses = Warehouse::query()->with(['zones.racks.bins'])->get();
        $products = Product::query()->with('batches')->get();

        DB::transaction(function () use ($warehouses, $products, $actor): void {
            $sequence = 1;

            foreach ($warehouses as $whIndex => $warehouse) {
                $pickFaceBins = Bin::query()
                    ->where('warehouse_id', $warehouse->id)
                    ->whereHas('rack.zone', fn ($q) => $q->where('type', ZoneType::PICK_FACE))
                    ->orderBy('pick_sequence')
                    ->get();

                $bulkBins = Bin::query()
                    ->where('warehouse_id', $warehouse->id)
                    ->whereHas('rack.zone', fn ($q) => $q->where('type', ZoneType::BULK_STORAGE))
                    ->orderBy('pick_sequence')
                    ->get();

                $storageBins = $pickFaceBins->concat($bulkBins)->values();

                if ($storageBins->isEmpty()) {
                    continue;
                }

                foreach ($products as $prodIndex => $product) {
                    $targetBin = $storageBins[$prodIndex % $storageBins->count()];
                    $batches = $product->requires_batch ? $product->batches : collect([null]);

                    foreach ($batches as $batchIndex => $batch) {
                        $qty = ($whIndex === 0 ? 150.0 : 80.0) + ($batchIndex * 50.0);

                        InventoryBalance::query()->create([
                            'warehouse_id' => $warehouse->id,
                            'bin_id' => $targetBin->id,
                            'product_id' => $product->id,
                            'batch_id' => $batch?->id,
                            'qty_on_hand' => $qty,
                            'qty_allocated' => 0,
                            'qty_quarantine' => 0,
                        ]);

                        StockMovement::query()->create([
                            'movement_number' => sprintf('MOV-%s-%06d', now()->format('Ym'), $sequence++),
                            'warehouse_id' => $warehouse->id,
                            'bin_id' => $targetBin->id,
                            'product_id' => $product->id,
                            'batch_id' => $batch?->id,
                            'movement_type' => MovementType::INBOUND_RECEIVE,
                            'qty_before' => 0,
                            'qty_change' => $qty,
                            'qty_after' => $qty,
                            'reference_type' => 'opening_balance',
                            'reference_id' => 1,
                            'notes' => 'Initial seeded opening stock balance',
                            'created_by' => $actor->id,
                            'created_at' => now(),
                        ]);
                    }
                }
            }
        });
    }
}

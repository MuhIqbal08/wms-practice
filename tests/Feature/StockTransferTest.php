<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TransferStatus;
use App\Enums\TransferType;
use App\Enums\ZoneType;
use App\Models\Bin;
use App\Models\InventoryBalance;
use App\Models\StockTransfer;
use App\Models\User;
use App\Models\Warehouse;
use Database\Seeders\DummyInventorySeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WarehouseMasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StockTransferTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            WarehouseMasterSeeder::class,
            UserSeeder::class,
            DummyInventorySeeder::class,
        ]);
    }

    #[Test]
    public function it_executes_bin_to_bin_transfer_atomically(): void
    {
        $ic = User::query()->where('email', 'ic@wms.test')->firstOrFail();
        $warehouse = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();

        $sourceBalance = InventoryBalance::query()
            ->where('warehouse_id', $warehouse->id)
            ->where('qty_on_hand', '>=', 20)
            ->firstOrFail();

        $destBin = Bin::query()
            ->where('warehouse_id', $warehouse->id)
            ->where('id', '!=', $sourceBalance->bin_id)
            ->whereHas('rack.zone', fn ($q) => $q->where('type', ZoneType::PICK_FACE))
            ->firstOrFail();

        $initialSourceQty = (float) $sourceBalance->qty_on_hand;

        $this->actingAs($ic)
            ->withSession(['current_warehouse_id' => $warehouse->id])
            ->post('/inventory/transfers', [
                'type' => TransferType::BIN_TO_BIN->value,
                'product_id' => $sourceBalance->product_id,
                'batch_id' => $sourceBalance->batch_id,
                'source_bin_id' => $sourceBalance->bin_id,
                'destination_bin_id' => $destBin->id,
                'qty' => 20,
            ])
            ->assertRedirect('/inventory/transfers');

        $sourceBalance->refresh();
        $this->assertSame($initialSourceQty - 20.0, (float) $sourceBalance->qty_on_hand);

        $this->assertDatabaseHas('stock_transfers', [
            'type' => TransferType::BIN_TO_BIN->value,
            'status' => TransferStatus::COMPLETED->value,
        ]);
    }

    #[Test]
    public function it_executes_inter_warehouse_transfer_in_transit_then_completed(): void
    {
        $ic = User::query()->where('email', 'ic@wms.test')->firstOrFail();
        $jakarta = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();
        $surabaya = Warehouse::query()->where('code', 'WH-SBY-01')->firstOrFail();

        $sourceBalance = InventoryBalance::query()
            ->where('warehouse_id', $jakarta->id)
            ->where('qty_on_hand', '>=', 25)
            ->firstOrFail();

        $this->actingAs($ic)
            ->withSession(['current_warehouse_id' => $jakarta->id])
            ->post('/inventory/transfers', [
                'type' => TransferType::INTER_WAREHOUSE->value,
                'destination_warehouse_id' => $surabaya->id,
                'product_id' => $sourceBalance->product_id,
                'batch_id' => $sourceBalance->batch_id,
                'source_bin_id' => $sourceBalance->bin_id,
                'qty' => 25,
            ])
            ->assertRedirect('/inventory/transfers');

        $transfer = StockTransfer::query()->latest('id')->firstOrFail();
        $this->assertSame(TransferStatus::IN_TRANSIT, $transfer->status);

        $this->actingAs($ic)
            ->withSession(['current_warehouse_id' => $surabaya->id])
            ->post("/inventory/transfers/{$transfer->id}/receive")
            ->assertRedirect('/inventory/transfers');

        $transfer->refresh();
        $this->assertSame(TransferStatus::COMPLETED, $transfer->status);
    }
}

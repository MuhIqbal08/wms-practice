<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use Database\Seeders\DummyInventorySeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\WarehouseMasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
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
    public function unauthorized_warehouse_access_renders_custom_403_error_page(): void
    {
        $operator = User::query()->where('email', 'operator@wms.test')->firstOrFail();
        $warehouseA = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();
        $warehouseB = Warehouse::query()->where('code', 'WH-SBY-01')->firstOrFail();

        $response = $this->actingAs($operator)
            ->withSession(['current_warehouse_id' => $warehouseA->id])
            ->get("/master/warehouses/{$warehouseB->id}");

        $response->assertStatus(403);
        $response->assertViewIs('errors.403');
        $response->assertSee('Akses Ditolak');
    }

    #[Test]
    public function nonexistent_route_or_document_renders_custom_404_error_page(): void
    {
        $manager = User::query()->where('email', 'manager@wms.test')->firstOrFail();
        $warehouseA = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();

        $this->actingAs($manager)
            ->withSession(['current_warehouse_id' => $warehouseA->id])
            ->get('/halaman-tidak-ditemukan')
            ->assertStatus(404)
            ->assertViewIs('errors.404')
            ->assertSee('Data atau Halaman Tidak Ditemukan');

        $this->actingAs($manager)
            ->withSession(['current_warehouse_id' => $warehouseA->id])
            ->get('/inbound/po/999999')
            ->assertStatus(404)
            ->assertViewIs('errors.404');
    }

    #[Test]
    public function operational_domain_exception_redirects_back_with_error_flash_or_returns_422_json(): void
    {
        $outboundAdmin = User::query()->where('email', 'outbound@wms.test')->firstOrFail();
        $warehouseA = Warehouse::query()->where('code', 'WH-JKT-01')->firstOrFail();
        $customer = Customer::query()->firstOrFail();
        $product = Product::query()->where('sku', 'MED-PARA-500')->firstOrFail();

        // Web form request exceeding available stock -> 302 redirect back with error flash (no 500 crash)
        $webResponse = $this->actingAs($outboundAdmin)
            ->withSession(['current_warehouse_id' => $warehouseA->id])
            ->from('/outbound/orders/create')
            ->post('/outbound/orders', [
                'customer_id' => $customer->id,
                'shipping_address' => 'Jakarta',
                'requested_ship_date' => now()->addDay()->toDateString(),
                'items' => [
                    ['product_id' => $product->id, 'requested_qty' => 999999],
                ],
            ]);

        $webResponse->assertRedirect('/outbound/orders/create');
        $webResponse->assertSessionHas('error');

        // JSON request exceeding available stock -> 422 JSON
        $jsonResponse = $this->actingAs($outboundAdmin)
            ->withSession(['current_warehouse_id' => $warehouseA->id])
            ->postJson('/outbound/orders', [
                'customer_id' => $customer->id,
                'shipping_address' => 'Jakarta',
                'requested_ship_date' => now()->addDay()->toDateString(),
                'items' => [
                    ['product_id' => $product->id, 'requested_qty' => 999999],
                ],
            ]);

        $jsonResponse->assertStatus(422)
            ->assertJsonStructure(['message', 'error']);
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class Fase2PreviewPagesTest extends TestCase
{
    #[Test]
    public function all_auth_dashboard_and_master_preview_pages_render_without_error(): void
    {
        $routes = [
            '/login',
            '/dashboard',
            '/master/warehouses',
            '/master/warehouses/1',
            '/master/locations',
            '/master/products',
            '/master/products/create',
            '/master/products/1',
            '/master/suppliers',
            '/master/customers',
            '/master/users',
            '/master/roles',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }
    }
}

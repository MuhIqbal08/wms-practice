<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class Fase2PreviewPagesTest extends TestCase
{
    #[Test]
    public function remaining_fase2_preview_pages_render_without_error(): void
    {
        $routes = [
            '/inbound/po',
            '/inbound/po/create',
            '/inbound/po/1',
            '/inbound/receipts',
            '/inbound/receipts/create',
            '/inbound/qc',
            '/inbound/qc/1/inspect',
            '/inbound/putaway',
            '/inbound/putaway/1/execute',
            '/inventory/balances',
            '/inventory/ledger',
            '/inventory/transfers',
            '/inventory/transfers/create',
            '/inventory/opname',
            '/inventory/opname/1/count',
            '/inventory/adjustments',
            '/outbound/orders',
            '/outbound/orders/create',
            '/outbound/orders/1',
            '/outbound/picking',
            '/outbound/picking/1/execute',
            '/outbound/packing',
            '/outbound/packing/1/pack',
            '/outbound/shipping',
            '/outbound/shipping/1',
            '/outbound/shipping/1/surat-jalan',
            '/reports',
            '/scanner',
            '/scanner/putaway',
            '/scanner/picking',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Report\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
    ) {}

    public function index(Request $request): View
    {
        $warehouseId = (int) $request->session()->get('current_warehouse_id');
        $data = $this->dashboardService->getDashboardData($warehouseId);

        return view('dashboard.index', [
            'kpis' => $data['kpis'],
            'alerts' => $data['alerts'],
        ]);
    }
}

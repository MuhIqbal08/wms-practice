<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Report\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService,
    ) {}

    public function index(Request $request): View
    {
        $warehouseId = (int) $request->session()->get('current_warehouse_id');
        $data = $this->reportService->getReportsData($warehouseId);

        return view('reports.index', $data);
    }
}

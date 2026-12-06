<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inbound;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inbound\StoreQcInspectionRequest;
use App\Models\QcInspection;
use App\Services\Inbound\QcInspectionService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QcInspectionController extends Controller
{
    public function __construct(
        private readonly QcInspectionService $qcInspectionService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', QcInspection::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $inspections = QcInspection::query()
            ->with(['goodsReceiptItem.goodsReceipt', 'product', 'batch'])
            ->where('warehouse_id', $warehouseId)
            ->orderByDesc('id')
            ->get();

        return view('inbound.qc.index', [
            'inspections' => $inspections,
        ]);
    }

    public function inspect(QcInspection $qcInspection): View
    {
        $this->authorize('execute', $qcInspection);

        $qcInspection->load(['goodsReceiptItem.stagingBin', 'product', 'batch']);

        return view('inbound.qc.inspect', [
            'qcInspection' => $qcInspection,
        ]);
    }

    public function store(StoreQcInspectionRequest $request, QcInspection $qcInspection): RedirectResponse
    {
        $this->authorize('execute', $qcInspection);

        try {
            $this->qcInspectionService->inspect(
                $request->toDto($qcInspection->id, (int) $request->user()->id),
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('inbound.qc.index')
            ->with('success', "QC Inspection [{$qcInspection->qc_number}] completed.");
    }
}

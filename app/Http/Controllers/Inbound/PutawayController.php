<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inbound;

use App\Enums\ZoneType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inbound\ExecutePutawayRequest;
use App\Models\Bin;
use App\Models\PutawayTask;
use App\Services\Inbound\PutawayService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PutawayController extends Controller
{
    public function __construct(
        private readonly PutawayService $putawayService,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', PutawayTask::class);

        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $tasks = PutawayTask::query()
            ->with(['product', 'batch', 'sourceBin', 'destinationBin'])
            ->where('warehouse_id', $warehouseId)
            ->orderByDesc('id')
            ->get();

        return view('inbound.putaway.index', [
            'tasks' => $tasks,
        ]);
    }

    public function showExecute(PutawayTask $putawayTask): View
    {
        $this->authorize('execute', $putawayTask);

        $putawayTask->load(['product', 'batch', 'sourceBin']);

        $storageBins = Bin::query()
            ->where('warehouse_id', $putawayTask->warehouse_id)
            ->where('is_active', true)
            ->where('is_frozen', false)
            ->whereHas('rack.zone', fn ($q) => $q->whereIn('type', [ZoneType::PICK_FACE, ZoneType::BULK_STORAGE]))
            ->orderBy('pick_sequence')
            ->get();

        return view('inbound.putaway.execute', [
            'task' => $putawayTask,
            'storageBins' => $storageBins,
            'recommendedBin' => $storageBins->first(),
        ]);
    }

    public function execute(ExecutePutawayRequest $request, PutawayTask $putawayTask): RedirectResponse
    {
        $this->authorize('execute', $putawayTask);

        try {
            $this->putawayService->execute(
                $request->toDto($putawayTask->id, (int) $request->user()->id),
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('inbound.putaway.index')
            ->with('success', "Put-away task [{$putawayTask->task_number}] completed.");
    }
}

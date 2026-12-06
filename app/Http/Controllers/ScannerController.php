<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PickListStatus;
use App\Enums\ZoneType;
use App\Models\Bin;
use App\Models\PickListItem;
use App\Models\PutawayTask;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScannerController extends Controller
{
    public function index(Request $request): View
    {
        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $pendingPutaways = PutawayTask::query()
            ->where('warehouse_id', $warehouseId)
            ->where('status', '!=', 'COMPLETED')
            ->count();

        $pendingPickLines = PickListItem::query()
            ->whereHas('pickList', fn ($q) => $q->where('warehouse_id', $warehouseId)->where('status', '!=', PickListStatus::COMPLETED->value))
            ->whereColumn('qty_picked', '<', 'qty_to_pick')
            ->count();

        $activeOpname = StockOpname::query()
            ->where('warehouse_id', $warehouseId)
            ->orderByDesc('id')
            ->first();

        return view('scanner.index', [
            'pendingPutaways' => $pendingPutaways,
            'pendingPickLines' => $pendingPickLines,
            'activeOpname' => $activeOpname,
        ]);
    }

    public function putaway(Request $request): View
    {
        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $task = PutawayTask::query()
            ->with(['product', 'batch', 'sourceBin'])
            ->where('warehouse_id', $warehouseId)
            ->where('status', '!=', 'COMPLETED')
            ->orderBy('id')
            ->first();

        $storageBins = Bin::query()
            ->where('warehouse_id', $warehouseId)
            ->where('is_active', true)
            ->where('is_frozen', false)
            ->whereHas('rack.zone', fn ($q) => $q->whereIn('type', [ZoneType::PICK_FACE, ZoneType::BULK_STORAGE]))
            ->orderBy('pick_sequence')
            ->get();

        return view('scanner.putaway', [
            'task' => $task,
            'storageBins' => $storageBins,
            'recommendedBin' => $storageBins->first(),
        ]);
    }

    public function picking(Request $request): View
    {
        $warehouseId = (int) $request->session()->get('current_warehouse_id');

        $pickItem = PickListItem::query()
            ->with(['pickList.salesOrder', 'bin', 'product', 'batch'])
            ->join('bins', 'bins.id', '=', 'pick_list_items.bin_id')
            ->whereHas('pickList', fn ($q) => $q->where('warehouse_id', $warehouseId)->whereIn('status', [PickListStatus::PENDING->value, PickListStatus::IN_PROGRESS->value]))
            ->whereColumn('pick_list_items.qty_picked', '<', 'pick_list_items.qty_to_pick')
            ->orderBy('bins.pick_sequence')
            ->select('pick_list_items.*')
            ->first();

        return view('scanner.picking', [
            'pickItem' => $pickItem,
        ]);
    }
}

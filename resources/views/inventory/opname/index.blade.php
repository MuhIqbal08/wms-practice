<x-layouts.app title="Stock Opname &amp; Cycle Count" activeMenu="opnames">
    <x-slot:subtitle>Schedule physical inventory counts, freeze target bins, and review blind count variances.</x-slot:subtitle>

    <x-slot:actions>
        @can('create', \App\Models\StockOpname::class)
            <x-button x-data @click="$dispatch('open-modal', 'create-opname')">+ New Opname Session</x-button>
        @endcan
    </x-slot:actions>

    <x-data-table>
        <x-slot:head>
            <tr>
                <th class="py-3.5 px-5">Opname #</th>
                <th class="py-3.5 px-5">Warehouse</th>
                <th class="py-3.5 px-5">Target Zone</th>
                <th class="py-3.5 px-5">Scheduled Date</th>
                <th class="py-3.5 px-5 text-center">Items</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-5 text-right">Actions</th>
            </tr>
        </x-slot:head>

        @forelse ($opnames as $opn)
            <tr>
                <td class="py-3.5 px-5 font-mono font-bold text-brand-navy">{{ $opn->opname_number }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $opn->warehouse->code }}</td>
                <td class="py-3.5 px-5 font-semibold text-slate-800">{{ $opn->zone?->name ?? 'All Zones' }}</td>
                <td class="py-3.5 px-5 font-mono text-xs">{{ $opn->scheduled_date->toDateString() }}</td>
                <td class="py-3.5 px-5 text-center font-mono font-bold">{{ $opn->items_count }}</td>
                <td class="py-3.5 px-5"><x-status-badge :status="$opn->status" /></td>
                <td class="py-3.5 px-5 text-right space-x-2">
                    @if ($opn->status === \App\Enums\OpnameStatus::DRAFT)
                        <form action="{{ route('inventory.opnames.start', $opn) }}" method="POST" class="inline">
                            @csrf
                            <x-button type="submit">Start &amp; Freeze Bins</x-button>
                        </form>
                    @elseif ($opn->status === \App\Enums\OpnameStatus::COUNTING)
                        <x-button variant="secondary" :href="route('inventory.opnames.count', $opn)">Blind Count UI</x-button>
                        <form action="{{ route('inventory.opnames.finalize', $opn) }}" method="POST" class="inline">
                            @csrf
                            <x-button type="submit">Finalize &amp; Unfreeze</x-button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7"><x-empty-state title="No opname sessions" description="Create a stock opname session to start physical cycle counting." /></td>
            </tr>
        @endforelse
    </x-data-table>

    @can('create', \App\Models\StockOpname::class)
        <x-modal name="create-opname" title="Create Stock Opname Session">
            <form action="{{ route('inventory.opnames.store') }}" method="POST" class="space-y-4">
                @csrf
                <x-form-select
                    name="zone_id"
                    label="Target Zone (Optional)"
                    :options="$zones->mapWithKeys(fn ($z) => [$z->id => $z->code.' - '.$z->name])->all()"
                />
                <x-form-input name="scheduled_date" type="date" label="Scheduled Date" value="{{ now()->toDateString() }}" required />
                <div class="flex justify-end gap-2 pt-2">
                    <x-button variant="secondary" @click="$dispatch('close-modal', 'create-opname')">Cancel</x-button>
                    <x-button type="submit">Create Session</x-button>
                </div>
            </form>
        </x-modal>
    @endcan
</x-layouts.app>

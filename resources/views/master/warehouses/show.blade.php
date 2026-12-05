<x-layouts.app title="Warehouse Location Hierarchy" activeMenu="warehouses">
    <x-slot:subtitle>
        <span class="font-mono font-bold text-brand-navy">{{ $warehouse->code }}</span> {{ $warehouse->name }} (Zone -> Rack -> Bin)
    </x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('master.warehouses.index')">
            Back to Warehouses
        </x-button>
        @can('location.create')
            <x-button x-data @click="$dispatch('open-modal', 'add-bin')">
                + Add Bin
            </x-button>
        @endcan
    </x-slot:actions>

    <div class="space-y-5">
        @forelse ($warehouse->zones as $zone)
            <section x-data="{ expanded: true }" class="bg-white rounded-2xl border border-border-subtle shadow-xs overflow-hidden">
                <div class="px-5 py-4 bg-table-header/60 border-b border-border-subtle flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-sm font-extrabold text-brand-navy">{{ $zone->code }}</span>
                        <span class="text-sm font-bold text-slate-800">{{ $zone->name }}</span>
                        <x-status-badge :status="$zone->type" />
                    </div>
                    <button
                        type="button"
                        @click="expanded = !expanded"
                        class="min-h-9 px-3 py-1.5 rounded-lg bg-white border border-border-subtle text-xs font-bold text-brand-navy hover:bg-slate-50"
                    >
                        <span x-text="expanded ? 'Collapse' : 'Expand'">Collapse</span>
                    </button>
                </div>

                <div x-show="expanded" class="p-5 space-y-5">
                    @foreach ($zone->racks as $rack)
                        <div class="space-y-3">
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-700">
                                <span class="px-2 py-0.5 rounded bg-input-surface font-mono text-brand-navy">Rack {{ $rack->code }}</span>
                                @if ($rack->aisle)
                                    <span>Aisle {{ $rack->aisle }}</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach ($rack->bins as $bin)
                                    <div class="rounded-xl border {{ $bin->is_frozen ? 'border-rose-300 bg-rose-50/40' : 'border-border-subtle bg-canvas-bg/50' }} p-4 space-y-2">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <div class="font-mono text-sm font-extrabold text-brand-navy">{{ $bin->code }}</div>
                                                <div class="text-[11px] font-medium text-slate-600 mt-0.5">
                                                    Pick Seq: <span class="font-mono font-bold">{{ $bin->pick_sequence }}</span>
                                                    @if ($bin->max_weight_kg)
                                                        | Max: {{ number_format((float) $bin->max_weight_kg, 0) }} kg
                                                    @endif
                                                </div>
                                            </div>
                                            @if ($bin->is_frozen)
                                                <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-200 text-[11px] font-bold">FROZEN</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full bg-teal-50 text-teal-700 border border-teal-200 text-[11px] font-bold">ACTIVE</span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-slate-600 font-medium">
                                            Active Stock Slots: <span class="font-mono font-bold text-brand-navy">{{ $bin->inventory_balances_count }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="bg-white rounded-2xl border border-border-subtle">
                <x-empty-state title="No zones configured" description="This warehouse does not have any zones yet." />
            </div>
        @endforelse
    </div>

    @can('location.create')
        <x-modal name="add-bin" title="Add New Storage Bin">
            <form action="{{ route('master.warehouses.bins.store', $warehouse) }}" method="POST" class="space-y-4">
                @csrf
                <x-form-select
                    name="rack_id"
                    label="Target Rack"
                    :options="$racks->mapWithKeys(fn ($r) => [$r->id => $r->zone->code.' / Rack '.$r->code])->all()"
                    required
                />
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-input name="code" label="Bin Barcode" placeholder="Z3-PIC-R02-B04" required />
                    <x-form-input name="pick_sequence" type="number" label="Pick Sequence" value="310" required />
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-input name="max_weight_kg" type="number" step="0.01" label="Max Weight (kg)" value="500" />
                    <x-form-input name="max_volume_m3" type="number" step="0.0001" label="Max Volume (m3)" value="4.5" />
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <x-button variant="secondary" @click="$dispatch('close-modal', 'add-bin')">Cancel</x-button>
                    <x-button type="submit">Create Bin</x-button>
                </div>
            </form>
        </x-modal>
    @endcan
</x-layouts.app>

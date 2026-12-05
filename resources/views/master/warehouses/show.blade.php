@php
    $zones = [
        [
            'code' => 'Z1-REC',
            'name' => 'Receiving Dock',
            'type' => \App\Enums\ZoneType::RECEIVING,
            'racks' => [
                [
                    'code' => 'R01', 'aisle' => 'A01',
                    'bins' => [
                        ['code' => 'Z1-REC-R01-B01', 'seq' => 10, 'used' => 35, 'max_kg' => 1000, 'frozen' => false, 'skus' => 2],
                        ['code' => 'Z1-REC-R01-B02', 'seq' => 20, 'used' => 0, 'max_kg' => 1000, 'frozen' => false, 'skus' => 0],
                    ],
                ],
            ],
        ],
        [
            'code' => 'Z3-PIC',
            'name' => 'Pick Face',
            'type' => \App\Enums\ZoneType::PICK_FACE,
            'racks' => [
                [
                    'code' => 'R01', 'aisle' => 'A01',
                    'bins' => [
                        ['code' => 'Z3-PIC-R01-B01', 'seq' => 130, 'used' => 88, 'max_kg' => 500, 'frozen' => false, 'skus' => 3],
                        ['code' => 'Z3-PIC-R01-B02', 'seq' => 140, 'used' => 64, 'max_kg' => 500, 'frozen' => true, 'skus' => 2],
                        ['code' => 'Z3-PIC-R01-B03', 'seq' => 150, 'used' => 42, 'max_kg' => 500, 'frozen' => false, 'skus' => 1],
                    ],
                ],
                [
                    'code' => 'R02', 'aisle' => 'A02',
                    'bins' => [
                        ['code' => 'Z3-PIC-R02-B01', 'seq' => 160, 'used' => 92, 'max_kg' => 500, 'frozen' => false, 'skus' => 4],
                        ['code' => 'Z3-PIC-R02-B02', 'seq' => 170, 'used' => 18, 'max_kg' => 500, 'frozen' => false, 'skus' => 1],
                    ],
                ],
            ],
        ],
        [
            'code' => 'Z4-QUA',
            'name' => 'Quarantine',
            'type' => \App\Enums\ZoneType::QUARANTINE,
            'racks' => [
                [
                    'code' => 'R01', 'aisle' => 'Q01',
                    'bins' => [
                        ['code' => 'Z4-QUA-R01-B01', 'seq' => 190, 'used' => 25, 'max_kg' => 800, 'frozen' => false, 'skus' => 1],
                    ],
                ],
            ],
        ],
    ];
@endphp

<x-layouts.app title="Warehouse Location Hierarchy" activeMenu="locations">
    <x-slot:subtitle>
        <span class="font-mono font-bold text-brand-navy">WH-JKT-01</span> Jakarta Central Distribution Hub (Zone -> Rack -> Bin)
    </x-slot:subtitle>

    <x-slot:actions>
        <x-button variant="secondary" :href="route('master.warehouses.index')">
            Back to Warehouses
        </x-button>
        <x-button x-data @click="$dispatch('open-modal', 'add-bin')">
            + Add Bin
        </x-button>
    </x-slot:actions>

    {{-- Hierarchy Legend --}}
    <div class="bg-white rounded-xl border border-border-subtle p-4 flex flex-wrap items-center justify-between gap-4 text-xs">
        <div class="flex flex-wrap items-center gap-4">
            <span class="font-bold uppercase tracking-wider text-brand-navy">Status Legend:</span>
            <span class="inline-flex items-center gap-1.5 text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-teal-600"></span> Normal (&lt; 80%)</span>
            <span class="inline-flex items-center gap-1.5 text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span> Near Full (&ge; 80%)</span>
            <span class="inline-flex items-center gap-1.5 text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span> Frozen (Opname Lock)</span>
        </div>
        <span class="text-slate-600 font-medium">Sorted by <span class="font-mono font-bold text-brand-navy">pick_sequence</span></span>
    </div>

    {{-- Zone -> Rack -> Bin Tree --}}
    <div class="space-y-5">
        @foreach ($zones as $zone)
            <section x-data="{ expanded: true }" class="bg-white rounded-2xl border border-border-subtle shadow-xs overflow-hidden">
                <div class="px-5 py-4 bg-table-header/60 border-b border-border-subtle flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-sm font-extrabold text-brand-navy">{{ $zone['code'] }}</span>
                        <span class="text-sm font-bold text-slate-800">{{ $zone['name'] }}</span>
                        <x-status-badge :status="$zone['type']" />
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
                    @foreach ($zone['racks'] as $rack)
                        <div class="space-y-3">
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-700">
                                <span class="px-2 py-0.5 rounded bg-input-surface font-mono text-brand-navy">Rack {{ $rack['code'] }}</span>
                                <span>Aisle {{ $rack['aisle'] }}</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach ($rack['bins'] as $bin)
                                    @php
                                        $barColor = $bin['frozen'] ? 'bg-rose-600' : ($bin['used'] >= 80 ? 'bg-amber-500' : 'bg-teal-600');
                                    @endphp
                                    <div class="rounded-xl border {{ $bin['frozen'] ? 'border-rose-300 bg-rose-50/40' : 'border-border-subtle bg-canvas-bg/50' }} p-4 space-y-3">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <div class="font-mono text-sm font-extrabold text-brand-navy">{{ $bin['code'] }}</div>
                                                <div class="text-[11px] font-medium text-slate-600 mt-0.5">
                                                    Pick Seq: <span class="font-mono font-bold">{{ $bin['seq'] }}</span> | Max: {{ $bin['max_kg'] }} kg
                                                </div>
                                            </div>
                                            @if ($bin['frozen'])
                                                <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-200 text-[11px] font-bold">FROZEN</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full bg-teal-50 text-teal-700 border border-teal-200 text-[11px] font-bold">ACTIVE</span>
                                            @endif
                                        </div>

                                        <div class="space-y-1">
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="text-slate-600">Capacity Used</span>
                                                <span class="font-bold tabular-nums text-slate-800">{{ $bin['used'] }}% ({{ $bin['skus'] }} SKUs)</span>
                                            </div>
                                            <div class="w-full h-2 rounded-full bg-white border border-border-subtle overflow-hidden">
                                                <div class="h-full {{ $barColor }} rounded-full" style="width: {{ $bin['used'] }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>

    <x-modal name="add-bin" title="Add New Storage Bin">
        <form action="#" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="code" label="Bin Barcode" placeholder="Z3-PIC-R02-B03" required />
                <x-form-input name="pick_sequence" type="number" label="Pick Sequence" value="180" required />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-form-input name="max_weight_kg" type="number" label="Max Weight (kg)" value="500" />
                <x-form-input name="max_volume_m3" type="number" label="Max Volume (m3)" value="4.5" />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <x-button variant="secondary" @click="$dispatch('close-modal', 'add-bin')">Cancel</x-button>
                <x-button type="submit">Create Bin</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>

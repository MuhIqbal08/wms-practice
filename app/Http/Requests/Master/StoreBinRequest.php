<?php

declare(strict_types=1);

namespace App\Http\Requests\Master;

use App\DTOs\Master\CreateBinDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('location.create') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $warehouseId = (int) $this->route('warehouse');

        return [
            'rack_id' => ['required', 'integer', 'exists:racks,id'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('bins', 'code')->where('warehouse_id', $warehouseId),
            ],
            'pick_sequence' => ['required', 'integer', 'min:0'],
            'max_weight_kg' => ['nullable', 'numeric', 'min:0'],
            'max_volume_m3' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function toDto(int $warehouseId): CreateBinDTO
    {
        $validated = $this->validated();

        return new CreateBinDTO(
            warehouseId: $warehouseId,
            rackId: (int) $validated['rack_id'],
            code: strtoupper(trim((string) $validated['code'])),
            pickSequence: (int) $validated['pick_sequence'],
            maxWeightKg: isset($validated['max_weight_kg']) ? (float) $validated['max_weight_kg'] : null,
            maxVolumeM3: isset($validated['max_volume_m3']) ? (float) $validated['max_volume_m3'] : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Requests\Inventory;

use App\DTOs\Inventory\CreateOpnameDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOpnameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('opname.create') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $warehouseId = (int) $this->session()->get('current_warehouse_id');

        return [
            'zone_id' => [
                'nullable',
                'integer',
                Rule::exists('zones', 'id')->where('warehouse_id', $warehouseId),
            ],
            'scheduled_date' => ['required', 'date'],
        ];
    }

    public function toDto(int $warehouseId, int $createdBy): CreateOpnameDTO
    {
        $validated = $this->validated();

        return new CreateOpnameDTO(
            warehouseId: $warehouseId,
            zoneId: isset($validated['zone_id']) && $validated['zone_id'] !== '' ? (int) $validated['zone_id'] : null,
            scheduledDate: (string) $validated['scheduled_date'],
            createdBy: $createdBy,
        );
    }
}

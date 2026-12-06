<?php

declare(strict_types=1);

namespace App\Http\Requests\Inbound;

use App\DTOs\Inbound\ExecutePutawayDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExecutePutawayRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('putaway.execute') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $warehouseId = (int) $this->session()->get('current_warehouse_id');

        return [
            'destination_bin_id' => [
                'required',
                'integer',
                Rule::exists('bins', 'id')->where('warehouse_id', $warehouseId),
            ],
            'qty' => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function toDto(int $putawayTaskId, int $actorId): ExecutePutawayDTO
    {
        $validated = $this->validated();

        return new ExecutePutawayDTO(
            putawayTaskId: $putawayTaskId,
            destinationBinId: (int) $validated['destination_bin_id'],
            qty: (float) $validated['qty'],
            actorId: $actorId,
        );
    }
}

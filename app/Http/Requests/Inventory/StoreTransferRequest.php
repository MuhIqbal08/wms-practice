<?php

declare(strict_types=1);

namespace App\Http\Requests\Inventory;

use App\DTOs\Inventory\CreateTransferDTO;
use App\Enums\TransferType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->can('transfer.create') || $user->can('transfer.execute'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $sourceWarehouseId = (int) $this->session()->get('current_warehouse_id');

        return [
            'type' => ['required', Rule::enum(TransferType::class)],
            'destination_warehouse_id' => ['nullable', 'integer', 'exists:warehouses,id'],
            'notes' => ['nullable', 'string'],
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'batch_id' => ['nullable', 'integer', 'exists:product_batches,id'],
            'source_bin_id' => [
                'required',
                'integer',
                Rule::exists('bins', 'id')->where('warehouse_id', $sourceWarehouseId),
            ],
            'destination_bin_id' => ['nullable', 'integer', 'exists:bins,id'],
            'qty' => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function toDto(int $sourceWarehouseId, int $actorId): CreateTransferDTO
    {
        $validated = $this->validated();
        $type = TransferType::from((string) $validated['type']);
        $destWarehouseId = $type === TransferType::BIN_TO_BIN
            ? $sourceWarehouseId
            : (int) ($validated['destination_warehouse_id'] ?? $sourceWarehouseId);

        return new CreateTransferDTO(
            sourceWarehouseId: $sourceWarehouseId,
            destinationWarehouseId: $destWarehouseId,
            type: $type,
            notes: $validated['notes'] ?? null,
            actorId: $actorId,
            items: [
                [
                    'product_id' => (int) $validated['product_id'],
                    'batch_id' => isset($validated['batch_id']) && $validated['batch_id'] !== '' ? (int) $validated['batch_id'] : null,
                    'source_bin_id' => (int) $validated['source_bin_id'],
                    'destination_bin_id' => isset($validated['destination_bin_id']) && $validated['destination_bin_id'] !== '' ? (int) $validated['destination_bin_id'] : null,
                    'qty' => (float) $validated['qty'],
                ],
            ],
        );
    }
}

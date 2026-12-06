<?php

declare(strict_types=1);

namespace App\Http\Requests\Outbound;

use App\DTOs\Outbound\ConfirmPickItemDTO;
use Illuminate\Foundation\Http\FormRequest;

class ConfirmPickItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->can('picking.execute') || $user->can('outbound.allocate'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'pick_list_item_id' => ['required', 'integer', 'exists:pick_list_items,id'],
            'qty_picked' => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function toDto(int $operatorId): ConfirmPickItemDTO
    {
        $validated = $this->validated();

        return new ConfirmPickItemDTO(
            pickListItemId: (int) $validated['pick_list_item_id'],
            qtyPicked: (float) $validated['qty_picked'],
            operatorId: $operatorId,
        );
    }
}

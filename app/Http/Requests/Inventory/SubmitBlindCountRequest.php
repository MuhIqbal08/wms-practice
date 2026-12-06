<?php

declare(strict_types=1);

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;

class SubmitBlindCountRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->can('opname.count') || $user->can('opname.create'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'opname_item_id' => ['required', 'integer', 'exists:stock_opname_items,id'],
            'counted_qty' => ['required', 'numeric', 'min:0'],
        ];
    }
}

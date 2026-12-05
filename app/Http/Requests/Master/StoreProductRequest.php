<?php

declare(strict_types=1);

namespace App\Http\Requests\Master;

use App\DTOs\Master\CreateProductDTO;
use App\Enums\RotationMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('product.create') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'barcode' => ['nullable', 'string', 'max:80', 'unique:products,barcode'],
            'name' => ['required', 'string', 'max:200'],
            'category' => ['nullable', 'string', 'max:100'],
            'base_uom' => ['required', 'string', 'max:20'],
            'rotation_method' => ['required', Rule::enum(RotationMethod::class)],
            'requires_batch' => ['nullable', 'boolean'],
            'requires_expiry' => ['nullable', 'boolean'],
            'requires_serial' => ['nullable', 'boolean'],
            'requires_qc' => ['nullable', 'boolean'],
            'shelf_life_days' => ['nullable', 'integer', 'min:1'],
            'min_stock_alert' => ['nullable', 'numeric', 'min:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'uoms' => ['nullable', 'array'],
            'uoms.*.uom_name' => ['required_with:uoms', 'string', 'max:20'],
            'uoms.*.conversion_factor' => ['required_with:uoms', 'numeric', 'gt:0'],
            'uoms.*.barcode' => ['nullable', 'string', 'max:80'],
        ];
    }

    public function toDto(): CreateProductDTO
    {
        $validated = $this->validated();

        $uoms = [];
        foreach ($validated['uoms'] ?? [] as $uom) {
            if (empty($uom['uom_name'])) {
                continue;
            }
            $uoms[] = [
                'uom_name' => strtoupper(trim((string) $uom['uom_name'])),
                'conversion_factor' => (float) $uom['conversion_factor'],
                'barcode' => ($uom['barcode'] ?? null) ?: null,
            ];
        }

        return new CreateProductDTO(
            sku: strtoupper(trim((string) $validated['sku'])),
            barcode: ($validated['barcode'] ?? null) ?: null,
            name: trim((string) $validated['name']),
            category: $validated['category'] ?? null,
            baseUom: strtoupper(trim((string) $validated['base_uom'])),
            rotationMethod: RotationMethod::from((string) $validated['rotation_method']),
            requiresBatch: (bool) ($validated['requires_batch'] ?? false),
            requiresExpiry: (bool) ($validated['requires_expiry'] ?? false),
            requiresSerial: (bool) ($validated['requires_serial'] ?? false),
            requiresQc: (bool) ($validated['requires_qc'] ?? false),
            shelfLifeDays: isset($validated['shelf_life_days']) ? (int) $validated['shelf_life_days'] : null,
            minStockAlert: (float) ($validated['min_stock_alert'] ?? 0),
            unitCost: (float) ($validated['unit_cost'] ?? 0),
            uoms: $uoms,
        );
    }
}

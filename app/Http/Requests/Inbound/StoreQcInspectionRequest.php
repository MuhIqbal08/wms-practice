<?php

declare(strict_types=1);

namespace App\Http\Requests\Inbound;

use App\DTOs\Inbound\QcInspectionDTO;
use Illuminate\Foundation\Http\FormRequest;

class StoreQcInspectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('qc.execute') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'passed_qty' => ['required', 'numeric', 'min:0'],
            'quarantine_qty' => ['required', 'numeric', 'min:0'],
            'rejected_qty' => ['required', 'numeric', 'min:0'],
            'failure_reason' => ['nullable', 'string'],
        ];
    }

    public function toDto(int $qcInspectionId, int $inspectorId): QcInspectionDTO
    {
        $validated = $this->validated();

        return new QcInspectionDTO(
            qcInspectionId: $qcInspectionId,
            passedQty: (float) $validated['passed_qty'],
            quarantineQty: (float) $validated['quarantine_qty'],
            rejectedQty: (float) $validated['rejected_qty'],
            failureReason: $validated['failure_reason'] ?? null,
            inspectorId: $inspectorId,
        );
    }
}

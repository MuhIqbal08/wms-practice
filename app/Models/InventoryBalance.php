<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryBalance extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'warehouse_id',
        'bin_id',
        'product_id',
        'batch_id',
        'qty_on_hand',
        'qty_allocated',
        'qty_quarantine',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qty_on_hand' => 'decimal:4',
            'qty_allocated' => 'decimal:4',
            'qty_quarantine' => 'decimal:4',
        ];
    }

    /**
     * Computed available quantity (on_hand - allocated).
     *
     * @return Attribute<float, never>
     */
    protected function availableQty(): Attribute
    {
        return Attribute::get(
            fn (): float => max(0.0, (float) $this->qty_on_hand - (float) $this->qty_allocated),
        );
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function bin(): BelongsTo
    {
        return $this->belongsTo(Bin::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'batch_id');
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\RotationMethod;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, LogsActivity, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'sku',
        'barcode',
        'name',
        'category',
        'base_uom',
        'rotation_method',
        'requires_batch',
        'requires_expiry',
        'requires_serial',
        'requires_qc',
        'shelf_life_days',
        'min_stock_alert',
        'unit_cost',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rotation_method' => RotationMethod::class,
            'requires_batch' => 'boolean',
            'requires_expiry' => 'boolean',
            'requires_serial' => 'boolean',
            'requires_qc' => 'boolean',
            'shelf_life_days' => 'integer',
            'min_stock_alert' => 'decimal:4',
            'unit_cost' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['sku', 'name', 'category', 'base_uom', 'rotation_method', 'min_stock_alert', 'unit_cost', 'is_active'])
            ->logOnlyDirty();
    }

    public function uoms(): HasMany
    {
        return $this->hasMany(ProductUom::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(ProductBatch::class);
    }

    public function inventoryBalances(): HasMany
    {
        return $this->hasMany(InventoryBalance::class);
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\QcStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QcInspection extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'qc_number',
        'warehouse_id',
        'goods_receipt_item_id',
        'product_id',
        'batch_id',
        'inspected_qty',
        'passed_qty',
        'rejected_qty',
        'status',
        'failure_reason',
        'inspected_by',
        'inspected_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'inspected_qty' => 'decimal:4',
            'passed_qty' => 'decimal:4',
            'rejected_qty' => 'decimal:4',
            'status' => QcStatus::class,
            'inspected_at' => 'immutable_datetime',
        ];
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function goodsReceiptItem(): BelongsTo
    {
        return $this->belongsTo(GoodsReceiptItem::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'batch_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }
}

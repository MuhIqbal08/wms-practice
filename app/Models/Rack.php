<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\RackFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rack extends Model
{
    /** @use HasFactory<RackFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'zone_id',
        'code',
        'aisle',
    ];

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function bins(): HasMany
    {
        return $this->hasMany(Bin::class);
    }
}

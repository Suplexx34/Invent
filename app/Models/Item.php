<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use BelongsToTenant, SoftDeletes;

    // tenant_id dan version sengaja tidak mass-assignable.
    protected $fillable = [
        'category_id',
        'unit_id',
        'sku',
        'name',
        'quantity',
        'min_stock',
        'unit_price',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'min_stock' => 'integer',
        'unit_price' => 'decimal:2',
        'version' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
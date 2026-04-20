<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryStock extends Model
{
    use HasFactory;

    protected $fillable = ['branch_id', 'product_variant_id', 'stock_on_hand', 'reserved_stock', 'reorder_point'];

    protected function casts(): array
    {
        return ['stock_on_hand' => 'integer', 'reserved_stock' => 'integer', 'reorder_point' => 'integer'];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}

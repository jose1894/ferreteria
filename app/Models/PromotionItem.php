<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromotionItem extends Model
{
    use HasFactory;

    protected $fillable = ['promotion_id', 'product_id', 'product_variant_id', 'discount_value', 'discount_percent', 'promo_price'];

    protected function casts(): array
    {
        return ['discount_value' => 'decimal:2', 'discount_percent' => 'decimal:2', 'promo_price' => 'decimal:2'];
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}

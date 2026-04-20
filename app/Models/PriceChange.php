<?php

namespace App\Models;

use App\Enums\PriceMode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceChange extends Model
{
    use HasFactory;

    protected $fillable = ['branch_id', 'product_id', 'product_variant_id', 'price_source', 'previous_price', 'new_price', 'reason', 'status', 'approved_by', 'approved_at', 'created_by', 'effective_from', 'effective_to'];

    protected function casts(): array
    {
        return ['price_source' => PriceMode::class, 'previous_price' => 'decimal:2', 'new_price' => 'decimal:2', 'approved_at' => 'datetime', 'effective_from' => 'datetime', 'effective_to' => 'datetime'];
    }

    public function authorizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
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

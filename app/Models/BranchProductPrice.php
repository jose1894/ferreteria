<?php

namespace App\Models;

use App\Enums\PriceMode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BranchProductPrice extends Model
{
    use HasFactory;

    protected $fillable = ['branch_id', 'product_variant_id', 'price', 'starts_at', 'ends_at', 'approved_by', 'approved_at', 'reason', 'is_active'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'approved_at' => 'datetime', 'is_active' => 'boolean', 'price' => 'decimal:2'];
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

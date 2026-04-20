<?php

namespace App\Services;

use App\Enums\PriceMode;
use App\Models\Branch;
use App\Models\BranchProductPrice;
use App\Models\PriceChange;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\PromotionItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PriceService
{
    public function resolve(ProductVariant $variant, ?Branch $branch = null): array
    {
        return app(PricingService::class)->resolveForVariant($variant, $branch);
    }

    public function authorize(Product $product, ProductVariant $variant, ?Branch $branch, float $price, PriceMode $source, string $reason, User $user): PriceChange
    {
        return DB::transaction(function () use ($product, $variant, $branch, $price, $source, $reason, $user) {
            $previousPrice = app(PricingService::class)->resolveForVariant($variant, $branch)['price'] ?? null;

            return PriceChange::create([
                'branch_id' => $branch?->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant->id,
                'price_source' => $source,
                'previous_price' => $previousPrice,
                'new_price' => $price,
                'reason' => $reason,
                'status' => 'approved',
                'approved_by' => $user->id,
                'approved_at' => now(),
                'created_by' => $user->id,
                'effective_from' => now(),
            ]);
        });
    }
}

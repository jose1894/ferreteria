<?php

namespace App\Services;

use App\Enums\PriceMode;
use App\Models\Branch;
use App\Models\BranchProductPrice;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\PromotionItem;
use Illuminate\Support\Carbon;

class PricingService
{
    public function resolveForVariant(ProductVariant $variant, ?Branch $branch = null, ?Carbon $at = null): array
    {
        $product = $variant->product;
        $now = $at ?? now();

        $globalPrice = $variant->base_price ?? $product->base_price;
        $branchPrice = null;

        if ($branch) {
            $branchPrice = BranchProductPrice::query()
                ->where('branch_id', $branch->id)
                ->where('product_variant_id', $variant->id)
                ->where('is_active', true)
                ->where(function ($query) use ($now) {
                    $query->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                })
                ->where(function ($query) use ($now) {
                    $query->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
                })
                ->first();
        }

        $promotion = PromotionItem::query()
            ->where(function ($query) use ($variant, $product) {
                $query->where('product_variant_id', $variant->id)
                    ->orWhere(function ($subQuery) use ($product) {
                        $subQuery->whereNull('product_variant_id')->where('product_id', $product->id);
                    });
            })
            ->whereHas('promotion', function ($query) use ($now) {
                $query->where('is_active', true)
                    ->whereNotNull('approved_by')
                    ->where(function ($subQuery) use ($now) {
                        $subQuery->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                    })
                    ->where(function ($subQuery) use ($now) {
                        $subQuery->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
                    });
            })
            ->latest('id')
            ->first();

        if ($promotion) {
            $price = $promotion->promo_price
                ?? ($promotion->discount_value !== null
                    ? max(0, ($branchPrice?->price ?? $globalPrice) - $promotion->discount_value)
                    : $branchPrice?->price ?? $globalPrice);

            return [
                'mode' => PriceMode::Promotion,
                'price' => (float) $price,
                'source_id' => $promotion->id,
            ];
        }

        if ($product->price_source === PriceMode::Branch->value && $branchPrice) {
            return [
                'mode' => PriceMode::Branch,
                'price' => (float) $branchPrice->price,
                'source_id' => $branchPrice->id,
            ];
        }

        return [
            'mode' => PriceMode::Global,
            'price' => (float) $globalPrice,
            'source_id' => $product->id,
        ];
    }
}

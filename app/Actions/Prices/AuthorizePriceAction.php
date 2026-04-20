<?php

namespace App\Actions\Prices;

use App\Enums\PriceMode;
use App\Models\Branch;
use App\Models\PriceChange;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\PriceService;

class AuthorizePriceAction
{
    public function __construct(private readonly PriceService $priceService)
    {
    }

    public function execute(Product $product, ProductVariant $variant, ?Branch $branch, float $price, PriceMode $source, string $reason, User $actor): PriceChange
    {
        return $this->priceService->authorize($product, $variant, $branch, $price, $source, $reason, $actor);
    }
}

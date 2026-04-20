<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CartService
{
    public function getActiveCart(User $user, int $branchId): Cart
    {
        return Cart::query()->firstOrCreate([
            'user_id' => $user->id,
            'branch_id' => $branchId,
            'status' => 'active',
        ], [
            'currency' => 'USD',
        ]);
    }

    public function addItem(User $user, int $branchId, int $variantId, int $quantity, ?string $specification = null): Cart
    {
        return DB::transaction(function () use ($user, $branchId, $variantId, $quantity, $specification) {
            $cart = $this->getActiveCart($user, $branchId);
            $variant = ProductVariant::query()->with('product')->findOrFail($variantId);
            $branch = Branch::findOrFail($branchId);

            $pricing = app(PricingService::class)->resolveForVariant($variant, $branch);
            $available = app(InventoryService::class)->available($branchId, $variantId);

            if ($available < $quantity) {
                throw new \RuntimeException('Insufficient stock.');
            }

            $item = CartItem::query()->firstOrNew([
                'cart_id' => $cart->id,
                'product_variant_id' => $variantId,
            ]);

            $item->quantity = ($item->exists ? $item->quantity : 0) + $quantity;
            $item->unit_price = $pricing['price'];
            $item->specification = $specification;
            $item->save();

            return $cart->load('items.variant.product');
        });
    }

    public function updateItem(User $user, int $branchId, int $itemId, int $quantity): Cart
    {
        return DB::transaction(function () use ($user, $branchId, $itemId, $quantity) {
            $cart = $this->getActiveCart($user, $branchId);
            $item = CartItem::query()->where('cart_id', $cart->id)->findOrFail($itemId);
            $available = app(InventoryService::class)->available($branchId, $item->product_variant_id);

            if ($available < $quantity) {
                throw new \RuntimeException('Insufficient stock.');
            }

            $item->quantity = $quantity;
            $item->save();

            return $cart->load('items.variant.product');
        });
    }

    public function removeItem(User $user, int $branchId, int $itemId): Cart
    {
        return DB::transaction(function () use ($user, $branchId, $itemId) {
            $cart = $this->getActiveCart($user, $branchId);
            $item = CartItem::query()->where('cart_id', $cart->id)->findOrFail($itemId);
            $item->delete();

            return $cart->load('items.variant.product');
        });
    }
}

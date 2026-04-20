<?php

namespace App\Livewire\Store;

use App\Actions\Prices\AuthorizePriceAction;
use App\Models\Branch;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\InventoryService;
use App\Services\PricingService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProductShow extends Component
{
    public Product $product;
    public ?int $branchId = null;
    public ?int $variantId = null;
    public int $quantity = 1;
    public string $specification = '';

    public function mount(Product $product): void
    {
        $this->product = $product->load(['category', 'variants.images', 'images']);
        $this->branchId = Branch::query()->where('code', 'HQ')->value('id');
        $this->variantId = $this->product->variants->first()?->id;
    }

    public function addToCart(\App\Services\CartService $cartService): void
    {
        abort_unless(Auth::user()?->hasRole('seller'), 403);
        abort_unless($this->variantId, 422);
        $cartService->addItem(Auth::user(), $this->branchId, $this->variantId, $this->quantity, $this->specification ?: null);
        session()->flash('status', 'Added to cart');
    }

    public function render(PricingService $pricingService, InventoryService $inventoryService)
    {
        $branch = $this->branchId ? Branch::find($this->branchId) : null;
        $variant = $this->variantId ? ProductVariant::with('product')->find($this->variantId) : null;

        $pricing = $variant ? $pricingService->resolveForVariant($variant, $branch) : null;
        $available = $variant && $branch ? $inventoryService->available($branch->id, $variant->id) : 0;

        return view('livewire.store.product-show', compact('pricing', 'available', 'branch'))
            ->layout('components.layouts.store');
    }
}

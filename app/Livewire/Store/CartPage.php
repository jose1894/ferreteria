<?php

namespace App\Livewire\Store;

use App\Models\Branch;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CartPage extends Component
{
    public ?int $branchId = null;

    public function mount(): void
    {
        $this->branchId = Auth::user()->branches()->first()?->id;
    }

    public function remove(int $itemId, CartService $cartService): void
    {
        abort_unless($this->branchId, 403);
        $cartService->removeItem(Auth::user(), $this->branchId, $itemId);
    }

    public function render(CartService $cartService)
    {
        $branches = Auth::user()->branches()->get();
        $branch = $this->branchId ? Branch::find($this->branchId) : $branches->first();
        $cart = $branch ? $cartService->getActiveCart(Auth::user(), $branch->id)->load('items.variant.product') : null;

        return view('livewire.store.cart-page', compact('cart', 'branches'))
            ->layout('components.layouts.store');
    }
}

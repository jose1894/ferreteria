<?php

namespace App\Livewire\Store;

use App\Models\Branch;
use App\Services\OrderService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CheckoutPage extends Component
{
    public ?int $branchId = null;
    public string $customer_name = '';
    public string $customer_phone = '';
    public string $customer_email = '';
    public string $dispatch_type = 'retire_en_sucursal';
    public ?string $notes = null;

    public function mount(): void
    {
        $this->branchId = Auth::user()->branches()->first()?->id;
    }

    public function submit(OrderService $orderService)
    {
        $branch = $this->branchId ? Branch::find($this->branchId) : null;
        abort_unless($branch, 403);

        $cart = app(\App\Services\CartService::class)->getActiveCart(Auth::user(), $branch->id);
        $order = $orderService->createFromCart(Auth::user(), $cart, [
            'name' => $this->customer_name,
            'phone' => $this->customer_phone,
            'email' => $this->customer_email,
            'notes' => $this->notes,
        ], $this->dispatch_type);

        return redirect()->route('seller.orders.show', $order);
    }

    public function render()
    {
        return view('livewire.store.checkout-page', ['branches' => Auth::user()->branches()->get()])
            ->layout('components.layouts.store');
    }
}

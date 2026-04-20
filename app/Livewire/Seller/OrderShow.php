<?php

namespace App\Livewire\Seller;

use App\Models\Order;
use Livewire\Component;

class OrderShow extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        $this->order = $order->load('items.variant.product', 'payment', 'dispatch', 'branch');
    }

    public function render()
    {
        return view('livewire.seller.order-show')
            ->layout('components.layouts.app');
    }
}

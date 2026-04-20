<?php

namespace App\Livewire\Seller;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\Order;

class OrdersIndex extends Component
{
    public function render()
    {
        $orders = Order::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->with('branch', 'payment', 'dispatch')
            ->get();

        return view('livewire.seller.orders-index', compact('orders'))
            ->layout('components.layouts.app');
    }
}

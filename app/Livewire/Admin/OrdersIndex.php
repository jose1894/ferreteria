<?php

namespace App\Livewire\Admin;

use App\Actions\Orders\ApproveOrderAction;
use App\Actions\Orders\CancelOrderAction;
use App\Models\Order;
use Livewire\Component;

class OrdersIndex extends Component
{
    public function approve(int $orderId, ApproveOrderAction $action): void
    {
        $action->execute(Order::findOrFail($orderId), auth()->user());
        session()->flash('status', 'Order approved');
    }

    public function cancel(int $orderId, CancelOrderAction $action): void
    {
        $action->execute(Order::findOrFail($orderId), auth()->user());
        session()->flash('status', 'Order cancelled');
    }

    public function render()
    {
        $orders = Order::query()->latest()->with('user', 'branch', 'payment', 'dispatch')->get();

        return view('livewire.admin.orders-index', compact('orders'))
            ->layout('components.layouts.admin');
    }
}

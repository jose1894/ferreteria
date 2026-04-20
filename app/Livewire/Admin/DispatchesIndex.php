<?php

namespace App\Livewire\Admin;

use App\Actions\Dispatches\UpdateDispatchAction;
use App\Models\Order;
use Livewire\Component;

class DispatchesIndex extends Component
{
    public function render()
    {
        $orders = Order::query()->latest()->with('dispatch')->get();

        return view('livewire.admin.dispatches-index', compact('orders'))
            ->layout('components.layouts.admin');
    }
}

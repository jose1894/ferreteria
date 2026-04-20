<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Dispatch;
use App\Models\User;
use Livewire\Component;

class ReportsIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.reports-index', [
            'metrics' => [
                'users' => User::count(),
                'orders' => Order::count(),
                'payments' => Payment::count(),
                'dispatches' => Dispatch::count(),
            ],
        ])->layout('components.layouts.admin');
    }
}

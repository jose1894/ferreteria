<?php

namespace App\Livewire\Admin;

use App\Models\BranchProductPrice;
use Livewire\Component;

class PriceManagementIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.price-management-index', [
            'prices' => BranchProductPrice::query()->latest()->with(['branch', 'variant.product'])->get(),
        ])->layout('components.layouts.admin');
    }
}

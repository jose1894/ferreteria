<?php

namespace App\Livewire\Admin;

use App\Models\InventoryStock;
use Livewire\Component;

class InventoryIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.inventory-index', [
            'stocks' => InventoryStock::query()->latest()->with(['branch', 'variant.product'])->get(),
        ])->layout('components.layouts.admin');
    }
}

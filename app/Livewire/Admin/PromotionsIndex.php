<?php

namespace App\Livewire\Admin;

use App\Models\Promotion;
use Livewire\Component;

class PromotionsIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.promotions-index', [
            'promotions' => Promotion::query()->latest()->withCount('items')->get(),
        ])->layout('components.layouts.admin');
    }
}

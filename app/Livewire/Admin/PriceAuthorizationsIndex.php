<?php

namespace App\Livewire\Admin;

use App\Models\PriceChange;
use Livewire\Component;

class PriceAuthorizationsIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.price-authorizations-index', [
            'changes' => PriceChange::query()->latest()->with('authorizer')->get(),
        ])->layout('components.layouts.admin');
    }
}

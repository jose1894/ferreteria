<?php

namespace App\Livewire\Admin;

use App\Models\Banner;
use Livewire\Component;

class BannersIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.banners-index', [
            'banners' => Banner::query()->latest()->get(),
        ])->layout('components.layouts.admin');
    }
}

<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use Livewire\Component;

class ProductsIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.products-index', ['products' => Product::query()->latest()->with('category')->get()])
            ->layout('components.layouts.admin');
    }
}

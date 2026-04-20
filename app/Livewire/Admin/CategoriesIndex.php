<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Livewire\Component;

class CategoriesIndex extends Component
{
    public function render()
    {
        $roots = Category::whereNull('parent_id')
            ->with(['childrenRecursive' => function($q){ $q->with('childrenRecursive'); }])
            ->get();
        return view('livewire.admin.categories-index', ['roots' => $roots])
            ->layout('components.layouts.admin');
    }
}

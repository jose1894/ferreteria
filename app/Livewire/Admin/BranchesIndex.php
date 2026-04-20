<?php

namespace App\Livewire\Admin;

use App\Models\Branch;
use Livewire\Component;

class BranchesIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.branches-index', ['branches' => Branch::query()->latest()->get()])
            ->layout('components.layouts.admin');
    }
}

<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;

class UsersIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.users-index', [
            'users' => User::query()->latest()->with('branches')->get(),
        ])->layout('components.layouts.admin');
    }
}

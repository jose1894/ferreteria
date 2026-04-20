<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class SettingsIndex extends Component
{
    public function render()
    {
        return view('livewire.admin.settings-index')
            ->layout('components.layouts.admin');
    }
}

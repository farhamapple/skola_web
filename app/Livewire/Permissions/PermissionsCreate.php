<?php

namespace App\Livewire\Permissions;

use Livewire\Component;
use Spatie\Permission\Models\Permission;

class PermissionsCreate extends Component
{
    public $name = '';

    protected $rules = [
        'name' => 'required|string|max:255|unique:permissions,name',
    ];

    public function save()
    {
        $this->validate();
        Permission::create(['name' => $this->name]);
        session()->flash('message', 'Permission created successfully.');
        return $this->redirect(route('permissions.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.permissions.permissions-create')
            ->layout('layouts.app');
    }
}

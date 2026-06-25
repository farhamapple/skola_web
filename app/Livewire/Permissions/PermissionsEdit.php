<?php

namespace App\Livewire\Permissions;

use Livewire\Component;
use Spatie\Permission\Models\Permission;

class PermissionsEdit extends Component
{
    public $permissionId;
    public $name = '';

    protected $rules = [
        'name' => 'required|string|max:255',
    ];

    public function mount($id)
    {
        $permission = Permission::findOrFail($id);
        $this->permissionId = $permission->id;
        $this->name = $permission->name;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $this->permissionId,
        ]);

        $permission = Permission::findOrFail($this->permissionId);
        $permission->update(['name' => $this->name]);
        session()->flash('message', 'Permission updated successfully.');
        return $this->redirect(route('permissions.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.permissions.permissions-edit')
            ->layout('layouts.app');
    }
}

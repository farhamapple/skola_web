<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    protected $queryString = ['search'];

    public function deleteRole($id)
    {
        $role = Role::findOrFail($id);
        if ($role->name === 'super-admin') {
            session()->flash('error', 'Cannot delete super-admin role.');
            return;
        }
        $role->delete();
        session()->flash('message', 'Role deleted successfully.');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $roles = Role::where('name', 'like', '%' . $this->search . '%')
            ->with('permissions')
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.roles.roles-index', compact('roles'))
            ->layout('layouts.app');
    }
}

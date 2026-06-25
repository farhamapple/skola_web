<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UsersIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $selectedRole = '';

    protected $queryString = ['search', 'selectedRole'];

    public function deleteUser($id)
    {
        $this->authorize('user-delete');
        
        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            session()->flash('error', 'Tidak dapat menghapus user yang sedang login.');
            return;
        }
        
        if ($user->hasRole('super-admin')) {
            session()->flash('error', 'Tidak dapat menghapus Super Admin.');
            return;
        }
        
        $user->delete();
        session()->flash('message', 'User berhasil dihapus.');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedRole()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = User::query()
            ->with('roles')
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });

        if ($this->selectedRole) {
            $query->role($this->selectedRole);
        }

        $users = $query->orderBy('name')->paginate($this->perPage);

        $roles = \Spatie\Permission\Models\Role::orderBy('name')->get();

        return view('livewire.users.users-index', compact('users', 'roles'))
            ->layout('layouts.app');
    }
}

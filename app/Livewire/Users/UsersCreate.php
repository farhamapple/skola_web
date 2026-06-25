<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsersCreate extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $selectedRoles = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
        'selectedRoles' => 'required|array|min:1',
    ];

    public function save()
    {
        $this->authorize('user-create');
        
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        $user->syncRoles($this->selectedRoles);

        session()->flash('message', 'User berhasil dibuat.');

        return redirect()->route('users.index');
    }

    public function render()
    {
        $roles = Role::orderBy('name')->get();

        return view('livewire.users.users-create', compact('roles'))
            ->layout('layouts.app');
    }
}

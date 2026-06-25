<?php

namespace App\Livewire\Teachers;

use App\Models\Teacher;
use Livewire\Component;
use Livewire\WithPagination;

class TeachersIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    protected $queryString = ['search'];

    public function deleteTeacher($id)
    {
        $this->authorize('teacher-delete');
        
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();
        
        session()->flash('message', 'Teacher berhasil dihapus.');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $teachers = Teacher::query()
            ->with(['user', 'homeroomClassrooms'])
            ->where(function($q) {
                $q->where('full_name', 'like', '%' . $this->search . '%')
                  ->orWhere('nip', 'like', '%' . $this->search . '%');
            })
            ->orderBy('full_name')
            ->paginate($this->perPage);

        return view('livewire.teachers.teachers-index', compact('teachers'))
            ->layout('layouts.app');
    }
}

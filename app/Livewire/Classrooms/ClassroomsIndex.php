<?php

namespace App\Livewire\Classrooms;

use App\Models\Classroom;
use Livewire\Component;
use Livewire\WithPagination;

class ClassroomsIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    protected $queryString = ['search'];

    public function deleteClassroom($id)
    {
        $this->authorize('classroom-delete');
        
        $classroom = Classroom::findOrFail($id);
        $classroom->delete();
        
        session()->flash('message', 'Classroom berhasil dihapus.');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $classrooms = Classroom::query()
            ->with(['teacher.user', 'enrollments.student'])
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('academic_year', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->paginate($this->perPage);

        return view('livewire.classrooms.classrooms-index', compact('classrooms'))
            ->layout('layouts.app');
    }
}

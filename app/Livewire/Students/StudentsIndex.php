<?php

namespace App\Livewire\Students;

use App\Models\Student;
use Livewire\Component;
use Livewire\WithPagination;

class StudentsIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    protected $queryString = ['search'];

    public function deleteStudent($id)
    {
        $this->authorize('student-delete');
        
        $student = Student::findOrFail($id);
        $student->delete();
        
        session()->flash('message', 'Student berhasil dihapus.');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $students = Student::query()
            ->with(['enrollments.classroom'])
            ->where(function($q) {
                $q->where('full_name', 'like', '%' . $this->search . '%')
                  ->orWhere('nis', 'like', '%' . $this->search . '%');
            })
            ->orderBy('full_name')
            ->paginate($this->perPage);

        return view('livewire.students.students-index', compact('students'))
            ->layout('layouts.app');
    }
}

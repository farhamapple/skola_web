<?php

namespace App\Livewire\Subjects;

use App\Models\Subject;
use Livewire\Component;
use Livewire\WithPagination;

class SubjectsIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    protected $queryString = ['search'];

    public function deleteSubject($id)
    {
        $this->authorize('subject-delete');

        Subject::findOrFail($id)->delete();

        session()->flash('message', 'Subject berhasil dihapus.');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $subjects = Subject::where(function ($q) {
            $q->where('code', 'like', '%' . $this->search . '%')
              ->orWhere('name', 'like', '%' . $this->search . '%');
        })
            ->orderBy('code')
            ->paginate($this->perPage);

        return view('livewire.subjects.subjects-index', compact('subjects'))
            ->layout('layouts.app');
    }
}

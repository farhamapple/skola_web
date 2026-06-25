<?php

namespace App\Livewire\Enrollments;

use App\Models\Enrollment;
use Livewire\Component;
use Livewire\WithPagination;

class EnrollmentIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    protected $queryString = ['search'];

    public function deleteEnrollment($id)
    {
        $this->authorize('enrollment-delete');

        Enrollment::findOrFail($id)->delete();

        session()->flash('message', 'Enrollment berhasil dihapus.');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $enrollments = Enrollment::with(['student', 'classroom.teacher'])
            ->where(function ($q) {
                $q->where('academic_year', 'like', '%' . $this->search . '%')
                  ->orWhereHas('student', fn($sq) => $sq->where('full_name', 'like', '%' . $this->search . '%'))
                  ->orWhereHas('classroom', fn($cq) => $cq->where('name', 'like', '%' . $this->search . '%'));
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.enrollments.enrollment-index', compact('enrollments'))
            ->layout('layouts.app');
    }
}

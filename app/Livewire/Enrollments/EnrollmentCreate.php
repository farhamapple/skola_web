<?php

namespace App\Livewire\Enrollments;

use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\Student;
use Livewire\Component;

class EnrollmentCreate extends Component
{
    public $student_id;
    public $classroom_id;
    public $academic_year;
    public $enrollment_date;
    public $status = 'active';
    public $searchStudent = '';

    protected $rules = [
        'student_id' => 'required|exists:students,id',
        'classroom_id' => 'required|exists:classrooms,id',
        'academic_year' => 'required|string|max:20',
        'enrollment_date' => 'required|date',
        'status' => 'required|in:active,inactive,graduated',
    ];

    public function mount()
    {
        $this->enrollment_date = now()->format('Y-m-d');
    }

    public function save()
    {
        $this->authorize('enrollment-create');

        $this->validate();

        Enrollment::create([
            'student_id' => $this->student_id,
            'classroom_id' => $this->classroom_id,
            'academic_year' => $this->academic_year,
            'enrollment_date' => $this->enrollment_date,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Enrollment berhasil dibuat.');

        return redirect()->route('enrollments.index');
    }

    public function render()
    {
        $filteredStudents = Student::where('full_name', 'like', '%' . $this->searchStudent . '%')
            ->orderBy('full_name')
            ->limit(50)
            ->get();

        $classrooms = Classroom::with('teacher')->orderBy('name')->get();

        return view('livewire.enrollments.enrollment-create', compact('filteredStudents', 'classrooms'))
            ->layout('layouts.app');
    }
}

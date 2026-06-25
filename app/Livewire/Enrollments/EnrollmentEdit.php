<?php

namespace App\Livewire\Enrollments;

use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\Student;
use Livewire\Component;

class EnrollmentEdit extends Component
{
    public Enrollment $enrollment;
    public $student_id;
    public $classroom_id;
    public $academic_year;
    public $enrollment_date;
    public $status;
    public $searchStudent = '';

    public function mount(Enrollment $enrollment)
    {
        $this->authorize('enrollment-edit');

        $this->enrollment = $enrollment;
        $this->student_id = $enrollment->student_id;
        $this->classroom_id = $enrollment->classroom_id;
        $this->academic_year = $enrollment->academic_year;
        $this->enrollment_date = $enrollment->enrollment_date?->format('Y-m-d');
        $this->status = $enrollment->status;
    }

    protected function rules()
    {
        return [
            'student_id' => 'required|exists:students,id',
            'classroom_id' => 'required|exists:classrooms,id',
            'academic_year' => 'required|string|max:20',
            'enrollment_date' => 'required|date',
            'status' => 'required|in:active,inactive,graduated',
        ];
    }

    public function update()
    {
        $this->validate();

        $this->enrollment->update([
            'student_id' => $this->student_id,
            'classroom_id' => $this->classroom_id,
            'academic_year' => $this->academic_year,
            'enrollment_date' => $this->enrollment_date,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Enrollment berhasil diupdate.');

        return redirect()->route('enrollments.index');
    }

    public function render()
    {
        $selectedStudent = $this->student_id ? Student::find($this->student_id) : null;

        $filteredStudents = Student::where('full_name', 'like', '%' . $this->searchStudent . '%')
            ->orderBy('full_name')
            ->limit(50)
            ->get();

        $classrooms = Classroom::with('teacher')->orderBy('name')->get();

        return view('livewire.enrollments.enrollment-edit', compact('filteredStudents', 'classrooms', 'selectedStudent'))
            ->layout('layouts.app');
    }
}

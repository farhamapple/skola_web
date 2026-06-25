<?php

namespace App\Livewire\Classrooms;

use App\Models\Classroom;
use App\Models\Teacher;
use Livewire\Component;

class ClassroomsCreate extends Component
{
    public $name;
    public $academic_year;
    public $teacher_id;
    public $capacity = 40;
    public $searchTeacher = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'academic_year' => 'required|string|max:20',
        'teacher_id' => 'nullable|exists:teachers,id',
        'capacity' => 'required|integer|min:1|max:50',
    ];

    public function save()
    {
        $this->authorize('classroom-create');

        $this->validate();

        Classroom::create([
            'name' => $this->name,
            'academic_year' => $this->academic_year,
            'teacher_id' => $this->teacher_id,
            'capacity' => $this->capacity,
        ]);

        session()->flash('message', 'Classroom berhasil dibuat.');

        return redirect()->route('classrooms.index');
    }

    public function render()
    {
        $filteredTeachers = Teacher::where('is_active', true)
            ->when($this->searchTeacher, fn($q) => $q->where('full_name', 'like', '%' . $this->searchTeacher . '%'))
            ->orderBy('full_name')
            ->limit(50)
            ->get();

        return view('livewire.classrooms.classrooms-create', compact('filteredTeachers'))
            ->layout('layouts.app');
    }
}

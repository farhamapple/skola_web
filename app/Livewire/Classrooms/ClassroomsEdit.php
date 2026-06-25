<?php

namespace App\Livewire\Classrooms;

use App\Models\Classroom;
use App\Models\Teacher;
use Livewire\Component;

class ClassroomsEdit extends Component
{
    public Classroom $classroom;
    public $name;
    public $academic_year;
    public $teacher_id;
    public $capacity;
    public $searchTeacher = '';

    public function mount(Classroom $classroom)
    {
        $this->authorize('classroom-edit');

        $this->classroom = $classroom;
        $this->name = $classroom->name;
        $this->academic_year = $classroom->academic_year;
        $this->teacher_id = $classroom->teacher_id;
        $this->capacity = $classroom->capacity;
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'academic_year' => 'required|string|max:20',
            'teacher_id' => 'nullable|exists:teachers,id',
            'capacity' => 'required|integer|min:1|max:50',
        ];
    }

    public function update()
    {
        $this->validate();

        $this->classroom->update([
            'name' => $this->name,
            'academic_year' => $this->academic_year,
            'teacher_id' => $this->teacher_id,
            'capacity' => $this->capacity,
        ]);

        session()->flash('message', 'Classroom berhasil diupdate.');

        return redirect()->route('classrooms.index');
    }

    public function render()
    {
        $selectedTeacher = $this->teacher_id ? Teacher::find($this->teacher_id) : null;

        $filteredTeachers = Teacher::where('is_active', true)
            ->when($this->searchTeacher, fn($q) => $q->where('full_name', 'like', '%' . $this->searchTeacher . '%'))
            ->orderBy('full_name')
            ->limit(50)
            ->get();

        return view('livewire.classrooms.classrooms-edit', compact('filteredTeachers', 'selectedTeacher'))
            ->layout('layouts.app');
    }
}

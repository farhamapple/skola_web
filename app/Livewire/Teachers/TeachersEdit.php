<?php

namespace App\Livewire\Teachers;

use App\Models\Teacher;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class TeachersEdit extends Component
{
    public Teacher $teacher;
    public $nip;
    public $full_name;
    public $place_of_birth;
    public $date_of_birth;
    public $gender;
    public $address;
    public $phone_number;
    public $education_background;

    public function mount(Teacher $teacher)
    {
        $this->authorize('teacher-edit');
        
        $this->teacher = $teacher;
        $this->nip = $teacher->nip;
        $this->full_name = $teacher->full_name;
        $this->place_of_birth = $teacher->place_of_birth;
        $this->date_of_birth = $teacher->date_of_birth->format('Y-m-d');
        $this->gender = $teacher->gender;
        $this->address = $teacher->address;
        $this->phone_number = $teacher->phone_number;
        $this->education_background = $teacher->education_background;
    }

    protected function rules()
    {
        return [
            'nip' => 'nullable|string|max:50|unique:teachers,nip,' . $this->teacher->id,
            'full_name' => 'required|string|max:255',
            'place_of_birth' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:L,P',
            'address' => 'required|string',
            'phone_number' => 'nullable|string|max:20',
            'education_background' => 'nullable|string|max:255',
        ];
    }

    public function update()
    {
        $this->validate();

        $this->teacher->user->update([
            'name' => $this->full_name,
        ]);

        $this->teacher->update([
            'nip' => $this->nip,
            'full_name' => $this->full_name,
            'place_of_birth' => $this->place_of_birth,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'address' => $this->address,
            'phone_number' => $this->phone_number,
            'education_background' => $this->education_background,
        ]);

        session()->flash('message', 'Teacher berhasil diupdate.');

        return redirect()->route('teachers.index');
    }

    public function render()
    {
        return view('livewire.teachers.teachers-edit')
            ->layout('layouts.app');
    }
}

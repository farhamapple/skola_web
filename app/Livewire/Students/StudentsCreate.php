<?php

namespace App\Livewire\Students;

use App\Models\Student;
use Livewire\Component;

class StudentsCreate extends Component
{
    public $nis;
    public $full_name;
    public $place_of_birth;
    public $date_of_birth;
    public $gender;
    public $religion;
    public $blood_type;
    public $address;
    public $phone_number;
    public $parent_name;
    public $parent_phone;

    protected $rules = [
        'nis' => 'required|string|unique:students,nis|max:50',
        'full_name' => 'required|string|max:255',
        'place_of_birth' => 'required|string|max:255',
        'date_of_birth' => 'required|date',
        'gender' => 'required|in:L,P',
        'religion' => 'nullable|string|max:50',
        'blood_type' => 'nullable|string|max:3',
        'address' => 'required|string',
        'phone_number' => 'nullable|string|max:20',
        'parent_name' => 'required|string|max:255',
        'parent_phone' => 'required|string|max:20',
    ];

    public function save()
    {
        $this->authorize('student-create');
        
        $this->validate();

        Student::create([
            'nis' => $this->nis,
            'full_name' => $this->full_name,
            'place_of_birth' => $this->place_of_birth,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'religion' => $this->religion,
            'blood_type' => $this->blood_type,
            'address' => $this->address,
            'phone_number' => $this->phone_number,
            'parent_name' => $this->parent_name,
            'parent_phone' => $this->parent_phone,
        ]);

        session()->flash('message', 'Student berhasil dibuat.');
        return redirect()->route('students.index');
    }

    public function render()
    {
        return view('livewire.students.students-create')
            ->layout('layouts.app');
    }
}

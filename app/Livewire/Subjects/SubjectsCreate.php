<?php

namespace App\Livewire\Subjects;

use App\Models\Subject;
use Livewire\Component;

class SubjectsCreate extends Component
{
    public $code;
    public $name;
    public $description;
    public $credit_hours;

    protected $rules = [
        'code' => 'required|string|max:20|unique:subjects,code',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'credit_hours' => 'nullable|integer|min:1|max:40',
    ];

    public function save()
    {
        $this->authorize('subject-create');

        $this->validate();

        Subject::create([
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'credit_hours' => $this->credit_hours,
        ]);

        session()->flash('message', 'Subject berhasil dibuat.');

        return redirect()->route('subjects.index');
    }

    public function render()
    {
        return view('livewire.subjects.subjects-create')
            ->layout('layouts.app');
    }
}

<?php

namespace App\Livewire\Subjects;

use App\Models\Subject;
use Livewire\Component;

class SubjectsEdit extends Component
{
    public Subject $subject;
    public $code;
    public $name;
    public $description;
    public $credit_hours;

    public function mount(Subject $subject)
    {
        $this->authorize('subject-edit');

        $this->subject = $subject;
        $this->code = $subject->code;
        $this->name = $subject->name;
        $this->description = $subject->description;
        $this->credit_hours = $subject->credit_hours;
    }

    protected function rules()
    {
        return [
            'code' => 'required|string|max:20|unique:subjects,code,' . $this->subject->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credit_hours' => 'nullable|integer|min:1|max:40',
        ];
    }

    public function update()
    {
        $this->validate();

        $this->subject->update([
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'credit_hours' => $this->credit_hours,
        ]);

        session()->flash('message', 'Subject berhasil diupdate.');

        return redirect()->route('subjects.index');
    }

    public function render()
    {
        return view('livewire.subjects.subjects-edit')
            ->layout('layouts.app');
    }
}

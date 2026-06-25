<?php

namespace App\Livewire\Teachers;

use App\Models\Teacher;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TeachersCreate extends Component
{
    public $nip;
    public $full_name;
    public $place_of_birth;
    public $date_of_birth;
    public $gender;
    public $address;
    public $phone_number;
    public $education_background;

    protected $rules = [
        'nip' => 'nullable|string|unique:teachers,nip|max:50',
        'full_name' => 'required|string|max:255',
        'place_of_birth' => 'required|string|max:255',
        'date_of_birth' => 'required|date',
        'gender' => 'required|in:L,P',
        'address' => 'required|string',
        'phone_number' => 'nullable|string|max:20',
        'education_background' => 'nullable|string|max:255',
    ];

    private function generateEmail(): string
    {
        $base = $this->nip
            ? $this->nip
            : 'guru.' . Str::slug($this->full_name);

        $email = $base . '@skola.test';
        $counter = 1;

        while (User::where('email', $email)->exists()) {
            $email = $base . $counter . '@skola.test';
            $counter++;
        }

        return $email;
    }

    public function save()
    {
        $this->authorize('teacher-create');
        
        $this->validate();

        $email = $this->generateEmail();

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $this->full_name,
                'email' => $email,
                'password' => Hash::make('password'),
            ]);

            $user->assignRole('teacher');

            Teacher::create([
                'user_id' => $user->id,
                'nip' => $this->nip,
                'full_name' => $this->full_name,
                'place_of_birth' => $this->place_of_birth,
                'date_of_birth' => $this->date_of_birth,
                'gender' => $this->gender,
                'address' => $this->address,
                'phone_number' => $this->phone_number,
                'education_background' => $this->education_background,
            ]);

            DB::commit();
            session()->flash('message', 'Teacher berhasil dibuat.');
            return redirect()->route('teachers.index');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.teachers.teachers-create')
            ->layout('layouts.app');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'credit_hours',
    ];

    /**
     * Relasi ke Teachers yang mengajar mata pelajaran ini
     */
    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class, 'subject_teacher')
            ->withPivot('classroom_id', 'academic_year')
            ->withTimestamps();
    }

    /**
     * Relasi ke Classrooms yang mengajarkan mata pelajaran ini
     */
    public function classrooms(): BelongsToMany
    {
        return $this->belongsToMany(Classroom::class, 'subject_teacher')
            ->withPivot('teacher_id', 'academic_year')
            ->withTimestamps();
    }

    /**
     * Get teaching assignments
     */
    public function teachingAssignments()
    {
        return $this->hasMany(SubjectTeacher::class);
    }
}

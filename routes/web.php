<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::prefix('roles')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', App\Livewire\Roles\RolesIndex::class)->name('roles.index');
        Route::get('/create', App\Livewire\Roles\RolesCreate::class)->name('roles.create');
        Route::get('/{id}/edit', App\Livewire\Roles\RolesEdit::class)->name('roles.edit');
    });

Route::prefix('permissions')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', App\Livewire\Permissions\PermissionsIndex::class)->name('permissions.index');
        Route::get('/create', App\Livewire\Permissions\PermissionsCreate::class)->name('permissions.create');
        Route::get('/{id}/edit', App\Livewire\Permissions\PermissionsEdit::class)->name('permissions.edit');
    });

Route::prefix('users')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', App\Livewire\Users\UsersIndex::class)->name('users.index')->middleware('can:user-list');
        Route::get('/create', App\Livewire\Users\UsersCreate::class)->name('users.create')->middleware('can:user-create');
        Route::get('/{user}/edit', App\Livewire\Users\UsersEdit::class)->name('users.edit')->middleware('can:user-edit');
    });

Route::prefix('students')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', App\Livewire\Students\StudentsIndex::class)->name('students.index')->middleware('can:student-list');
        Route::get('/create', App\Livewire\Students\StudentsCreate::class)->name('students.create')->middleware('can:student-create');
        Route::get('/{student}/edit', App\Livewire\Students\StudentsEdit::class)->name('students.edit')->middleware('can:student-edit');
    });

Route::prefix('teachers')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', App\Livewire\Teachers\TeachersIndex::class)->name('teachers.index')->middleware('can:teacher-list');
        Route::get('/create', App\Livewire\Teachers\TeachersCreate::class)->name('teachers.create')->middleware('can:teacher-create');
        Route::get('/{teacher}/edit', App\Livewire\Teachers\TeachersEdit::class)->name('teachers.edit')->middleware('can:teacher-edit');
    });

Route::prefix('classrooms')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', App\Livewire\Classrooms\ClassroomsIndex::class)->name('classrooms.index')->middleware('can:classroom-list');
        Route::get('/create', App\Livewire\Classrooms\ClassroomsCreate::class)->name('classrooms.create')->middleware('can:classroom-create');
        Route::get('/{classroom}/edit', App\Livewire\Classrooms\ClassroomsEdit::class)->name('classrooms.edit')->middleware('can:classroom-edit');
    });

Route::prefix('subjects')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', App\Livewire\Subjects\SubjectsIndex::class)->name('subjects.index')->middleware('can:subject-list');
        Route::get('/create', App\Livewire\Subjects\SubjectsCreate::class)->name('subjects.create')->middleware('can:subject-create');
        Route::get('/{subject}/edit', App\Livewire\Subjects\SubjectsEdit::class)->name('subjects.edit')->middleware('can:subject-edit');
    });

Route::prefix('enrollments')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', App\Livewire\Enrollments\EnrollmentIndex::class)->name('enrollments.index')->middleware('can:enrollment-list');
        Route::get('/create', App\Livewire\Enrollments\EnrollmentCreate::class)->name('enrollments.create')->middleware('can:enrollment-create');
        Route::get('/{enrollment}/edit', App\Livewire\Enrollments\EnrollmentEdit::class)->name('enrollments.edit')->middleware('can:enrollment-edit');
    });

require __DIR__.'/auth.php';

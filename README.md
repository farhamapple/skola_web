# Skola Web — School Management System

Aplikasi manajemen sekolah berbasis **Laravel 12**, **Livewire 3**, **Tailwind CSS**, dan **Spatie Laravel-Permission**.

## Fitur

- **Auth** — Login, register, reset password, verifikasi email (Laravel Breeze + Volt)
- **Role & Permission** — RBAC dengan 52 permissions, 5 roles (super-admin, admin, teacher, student, parent)
- **Users** — CRUD user dengan assignment role
- **Teachers** — CRUD guru (User + Teacher record, NIP, education background, dll)
- **Students** — CRUD siswa (NIS, religion, blood type, data orang tua)
- **Classrooms** — CRUD kelas dengan homeroom teacher
- **Subjects** — CRUD mata pelajaran
- **Enrollments** — Pendaftaran siswa ke kelas
- **Teaching Assignments** — Penugasan guru ke mata pelajaran dan kelas

## Requirements

- Docker & Docker Compose (Laravel Sail)
- PHP 8.4
- MariaDB 10.6

## Installation

```bash
# Clone & masuk direktori
cd skola_web

# Install dependencies
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs

# Start containers
./vendor/bin/sail up -d

# Copy environment
cp .env.example .env

# Generate key & migrate
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate

# Seed database
./vendor/bin/sail artisan db:seed
```

## Akun Default

| Role | Email | Password |
|------|-------|----------|
| Super Admin | superadmin@skola.test | password |
| Admin | admin@skola.test | password |
| Teacher | budi@skola.test | password |
| Teacher | siti@skola.test | password |
| Teacher | ahmad@skola.test | password |
| Teacher | dewi@skola.test | password |
| Teacher | rudi@skola.test | password |

## Struktur Database

```mermaid
erDiagram
    users ||--o| teachers : ""
    teachers ||--o{ classrooms : ""
    teachers ||--o{ subject_teacher : ""
    classrooms ||--o{ enrollments : ""
    classrooms ||--o{ subject_teacher : ""
    students ||--o{ enrollments : ""
    subjects ||--o{ subject_teacher : ""
```

## Teknologi

- **Laravel 12** — Framework
- **Livewire 3 + Volt** — Komponen interaktif
- **Tailwind CSS v4** — Styling
- **Spatie Laravel-Permission v6** — RBAC
- **Laravel Sail** — Docker development

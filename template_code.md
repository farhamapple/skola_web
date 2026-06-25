# Template CRUD — Laravel 12 + Livewire 3 + Volt + Spatie Permission

> Dokumen ini mendokumentasikan pola implementasi CRUD module **Users** yang sudah berfungsi penuh.  
> Gunakan sebagai acuan untuk membuat CRUD module lain (Roles, Subjects, Classrooms, Enrollments, dll).

---

## Daftar Isi

- [Struktur File](#struktur-file)
- [1. Routes](#1-routes)
- [2. Permissions (Spatie)](#2-permissions-spatie)
- [3. Model](#3-model)
- [4. Livewire Components](#4-livewire-components)
  - [Index (List + Search + Filter + Delete)](#index-list--search--filter--delete)
  - [Create (Form + Submit)](#create-form--submit)
  - [Edit (Load + Update)](#edit-load--update)
- [5. Blade Views](#5-blade-views)
  - [Index View](#index-view)
  - [Create View](#create-view)
  - [Edit View](#edit-view)
- [6. Reusable Components](#6-reusable-components)
- [7. Layout & Navigation](#7-layout--navigation)
- [8. Panduan Membuat CRUD Baru](#8-panduan-membuat-crud-baru)
- [Common Pitfalls](#common-pitfalls)

---

## Struktur File

```
app/
├── Livewire/
│   └── Users/
│       ├── UsersIndex.php        # List, search, filter, pagination, delete
│       ├── UsersCreate.php       # Form create + submit
│       └── UsersEdit.php         # Form edit + update
├── Models/
│   └── User.php                  # Eloquent model
└── Providers/
    └── AppServiceProvider.php    # (opsional) gates

database/
└── seeders/
    ├── RolePermissionSeeder.php  # Definisikan semua permissions & roles
    └── UserSeeder.php            # Data awal

resources/views/
├── layouts/
│   └── app.blade.php             # Layout utama (sidebar + header + main)
├── livewire/
│   ├── layout/
│   │   └── navigation.blade.php  # Sidebar navigation
│   └── users/
│       ├── users-index.blade.php
│       ├── users-create.blade.php
│       └── users-edit.blade.php
└── components/                    # Komponen Blade reusable
    ├── card.blade.php
    ├── input-label.blade.php
    ├── text-input.blade.php
    ├── input-error.blade.php
    ├── primary-button.blade.php
    ├── secondary-button.blade.php
    ├── danger-button.blade.php
    ├── modal.blade.php
    └── alert.blade.php

routes/
└── web.php                       # Route definitions
```

---

## 1. Routes

```php
// routes/web.php
Route::prefix('users')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', App\Livewire\Users\UsersIndex::class)
            ->name('users.index')
            ->middleware('can:user-list');

        Route::get('/create', App\Livewire\Users\UsersCreate::class)
            ->name('users.create')
            ->middleware('can:user-create');

        Route::get('/{user}/edit', App\Livewire\Users\UsersEdit::class)
            ->name('users.edit')
            ->middleware('can:user-edit');
    });
```

### Penjelasan

| Bagian | Keterangan |
|--------|------------|
| `Route::prefix('users')` | Grup semua route di bawah `/users` |
| `->middleware(['auth'])` | Wajib login untuk semua halaman |
| `->name('users.index')` | Beri nama route buat referensi di `route()` helper |
| `->middleware('can:user-list')` | Cek permission Spatie sebelum akses |
| `App\Livewire\Users\UsersIndex::class` | Livewire component sebagai single-action controller |

> **PENTING**: Route untuk Create & Edit adalah route **GET**. Form submission ditangani oleh Livewire sendiri via AJAX (`wire:submit`), bukan via POST route.

### Pattern Route CRUM (Create-Read-Update-Delete)

```
GET  /{resource}            → Index   (list + search)
GET  /{resource}/create      → Create  (form)
GET  /{resource}/{id}/edit   → Edit    (form + data lama)
```

Delete ditangani dari method di component Index (via AJAX), tidak perlu route GET sendiri.

---

## 2. Permissions (Spatie)

### Definisi Permission

```php
// database/seeders/RolePermissionSeeder.php

// Definisikan semua permission
$permissions = [
    // User Management
    'user-list', 'user-create', 'user-edit', 'user-delete',

    // Student Management
    'student-list', 'student-create', 'student-edit', 'student-delete',
    // ...
];

// Create semua permission
foreach ($permissions as $permission) {
    Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
}
```

### Konvensi Naming

```
{resource}-list     → melihat daftar
{resource}-create   → membuat baru
{resource}-edit     → mengedit
{resource}-delete   → menghapus
```

### Assign ke Role

```php
$superAdmin->syncPermissions($permissions);  // Semua permission

$admin->syncPermissions([
    'user-list', 'user-create', 'user-edit', 'user-delete',
    'student-list', 'student-create', 'student-edit', 'student-delete',
    // ...
]);
```

### Proteksi di 3 Level

| Level | Cara | Contoh |
|-------|------|--------|
| Route | `->middleware('can:user-list')` | Cegah akses URL langsung |
| Component | `$this->authorize('user-create')` | Proteksi method di Livewire |
| View | `@can("user-edit")` | Sembunyikan tombol edit |

---

## 3. Model

```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;  // Wajib untuk Spatie Permission

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
```

### Hal Penting

- **Wajib** `use HasRoles` trait untuk pakai `$user->hasRole()`, `$user->syncRoles()`, dll.
- **`$fillable`** atau **`#[Fillable]`** attribute (PHP 8) — hanya kolom ini yang bisa diisi massal.
- **`$hidden`** — kolom yang tidak muncul di JSON response.
- **`casts()`** — type casting otomatis.

---

## 4. Livewire Components

### Index (List + Search + Filter + Delete)

```php
<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UsersIndex extends Component
{
    use WithPagination;

    // ─── State ──────────────────────────────────────────
    public $search = '';
    public $perPage = 10;
    public $selectedRole = '';

    protected $queryString = ['search', 'selectedRole'];
    // queryString → otomatis sync dengan URL ?search=...&selectedRole=...
    // User bisa bookmark/share URL hasil pencarian

    // ─── Actions ────────────────────────────────────────
    public function deleteUser($id)
    {
        $this->authorize('user-delete');
        // Proteksi: cek permission dulu

        $user = User::findOrFail($id);

        // Validasi bisnis: cegah delete diri sendiri
        if ($user->id === auth()->id()) {
            session()->flash('error', 'Tidak dapat menghapus user yang sedang login.');
            return;
        }

        // Validasi bisnis: cegah delete super-admin
        if ($user->hasRole('super-admin')) {
            session()->flash('error', 'Tidak dapat menghapus Super Admin.');
            return;
        }

        $user->delete();
        session()->flash('message', 'User berhasil dihapus.');
        // Flash message muncul di view via session("message")
    }

    // ─── Lifecycle Hooks ────────────────────────────────
    public function updatingSearch()
    {
        $this->resetPage();
        // Setiap kali search berubah, reset ke halaman 1
    }

    public function updatingSelectedRole()
    {
        $this->resetPage();
    }

    // ─── Render ─────────────────────────────────────────
    public function render()
    {
        // Query dengan filter
        $query = User::query()
            ->with('roles')      // Eager load relasi
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            });

        // Filter by role (Spatie scope)
        if ($this->selectedRole) {
            $query->role($this->selectedRole);
            // Spatie menyediakan scope ->role('name')
        }

        $users = $query->orderBy('name')->paginate($this->perPage);

        // Data untuk filter dropdown
        $roles = \Spatie\Permission\Models\Role::orderBy('name')->get();

        return view('livewire.users.users-index', compact('users', 'roles'))
            ->layout('layouts.app');
            // Wajib: layout untuk Livewire component penuh
    }
}
```

### Hal Penting di Index

| Konsep | Keterangan |
|--------|------------|
| `WithPagination` | Trait untuk pagination Laravel |
| `$queryString` | Otomatis sync state dengan URL query params |
| `updating{NamaProperty}()` | Lifecycle hook, terpanggil sebelum property diupdate |
| `$this->resetPage()` | Reset pagination ke halaman 1 saat filter berubah |
| `$query->role()` | Scope dari Spatie untuk filter by role name |
| `->with('roles')` | Eager loading hindari N+1 query |
| `session()->flash()` | Flash message untuk feedback |
| `$this->authorize()` | Gate check di server-side |

---

### Create (Form + Submit)

```php
<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsersCreate extends Component
{
    // ─── Form Properties ────────────────────────────────
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $selectedRoles = [];

    // ─── Validation Rules ───────────────────────────────
    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        // unique:users,email → cek tabel users kolom email
        'password' => 'required|min:8|confirmed',
        // confirmed → otomatis cocokkan dengan password_confirmation
        'selectedRoles' => 'required|array|min:1',
    ];

    // ─── Save Action ────────────────────────────────────
    public function save()
    {
        $this->authorize('user-create');
        // Proteksi: cek permission

        $this->validate();
        // Validasi otomatis berdasarkan $rules

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        // Assign roles setelah user dibuat
        $user->syncRoles($this->selectedRoles);

        session()->flash('message', 'User berhasil dibuat.');

        return redirect()->route('users.index');
        // Redirect pakai `return` biar Livewire paham
    }

    // ─── Render ─────────────────────────────────────────
    public function render()
    {
        $roles = Role::orderBy('name')->get();

        return view('livewire.users.users-create', compact('roles'))
            ->layout('layouts.app');
    }
}
```

### Hal Penting di Create

| Konsep | Keterangan |
|--------|------------|
| `$rules` array | Definisi validasi di property, bukan di method |
| `$this->validate()` | Validasi otomatis, error tersimpan di `$errors` |
| `unique:users,email` | Validasi unique, dicek ke database |
| `confirmed` | Cocokkan `password` dengan `password_confirmation` |
| `Hash::make()` | Hash password sebelum simpan |
| `syncRoles()` | Spatie: sync roles (hapus lama, tambah baru) |
| `return redirect()` | Redirect setelah sukses |

---

### Edit (Load + Update)

```php
<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsersEdit extends Component
{
    // ─── Bind Model + Form Properties ───────────────────
    public User $user;
    // $user diisi Laravel otomatis dari route binding {user}

    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $selectedRoles = [];

    // ─── Mount (inisialisasi) ───────────────────────────
    public function mount(User $user)
    {
        $this->authorize('user-edit');

        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->selectedRoles = $user->roles->pluck('name')->toArray();
        // Load roles yang sudah dimiliki user
    }

    // ─── Validation Rules (dynamic) ─────────────────────
    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
            // unique:users,email,{id} → ignore current user saat cek unique
            'password' => 'nullable|min:8|confirmed',
            // nullable → password tidak wajib diisi saat edit
            'selectedRoles' => 'required|array|min:1',
        ];
    }

    // ─── Update Action ──────────────────────────────────
    public function update()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        // Hanya hash password jika diisi
        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        $this->user->update($data);
        $this->user->syncRoles($this->selectedRoles);

        session()->flash('message', 'User berhasil diupdate.');

        return redirect()->route('users.index');
    }

    // ─── Render ─────────────────────────────────────────
    public function render()
    {
        $roles = Role::orderBy('name')->get();

        return view('livewire.users.users-edit', compact('roles'))
            ->layout('layouts.app');
    }
}
```

### Hal Penting di Edit

| Konsep | Keterangan |
|--------|------------|
| `public User $user` | Livewire otomatis inject model dari route binding `{user}` |
| `mount(User $user)` | Inisialisasi form dengan data lama |
| `rules()` method (bukan property) | Bisa dynamic — cocok untuk unique exclude current ID |
| `unique:users,email,{id}` | Abaikan current user saat validasi unique email |
| `password => 'nullable'` | Password tidak wajib diisi ulang saat edit |
| `$user->update($data)` | Update hanya kolom yang dikirim |

---

## 5. Blade Views

### Index View

```blade
{{-- resources/views/livewire/users/users-index.blade.php --}}
<div class="space-y-6">
    {{-- ═══ HEADER (slot untuk layout) ═══ --}}
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">
            {{ __("Users") }}
        </h2>
    </x-slot>

    {{-- ═══ FLASH MESSAGES ═══ --}}
    @if (session("message"))
        <x-alert type="success">{{ session("message") }}</x-alert>
    @endif
    @if (session("error"))
        <x-alert type="danger">{{ session("error") }}</x-alert>
    @endif

    {{-- ═══ TOOLBAR (search + filter + tombol create) ═══ --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        {{-- Kiri: search + filter --}}
        <div class="flex flex-1 gap-2 min-w-0">
            {{-- Search dengan icon --}}
            <div class="relative flex-1 min-w-[200px]">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground" ...>
                <x-text-input
                    wire:model.live.debounce.300ms="search"
                    placeholder="{{ __("Search users...") }}"
                    class="w-full pl-10"
                />
            </div>
            {{-- Filter dropdown --}}
            <select wire:model.live="selectedRole" class="...shadcn classes...">
                <option value="">{{ __("All Roles") }}</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                @endforeach
            </select>
        </div>

        {{-- Kanan: tombol create --}}
        @can("user-create")
            <a href="{{ route("users.create") }}" wire:navigate>
                <x-primary-button type="button">
                    <svg>...icon...</svg>
                    {{ __("Create User") }}
                </x-primary-button>
            </a>
        @endcan
    </div>

    {{-- ═══ TABLE ═══ --}}
    <x-card>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left">
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __("Name") }}</th>
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __("Email") }}</th>
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __("Roles") }}</th>
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __("Actions") }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b last:border-0 hover:bg-muted/50 transition-colors">
                            <td class="px-4 py-3">
                                <span class="font-medium">{{ $user->name }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-muted-foreground">{{ $user->email }}</span>
                            </td>
                            <td class="px-4 py-3">
                                {{-- Badge roles --}}
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($user->roles as $role)
                                        <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-xs font-medium text-muted-foreground capitalize">
                                            {{ $role->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    {{-- Tombol Edit --}}
                                    @can("user-edit")
                                        <a href="{{ route("users.edit", $user->id) }}" wire:navigate>
                                            <x-secondary-button type="button">
                                                <svg>...icon edit...</svg>
                                            </x-secondary-button>
                                        </a>
                                    @endcan

                                    {{-- Tombol Delete + Konfirmasi Modal --}}
                                    @can("user-delete")
                                        @if (!$user->hasRole("super-admin") && $user->id !== auth()->id())
                                            {{-- Tombol trigger modal --}}
                                            <x-danger-button
                                                type="button"
                                                wire:click="$dispatch('open-modal', { name: 'delete-user-{{ $user->id }}' })"
                                                wire:loading.attr="disabled"
                                            >
                                                <svg>...icon delete...</svg>
                                            </x-danger-button>

                                            {{-- Modal konfirmasi --}}
                                            <x-modal name="delete-user-{{ $user->id }}" focusable>
                                                <div class="p-6">
                                                    {{-- Icon peringatan + pesan --}}
                                                    <div class="flex items-center gap-4">
                                                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-destructive/10">
                                                            <svg>...icon warning...</svg>
                                                        </span>
                                                        <div>
                                                            <h3 class="text-lg font-semibold">{{ __("Delete User") }}</h3>
                                                            <p class="text-sm text-muted-foreground">
                                                                {{ __("Are you sure you want to delete user :name?", ["name" => $user->name]) }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                    {{-- Tombol aksi --}}
                                                    <div class="mt-6 flex justify-end gap-3">
                                                        <x-secondary-button type="button"
                                                            x-on:click="$dispatch('close-modal', { name: 'delete-user-{{ $user->id }}' })">
                                                            {{ __("Cancel") }}
                                                        </x-secondary-button>
                                                        <x-danger-button
                                                            wire:click="deleteUser({{ $user->id }})"
                                                            wire:loading.attr="disabled">
                                                            <span wire:loading.remove wire:target="deleteUser({{ $user->id }})">{{ __("Delete") }}</span>
                                                            <span wire:loading wire:target="deleteUser({{ $user->id }})">{{ __("Deleting...") }}</span>
                                                        </x-danger-button>
                                                    </div>
                                                </div>
                                            </x-modal>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-muted-foreground">
                                {{ __("No users found.") }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($users->hasPages())
            <div class="border-t px-4 py-3">
                {{ $users->links() }}
            </div>
        @endif
    </x-card>
</div>
```

### Pola Penting di Index View

| Pola | Cara |
|------|------|
| **Flash message** | `@if(session("message"))` → `session()->flash()` di component |
| **Search live** | `wire:model.live.debounce.300ms` — 300ms delay agar tidak terlalu sering query |
| **Filter live** | `wire:model.live` — langsung tanpa debounce untuk select |
| **Pagination reset** | Hook `updatingSearch()` → `$this->resetPage()` |
| **Conditional actions** | `@can("user-edit")` — sembunyikan tombol jika user tidak punya permission |
| **Delete modal** | `$dispatch('open-modal', { name: '...' })` — trigger modal via event |
| **Modal unique name** | `delete-user-{{ $user->id }}` — nama modal unik per baris biar tidak bentrok |
| **Loading state** | `wire:loading.attr="disabled"` + `wire:loading.remove` / `wire:loading` |
| **Empty state** | `@empty` — tampilkan pesan jika tidak ada data |
| **`wire:navigate`** | Navigasi Livewire tanpa reload penuh |

---

### Create View

```blade
{{-- resources/views/livewire/users/users-create.blade.php --}}
<div class="space-y-6">
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">{{ __("Create User") }}</h2>
    </x-slot>

    <x-card>
        <div class="p-6">  {{-- ← PENTING: padding biar tidak nempel ke border card --}}
            <form wire:submit="save" class="space-y-6">
                {{-- ═══ SECTION 1 ═══ --}}
                <div class="border-b pb-4">
                    <h3 class="text-base font-semibold">{{ __("Account Information") }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __("Login credentials for the user.") }}</p>
                </div>

                {{-- Grid 2 kolom untuk form fields --}}
                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input wire:model="name" id="name" class="mt-1 block w-full" type="text" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input wire:model="email" id="email" class="mt-1 block w-full" type="email" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input wire:model="password" id="password" class="mt-1 block w-full" type="password" required />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                        <x-text-input wire:model="password_confirmation" id="password_confirmation" class="mt-1 block w-full" type="password" required />
                    </div>
                </div>

                {{-- ═══ SECTION 2 ═══ --}}
                <div class="border-b pb-4">
                    <h3 class="text-base font-semibold">{{ __("Roles") }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __("Assign one or more roles to the user.") }}</p>
                </div>

                {{-- Checkbox grid --}}
                <div>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($roles as $role)
                            <label class="flex items-center gap-3 rounded-lg border border-input bg-background px-4 py-3
                                   hover:bg-accent has-[:checked]:border-primary has-[:checked]:bg-primary/5
                                   cursor-pointer transition-colors">
                                <input type="checkbox" wire:model="selectedRoles" value="{{ $role->name }}"
                                       class="rounded border-input bg-background text-primary shadow-sm focus:ring-ring">
                                <span class="text-sm font-medium capitalize">{{ $role->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('selectedRoles')" class="mt-2" />
                </div>

                {{-- ═══ BUTTONS ═══ --}}
                <div class="flex items-center gap-4 pt-2">
                    {{-- Submit button: ganti label & wire:target saat loading --}}
                    <x-primary-button type="submit" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="save">{{ __("Create User") }}</span>
                        <span wire:loading wire:target="save">{{ __("Creating...") }}</span>
                    </x-primary-button>
                    {{-- Cancel --}}
                    <a href="{{ route('users.index') }}" wire:navigate>
                        <x-secondary-button type="button">{{ __("Cancel") }}</x-secondary-button>
                    </a>
                </div>
            </form>
        </div>
    </x-card>
</div>
```

### Pola Penting di Create View

| Pola | Keterangan |
|------|------------|
| `form wire:submit="save"` | Submit form via method `save()` di component |
| `wire:model="name"` | Two-way binding ke property component |
| `$errors->get('name')` | Error validasi Laravel per field |
| `x-input-error` | Tampilkan error message |
| `grid md:grid-cols-2` | 2 kolom di layar sedang+, 1 kolom di mobile |
| `border-b pb-4` | Section divider dengan garis |
| `wire:loading.attr="disabled"` | Disable tombol saat proses |
| `wire:loading.remove` / `wire:loading` | Ganti teks tombol saat loading |

---

### Edit View

```blade
{{-- resources/views/livewire/users/users-edit.blade.php --}}
<div class="space-y-6">
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">{{ __("Edit User") }}</h2>
    </x-slot>

    <x-card>
        <div class="p-6">
            <form wire:submit="update" class="space-y-6">
                {{-- ═══ SECTION 1 ═══ --}}
                <div class="border-b pb-4">
                    <h3 class="text-base font-semibold">{{ __("Account Information") }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __("Update user account details.") }}</p>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input wire:model="name" id="name" class="mt-1 block w-full" type="text" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input wire:model="email" id="email" class="mt-1 block w-full" type="email" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input wire:model="password" id="password" class="mt-1 block w-full" type="password"
                            placeholder="{{ __('Leave blank to keep current password') }}" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                        <x-text-input wire:model="password_confirmation" id="password_confirmation" class="mt-1 block w-full" type="password" />
                    </div>
                </div>

                {{-- ═══ SECTION 2: ROLES ═══ --}}
                <div class="border-b pb-4">
                    <h3 class="text-base font-semibold">{{ __("Roles") }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __("Assign one or more roles to the user.") }}</p>
                </div>

                <div>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($roles as $role)
                            <label class="flex items-center gap-3 rounded-lg border border-input bg-background px-4 py-3
                                   hover:bg-accent has-[:checked]:border-primary has-[:checked]:bg-primary/5
                                   cursor-pointer transition-colors">
                                <input type="checkbox" wire:model="selectedRoles" value="{{ $role->name }}"
                                       class="rounded border-input bg-background text-primary shadow-sm focus:ring-ring">
                                <span class="text-sm font-medium capitalize">{{ $role->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('selectedRoles')" class="mt-2" />
                </div>

                {{-- ═══ BUTTONS ═══ --}}
                <div class="flex items-center gap-4 pt-2">
                    <x-primary-button type="submit" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="update">{{ __("Update User") }}</span>
                        <span wire:loading wire:target="update">{{ __("Updating...") }}</span>
                    </x-primary-button>
                    <a href="{{ route('users.index') }}" wire:navigate>
                        <x-secondary-button type="button">{{ __("Cancel") }}</x-secondary-button>
                    </a>
                </div>
            </form>
        </div>
    </x-card>
</div>
```

### Perbedaan Create vs Edit

| Aspek | Create | Edit |
|-------|--------|------|
| `wire:submit` | `save` | `update` |
| `wire:loading.target` | `save` | `update` |
| Password field | `required` + no placeholder | `placeholder="Leave blank..."` + not required |
| `$rules` | Property `protected $rules = [...]` | Method `protected function rules()` (dynamic) |
| `unique` validation | `unique:users,email` | `unique:users,email,{id}` (exclude self) |
| Initial data | Semua form kosong | `mount()` → isi dengan data lama |

---

## 6. Reusable Components

Semua komponen ada di `resources/views/components/`.

### Card

```blade
{{-- card.blade.php --}}
<div {{ $attributes->merge(['class' => 'rounded-lg border bg-card text-card-foreground shadow-sm']) }}>
    {{ $slot }}
</div>
```

> **Catatan**: Card tidak punya padding! Selalu bungkus konten dengan `<div class="p-6">`.

### ⚠️ Text Input di Livewire Views

**Masalah**: `x-text-input` tidak tercompile saat digunakan di **antara** Blade directive blocks (`@if`/`@foreach`/`@can`) dalam Livewire component view.

**Penyebab**: Livewire v3 Blade extension gagal memproses `x-*` component tags di area "plain HTML" antara directive blocks yang di-intercept Livewire.

**Aman (pakai `x-text-input`)** — di dalam form, di dalam `@can`/`@foreach`/`@if`:
```blade
<form wire:submit="save" class="space-y-6">
    @can("user-create")
        <x-text-input wire:model="name" class="mt-1 block w-full" />
    @endcan
</form>
```

**Wajib pakai `<input>` langsung** — di toolbar/search bar (di antara directive blocks):
```blade
{{-- ⚠️ ANTARA @endif dan @foreach --}}
@if(session("error"))
    ...
@endif

<input
    wire:model.live.debounce.300ms="search"
    placeholder="{{ __("Search users...") }}"
    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 w-full pl-10"
/>

@foreach($users as $user)
    ...
@endforeach
```

**Cek apakah `x-*` tercompile**: Render view, cari raw tag di HTML:
```bash
# Dari tinker
$html = $component->render()->render();
$hasRaw = strpos($html, '<x-text-input') !== false;
// true → tidak tercompile, ganti dengan <input> langsung
```

### Input Label

```blade
{{-- input-label.blade.php --}}
@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-foreground']) }}>
    {{ $value ?? $slot }}
</label>
```

### Text Input

```blade
{{-- text-input.blade.php --}}
@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50']) }}>
```

### Input Error

```blade
{{-- input-error.blade.php --}}
@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-sm text-destructive space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
```

### Buttons

```blade
{{-- primary-button.blade.php (default type="submit") --}}
<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center whitespace-nowrap rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground ring-offset-background transition-colors hover:bg-primary/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50']) }}>
    {{ $slot }}
</button>

{{-- secondary-button.blade.php (default type="button") --}}
<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center whitespace-nowrap rounded-md border border-input bg-background px-4 py-2 text-sm font-medium text-foreground ring-offset-background transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50']) }}>
    {{ $slot }}
</button>

{{-- danger-button.blade.php (default type="submit") --}}
<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center whitespace-nowrap rounded-md bg-destructive px-4 py-2 text-sm font-medium text-destructive-foreground ring-offset-background transition-colors hover:bg-destructive/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50']) }}>
    {{ $slot }}
</button>
```

### Alert

```blade
{{-- alert.blade.php --}}
@props(['type' => 'info'])

@php
$classes = match ($type) {
    'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700 [&>svg]:text-emerald-500',
    'warning' => 'border-amber-200 bg-amber-50 text-amber-700 [&>svg]:text-amber-500',
    'danger' => 'border-red-200 bg-red-50 text-red-700 [&>svg]:text-red-500',
    default => 'border-blue-200 bg-blue-50 text-blue-700 [&>svg]:text-blue-500',
};
@endphp

<div {{ $attributes->merge(['class' => 'relative rounded-lg border p-4 text-sm ' . $classes]) }} role="alert">
    {{ $slot }}
</div>
```

### Modal

```blade
{{-- modal.blade.php --}}
@props(['name', 'show' => false, 'maxWidth' => '2xl'])

@php
$maxWidth = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
][$maxWidth];
@endphp

<div x-data="{
    show: @js($show),
    focusables() { /* ... trap focus ... */ },
    // ... Alpine.js logic for modal ...
}"
    x-init="$watch('show', value => {
        if (value) { document.body.classList.add('overflow-y-hidden'); }
        else { document.body.classList.remove('overflow-y-hidden'); }
    })"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50"
    style="display: {{ $show ? 'block' : 'none' }};"
>
    {{-- Backdrop --}}
    <div x-show="show" class="fixed inset-0 bg-black/50" x-on:click="show = false"
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
    </div>

    {{-- Panel --}}
    <div x-show="show" class="mb-6 rounded-lg border bg-card shadow-xl transform transition-all sm:w-full {{ $maxWidth }} sm:mx-auto"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
        {{ $slot }}
    </div>
</div>
```

---

## 7. Layout & Navigation

### App Layout (`resources/views/layouts/app.blade.php`)

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-background">
            <livewire:layout.navigation />  {{-- Sidebar --}}

            <div class="lg:pl-64">  {{-- Offset untuk sidebar --}}
                @if (isset($header))
                    <header class="sticky top-0 z-40 flex h-16 items-center gap-4 border-b bg-background/95 px-6 backdrop-blur">
                        <div class="flex flex-1 items-center gap-4">
                            {{-- Tombol hamburger (mobile) --}}
                            <button x-data @click="$dispatch('toggle-sidebar')" class="... lg:hidden">
                                <svg>...</svg>
                            </button>
                            {{ $header }}  {{-- Konten dari <x-slot name="header"> --}}
                        </div>
                    </header>
                @endif

                <main class="p-6">
                    {{ $slot }}  {{-- Konten utama dari component --}}
                </main>
            </div>
        </div>
    </body>
</html>
```

### Navigation (Sidebar)

Navigation component menggunakan **Volt** (single-file component) di `resources/views/livewire/layout/navigation.blade.php`.

**Poin penting untuk navigasi:**

```blade
{{-- Link ke halaman Users --}}
@can('user-list')
    <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" wire:navigate>
        <svg>...icon...</svg>
        {{ __('Users') }}
    </x-nav-link>
@endcan
```

| Atribut | Keterangan |
|---------|------------|
| `:active="request()->routeIs('users.*')"` | Highlight link jika sedang di route users |
| `@can('user-list')` | Sembunyikan link jika user tidak punya permission |
| `wire:navigate` | Navigasi Livewire tanpa reload penuh |

---

## 8. Panduan Membuat CRUD Baru

### Step 1: Buat Permission

Tambah permission di `RolePermissionSeeder.php`:

```php
'category-list', 'category-create', 'category-edit', 'category-delete',
```

### Step 2: Buat Route

```php
Route::prefix('categories')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', App\Livewire\Categories\CategoriesIndex::class)
            ->name('categories.index')
            ->middleware('can:category-list');
        Route::get('/create', App\Livewire\Categories\CategoriesCreate::class)
            ->name('categories.create')
            ->middleware('can:category-create');
        Route::get('/{category}/edit', App\Livewire\Categories\CategoriesEdit::class)
            ->name('categories.edit')
            ->middleware('can:category-edit');
    });
```

### Step 3: Buat 3 Livewire Components

Copy pattern dari User CRUD, sesuaikan:

**CategoriesIndex.php**
- `WithPagination`
- `$search` untuk pencarian
- Method `deleteCategory($id)` + proteksi
- Query dengan filter + pagination

**CategoriesCreate.php**
- Form properties + `$rules`
- Method `save()` → validasi → create → redirect

**CategoriesEdit.php**
- `public Category $category` (route binding)
- `mount()` → load data lama
- `rules()` method (dynamic untuk unique)
- Method `update()` → validasi → update → redirect

### Step 4: Buat 3 Blade Views

Copy dari template Users, sesuaikan:
- Judul (Categories → Category List / Create Category / Edit Category)
- Nama field (sesuai kolom tabel)
- Route name (`categories.index` / `categories.create` / `categories.edit`)

### Step 5: Tambah Link Navigasi

```blade
@can('category-list')
    <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')" wire:navigate>
        <svg>...icon...</svg>
        {{ __('Categories') }}
    </x-nav-link>
@endcan
```

### Step 6: Seed Data (Opsional)

```php
// Di DatabaseSeeder.php
$this->call([RolePermissionSeeder::class, CategorySeeder::class]);
```

### Step 7: Test

```bash
php artisan migrate:fresh --seed
# Akses /categories di browser
```

---

## Common Pitfalls

### 1. "Livewire encountered a missing root tag"

**Penyebab**: File Blade kosong atau hanya berisi komentar/whitespace.  
**Solusi**: Pastikan view punya satu root element `<div>`.

### 2. "syntax error, unexpected token endif"

**Penyebab**: Nested double quotes di atribut Blade.
```blade
{{-- ❌ SALAH --}}
wire:click="$dispatch("open-modal", { name: "..." })"

{{-- ✅ BENAR --}}
wire:click="$dispatch('open-modal', { name: '...' })"
```

### 3. "Call to a member function get() on null" untuk `$errors`

**Penyebab**: Rendering via tinker tanpa middleware.  
**Solusi**: Di browser normal `$errors` selalu tersedia dari middleware `ShareErrorsFromSession`. Untuk tinker:
```php
$errors = new Illuminate\Support\ViewErrorBag;
view()->share('errors', $errors);
```

### 4. Card content menempel ke tepi

**Penyebab**: `<x-card>` tidak punya padding.  
**Solusi**: Selalu bungkus konten dengan `<div class="p-6">`.

### 5. Unique validation error saat edit

**Penyebab**: `unique:users,email` validasi gagal karena email milik user sendiri.  
**Solusi**: Pakai method `rules()` (bukan property) dan tambah exclude:
```php
protected function rules() {
    return [
        'email' => 'required|email|unique:users,email,' . $this->user->id,
    ];
}
```

### 6. File blade tiba-tiba 0 bytes

**Penyebab**: Menulis file via `docker exec ... cat > file` dengan heredoc yang gagal.  
**Solusi**: Gunakan `docker exec -i ... tee file > /dev/null << 'EOF'` atau base64 encoding.

### 7. Loading state tombol tidak bekerja

**Penyebab**: `wire:target` tidak cocok dengan nama method.  
**Solusi**: Pastikan `wire:target="save"` sesuai dengan nama method `wire:submit="save"`.

### 8. Permission error "This action is unauthorized"

**Penyebab**: User tidak punya permission yang dibutuhkan.  
**Cek**: `php artisan permission:show` — pastikan role user sudah sync permission.

---

> Dokumen ini dibuat berdasarkan implementasi CRUD Users yang sudah berfungsi penuh.  
> Update dokumentasi jika menemukan pattern baru atau perubahan arsitektur.

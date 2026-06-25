<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div
    x-data="{ open: false }"
    @toggle-sidebar.window="open = !open"
    @keydown.escape.window="open = false"
>
    <div
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r bg-card transition-transform duration-300 lg:translate-x-0"
        :class="open ? 'translate-x-0' : '-translate-x-full'"
    >
        <div class="flex h-16 items-center gap-2 border-b px-6">
            <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2 font-semibold">
                <x-application-logo class="h-7 w-7" />
                <span>{{ config('app.name', 'Laravel') }}</span>
            </a>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-4">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                {{ __('Dashboard') }}
            </x-nav-link>

            <!-- Kelola Section -->
            <div class="space-y-1">
                <div class="px-3 py-2 text-xs font-semibold text-muted-foreground">
                    {{ __('KELOLA') }}
                </div>

                @can('user-list')
                    <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        {{ __('Users') }}
                    </x-nav-link>
                @endcan

                @can('student-list')
                    <x-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')" wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        {{ __('Students') }}
                    </x-nav-link>
                @endcan

                @can('teacher-list')
                    <x-nav-link :href="route('teachers.index')" :active="request()->routeIs('teachers.*')" wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        {{ __('Teachers') }}
                    </x-nav-link>
                @endcan

                @can('classroom-list')
                    <x-nav-link :href="route('classrooms.index')" :active="request()->routeIs('classrooms.*')" wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 7h.01"/><path d="M17 7h.01"/><path d="M7 17h.01"/><path d="M17 17h.01"/></svg>
                        {{ __('Classrooms') }}
                    </x-nav-link>
                @endcan

                @can('enrollment-list')
                    <x-nav-link :href="route('enrollments.index')" :active="request()->routeIs('enrollments.*')" wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M9 15l2 2 4-4"/></svg>
                        {{ __('Enrollments') }}
                    </x-nav-link>
                @endcan

                @can('subject-list')
                    <x-nav-link :href="route('subjects.index')" :active="request()->routeIs('subjects.*')" wire:navigate>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                        {{ __('Subjects') }}
                    </x-nav-link>
                @endcan
            </div>

            <!-- System Section -->
            @if(auth()->user()->can('role-list') || auth()->user()->can('permission-list'))
                <div class="space-y-1">
                    <div class="px-3 py-2 text-xs font-semibold text-muted-foreground">
                        {{ __('SYSTEM') }}
                    </div>

                    @can('role-list')
                        <x-nav-link :href="route('roles.index')" :active="request()->routeIs('roles.*')" wire:navigate>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            {{ __('Roles') }}
                        </x-nav-link>
                    @endcan

                    @can('permission-list')
                        <x-nav-link :href="route('permissions.index')" :active="request()->routeIs('permissions.*')" wire:navigate>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            {{ __('Permissions') }}
                        </x-nav-link>
                    @endcan
                </div>
            @endif
        </nav>

        <div class="border-t p-4">
            <div x-data="{ dropdownOpen: false }" class="relative">
                <button @click="dropdownOpen = !dropdownOpen" class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-sm text-foreground hover:bg-accent">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-xs font-medium text-primary-foreground">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </span>
                    <span class="flex-1 truncate text-left">
                        <span class="block text-sm font-medium">{{ auth()->user()->name }}</span>
                        <span class="block text-xs text-muted-foreground">{{ auth()->user()->email }}</span>
                    </span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" :class="dropdownOpen ? 'rotate-180' : ''" class="shrink-0 text-muted-foreground transition-transform"><path d="m6 9 6 6 6-6"/></svg>
                </button>

                <div x-show="dropdownOpen" @click.outside="dropdownOpen = false" class="absolute bottom-full left-0 right-0 mb-2 rounded-md border bg-popover p-1 shadow-md" style="display: none;">
                    <x-dropdown-link :href="route('profile')" wire:navigate>
                        {{ __('Profile') }}
                    </x-dropdown-link>
                    <button wire:click="logout" class="flex w-full items-center rounded-sm px-2 py-1.5 text-sm text-foreground hover:bg-accent">
                        {{ __('Log Out') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div
        x-show="open"
        @click="open = false"
        class="fixed inset-0 z-40 bg-black/50 lg:hidden"
        style="display: none;"
        x-transition:enter="transition-opacity duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    ></div>
</div>

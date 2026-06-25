<div class="space-y-6">
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">
            {{ __('Roles') }}
        </h2>
    </x-slot>

    @if (session('message'))
        <x-alert type="success">
            {{ session('message') }}
        </x-alert>
    @endif

    @if (session('error'))
        <x-alert type="danger">
            {{ session('error') }}
        </x-alert>
    @endif

    <div class="flex items-center justify-between gap-4">
        <div class="relative flex-1">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <x-text-input
                wire:model.live.debounce.300ms="search"
                placeholder="{{ __('Search roles...') }}"
                class="w-full pl-10 sm:w-80"
            />
        </div>
        <a href="{{ route('roles.create') }}" wire:navigate>
            <x-primary-button type="button">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                {{ __('Create Role') }}
            </x-primary-button>
        </a>
    </div>

    <x-card>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left">
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __('Name') }}</th>
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __('Permissions') }}</th>
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr class="border-b last:border-0 hover:bg-muted/50 transition-colors">
                            <td class="px-4 py-3">
                                <span class="font-medium capitalize">{{ $role->name }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($role->permissions as $permission)
                                        <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-xs font-medium text-muted-foreground">
                                            {{ $permission->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('roles.edit', $role->id) }}" wire:navigate>
                                        <x-secondary-button type="button">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                        </x-secondary-button>
                                    </a>
                                    @if ($role->name !== 'super-admin')
                                        <x-danger-button
                                            type="button"
                                            wire:click="$dispatch('open-modal', { name: 'delete-role-{{ $role->id }}' })"
                                            wire:loading.attr="disabled"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        </x-danger-button>

                                        <x-modal name="delete-role-{{ $role->id }}" focusable>
                                            <div class="p-6">
                                                <div class="flex items-center gap-4">
                                                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-destructive/10">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-destructive"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
                                                    </span>
                                                    <div>
                                                        <h3 class="text-lg font-semibold">{{ __('Delete Role') }}</h3>
                                                        <p class="text-sm text-muted-foreground">
                                                            {{ __('Are you sure you want to delete the role ":name"? This action cannot be undone.', ['name' => $role->name]) }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <x-secondary-button type="button" x-on:click="$dispatch('close-modal', { name: 'delete-role-{{ $role->id }}' })">
                                                        {{ __('Cancel') }}
                                                    </x-secondary-button>
                                                    <x-danger-button
                                                        wire:click="deleteRole({{ $role->id }})"
                                                        wire:loading.attr="disabled"
                                                    >
                                                        <span wire:loading.remove wire:target="deleteRole({{ $role->id }})">{{ __('Delete') }}</span>
                                                        <span wire:loading wire:target="deleteRole({{ $role->id }})">{{ __('Deleting...') }}</span>
                                                    </x-danger-button>
                                                </div>
                                            </div>
                                        </x-modal>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-12 text-center text-sm text-muted-foreground">
                                <div class="flex flex-col items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-muted-foreground/50"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                    <p>{{ __('No roles found.') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($roles->hasPages())
            <div class="border-t px-4 py-3">
                {{ $roles->links() }}
            </div>
        @endif
    </x-card>
</div>

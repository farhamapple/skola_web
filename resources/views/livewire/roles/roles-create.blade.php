<div class="space-y-6">
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('roles.index') }}" wire:navigate class="inline-flex items-center text-sm text-muted-foreground hover:text-foreground transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-1"><path d="m15 18-6-6 6-6"/></svg>
                {{ __('Back to Roles') }}
            </a>
            <span class="text-muted-foreground">/</span>
            <h2 class="text-lg font-semibold text-foreground">
                {{ __('Create Role') }}
            </h2>
        </div>
    </x-slot>

    <form wire:submit="save" class="space-y-6">
        <x-card>
            <x-card.header>
                <x-card.title>{{ __('Role Details') }}</x-card.title>
                <x-card.description>{{ __('Enter the name for the new role.') }}</x-card.description>
            </x-card.header>
            <x-card.content class="space-y-4">
                <div>
                    <x-input-label for="name" :value="__('Role Name')" />
                    <x-text-input
                        id="name"
                        wire:model="name"
                        type="text"
                        class="mt-1 block w-full"
                        placeholder="{{ __('e.g. editor, moderator, etc.') }}"
                    />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
            </x-card.content>
        </x-card>

        <x-card>
            <x-card.header>
                <x-card.title>{{ __('Permissions') }}</x-card.title>
                <x-card.description>{{ __('Select the permissions to assign to this role.') }}</x-card.description>
            </x-card.header>
            <x-card.content class="space-y-6">
                @foreach ($permissions as $group => $groupPermissions)
                    <div>
                        <h4 class="mb-3 text-sm font-semibold capitalize text-foreground">
                            <span class="inline-flex items-center gap-2">
                                {{ $group }}
                                <span class="rounded-full bg-muted px-2 py-0.5 text-xs font-normal text-muted-foreground">
                                    {{ $groupPermissions->count() }}
                                </span>
                            </span>
                        </h4>
                        <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($groupPermissions as $permission)
                                <label class="relative flex cursor-pointer items-start gap-3 rounded-lg border border-input p-3 transition-colors has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                                    <div class="flex h-5 items-center">
                                        <input
                                            type="checkbox"
                                            wire:model="selectedPermissions"
                                            value="{{ $permission->name }}"
                                            class="h-4 w-4 rounded border-input text-primary focus:ring-primary"
                                        />
                                    </div>
                                    <div class="flex-1 text-sm">
                                        <span class="font-medium text-foreground">{{ $permission->name }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <x-input-error :messages="$errors->get('selectedPermissions')" class="mt-2" />
            </x-card.content>
        </x-card>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('roles.index') }}" wire:navigate>
                <x-secondary-button type="button">{{ __('Cancel') }}</x-secondary-button>
            </a>
            <x-primary-button wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="save">{{ __('Create Role') }}</span>
                <span wire:loading wire:target="save">{{ __('Creating...') }}</span>
            </x-primary-button>
        </div>
    </form>
</div>

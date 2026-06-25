<div class="space-y-6">
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('permissions.index') }}" wire:navigate class="text-muted-foreground hover:text-foreground transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </a>
            <h2 class="text-lg font-semibold text-foreground">
                {{ __('Create Permission') }}
            </h2>
        </div>
    </x-slot>

    <x-card>
        <form wire:submit="save" class="space-y-6 p-6">
            <div class="space-y-2">
                <x-input-label for="name" :value="__('Permission Name')" />
                <x-text-input
                    id="name"
                    wire:model="name"
                    type="text"
                    class="mt-1 block w-full"
                    placeholder="{{ __('e.g., publish-articles') }}"
                    autofocus
                />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="flex items-center gap-3 pt-4">
                <x-primary-button type="submit">
                    <span wire:loading.remove wire:target="save">{{ __('Save') }}</span>
                    <span wire:loading wire:target="save">{{ __('Saving...') }}</span>
                </x-primary-button>
                <a href="{{ route('permissions.index') }}" wire:navigate>
                    <x-secondary-button type="button">{{ __('Cancel') }}</x-secondary-button>
                </a>
            </div>
        </form>
    </x-card>
</div>

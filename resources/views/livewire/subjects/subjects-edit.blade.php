<div class="space-y-6">
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">
            {{ __("Edit Subject") }}
        </h2>
    </x-slot>

    <x-card>
        <div class="p-6">
            <form wire:submit="update" class="space-y-6">
                <div class="border-b pb-4">
                    <h3 class="text-base font-semibold">{{ __("Subject Information") }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __("Update subject details.") }}</p>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <x-input-label for="code" :value="__('Code')" />
                        <x-text-input wire:model="code" id="code" class="mt-1 block w-full" type="text" placeholder="{{ __('e.g. MATH-101') }}" required />
                        <x-input-error :messages="$errors->get('code')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input wire:model="name" id="name" class="mt-1 block w-full" type="text" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="credit_hours" :value="__('Credit Hours')" />
                        <x-text-input wire:model="credit_hours" id="credit_hours" class="mt-1 block w-full" type="number" min="1" max="40" />
                        <x-input-error :messages="$errors->get('credit_hours')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="description" :value="__('Description')" />
                    <textarea wire:model="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-input bg-background ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"></textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <x-primary-button type="submit" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="update">{{ __("Update Subject") }}</span>
                        <span wire:loading wire:target="update">{{ __("Updating...") }}</span>
                    </x-primary-button>
                    <a href="{{ route('subjects.index') }}" wire:navigate>
                        <x-secondary-button type="button">
                            {{ __("Cancel") }}
                        </x-secondary-button>
                    </a>
                </div>
            </form>
        </div>
    </x-card>
</div>

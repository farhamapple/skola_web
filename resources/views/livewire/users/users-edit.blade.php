<div class="space-y-6">
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">
            {{ __("Edit User") }}
        </h2>
    </x-slot>

    <x-card>
        <div class="p-6">
            <form wire:submit="update" class="space-y-6">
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
                        <x-text-input wire:model="password" id="password" class="mt-1 block w-full" type="password" placeholder="{{ __('Leave blank to keep current password') }}" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                        <x-text-input wire:model="password_confirmation" id="password_confirmation" class="mt-1 block w-full" type="password" />
                    </div>
                </div>

                <div class="border-b pb-4">
                    <h3 class="text-base font-semibold">{{ __("Roles") }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __("Assign one or more roles to the user.") }}</p>
                </div>

                <div>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($roles as $role)
                            <label class="flex items-center gap-3 rounded-lg border border-input bg-background px-4 py-3 hover:bg-accent has-[:checked]:border-primary has-[:checked]:bg-primary/5 cursor-pointer transition-colors">
                                <input
                                    type="checkbox"
                                    wire:model="selectedRoles"
                                    value="{{ $role->name }}"
                                    class="rounded border-input bg-background text-primary shadow-sm focus:ring-ring"
                                >
                                <span class="text-sm font-medium capitalize">{{ $role->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('selectedRoles')" class="mt-2" />
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <x-primary-button type="submit" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="update">{{ __("Update User") }}</span>
                        <span wire:loading wire:target="update">{{ __("Updating...") }}</span>
                    </x-primary-button>
                    <a href="{{ route('users.index') }}" wire:navigate>
                        <x-secondary-button type="button">
                            {{ __("Cancel") }}
                        </x-secondary-button>
                    </a>
                </div>
            </form>
        </div>
    </x-card>
</div>

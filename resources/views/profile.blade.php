<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <livewire:profile.update-profile-information-form />

        <livewire:profile.update-password-form />

        <livewire:profile.delete-user-form />
    </div>
</x-app-layout>

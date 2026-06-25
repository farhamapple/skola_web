<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <div>
            <h3 class="text-2xl font-semibold tracking-tight text-foreground">
                {{ __('Welcome back, :name', ['name' => auth()->user()->name]) }}
            </h3>
            <p class="text-sm text-muted-foreground">
                {{ __('Here\'s an overview of your application.') }}
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-card>
                <x-card.header>
                    <x-card.title>Total Users</x-card.title>
                    <x-card.description>Active accounts on the platform</x-card.description>
                </x-card.header>
                <x-card.content>
                    <p class="text-3xl font-bold">--</p>
                </x-card.content>
            </x-card>

            <x-card>
                <x-card.header>
                    <x-card.title>Active Now</x-card.title>
                    <x-card.description>Currently online</x-card.description>
                </x-card.header>
                <x-card.content>
                    <p class="text-3xl font-bold">--</p>
                </x-card.content>
            </x-card>

            <x-card>
                <x-card.header>
                    <x-card.title>New This Week</x-card.title>
                    <x-card.description>Registered in last 7 days</x-card.description>
                </x-card.header>
                <x-card.content>
                    <p class="text-3xl font-bold">--</p>
                </x-card.content>
            </x-card>

            <x-card>
                <x-card.header>
                    <x-card.title>Total Roles</x-card.title>
                    <x-card.description>Access control roles</x-card.description>
                </x-card.header>
                <x-card.content>
                    <p class="text-3xl font-bold">--</p>
                </x-card.content>
            </x-card>
        </div>

        <x-card>
            <x-card.header>
                <x-card.title>{{ __("You're logged in!") }}</x-card.title>
                <x-card.description>{{ __('Your session is active and working.') }}</x-card.description>
            </x-card.header>
            <x-card.content>
                <p class="text-sm text-muted-foreground">
                    {{ __('From this dashboard you can manage your application settings, view reports, and more.') }}
                </p>
            </x-card.content>
        </x-card>
    </div>
</x-app-layout>

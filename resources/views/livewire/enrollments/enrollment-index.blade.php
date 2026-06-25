<div class="space-y-6">
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">
            {{ __("Enrollments") }}
        </h2>
    </x-slot>

    @if (session("message"))
        <x-alert type="success">
            {{ session("message") }}
        </x-alert>
    @endif

    @if (session("error"))
        <x-alert type="danger">
            {{ session("error") }}
        </x-alert>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="relative flex-1 min-w-[200px]">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input
                    wire:model.live.debounce.300ms="search"
                    placeholder="{{ __("Search by student, classroom or academic year...") }}"
                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 w-full pl-10"
                />
        </div>
        @can("enrollment-create")
            <a href="{{ route("enrollments.create") }}" wire:navigate>
                <x-primary-button type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    {{ __("Add Enrollment") }}
                </x-primary-button>
            </a>
        @endcan
    </div>

    <x-card>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left">
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __("Student") }}</th>
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __("Classroom") }}</th>
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __("Academic Year") }}</th>
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __("Enrollment Date") }}</th>
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __("Status") }}</th>
                        <th class="px-4 py-3 font-medium text-muted-foreground">{{ __("Actions") }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($enrollments as $enrollment)
                        <tr class="border-b last:border-0 hover:bg-muted/50 transition-colors">
                            <td class="px-4 py-3">
                                <span class="font-medium">{{ $enrollment->student->full_name }}</span>
                            </td>
                            <td class="px-4 py-3">
                                {{ $enrollment->classroom->name }}
                                @if($enrollment->classroom->teacher)
                                    <div class="text-xs text-muted-foreground">{{ $enrollment->classroom->teacher->full_name }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                {{ $enrollment->academic_year }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $enrollment->enrollment_date?->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $statusColors = [
                                        'active' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
                                        'inactive' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
                                        'graduated' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
                                    ];
                                    $color = $statusColors[$enrollment->status] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $color }}">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    @can("enrollment-edit")
                                        <a href="{{ route("enrollments.edit", $enrollment->id) }}" wire:navigate>
                                            <x-secondary-button type="button">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                            </x-secondary-button>
                                        </a>
                                    @endcan
                                    @can("enrollment-delete")
                                        <x-danger-button
                                            type="button"
                                            wire:click="$dispatch('open-modal', { name: 'delete-enrollment-{{ $enrollment->id }}' })"
                                            wire:loading.attr="disabled"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                        </x-danger-button>

                                        <x-modal name="delete-enrollment-{{ $enrollment->id }}" focusable>
                                            <div class="p-6">
                                                <div class="flex items-center gap-4">
                                                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-destructive/10">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-destructive"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" x2="12" y1="9" y2="13"/><line x1="12" x2="12.01" y1="17" y2="17"/></svg>
                                                    </span>
                                                    <div>
                                                        <h3 class="text-lg font-semibold">{{ __("Delete Enrollment") }}</h3>
                                                        <p class="text-sm text-muted-foreground">
                                                            {{ __("Are you sure you want to delete enrollment for :student in :classroom? This action cannot be undone.", ["student" => $enrollment->student->full_name, "classroom" => $enrollment->classroom->name]) }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="mt-6 flex justify-end gap-3">
                                                    <x-secondary-button type="button" x-on:click="$dispatch('close-modal', { name: 'delete-enrollment-{{ $enrollment->id }}' })">
                                                        {{ __("Cancel") }}
                                                    </x-secondary-button>
                                                    <x-danger-button
                                                        wire:click="deleteEnrollment({{ $enrollment->id }})"
                                                        wire:loading.attr="disabled"
                                                    >
                                                        <span wire:loading.remove wire:target="deleteEnrollment({{ $enrollment->id }})">{{ __("Delete") }}</span>
                                                        <span wire:loading wire:target="deleteEnrollment({{ $enrollment->id }})">{{ __("Deleting...") }}</span>
                                                    </x-danger-button>
                                                </div>
                                            </div>
                                        </x-modal>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-muted-foreground">
                                {{ __("No enrollments found.") }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($enrollments->hasPages())
            <div class="border-t px-4 py-3">
                {{ $enrollments->links() }}
            </div>
        @endif
    </x-card>
</div>

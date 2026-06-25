<div class="space-y-6">
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">
            {{ __("Edit Classroom") }}
        </h2>
    </x-slot>

    <x-card>
        <div class="p-6">
            <form wire:submit="update" class="space-y-6">
                <div class="border-b pb-4">
                    <h3 class="text-base font-semibold">{{ __("Classroom Information") }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __("Update classroom details.") }}</p>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input wire:model="name" id="name" class="mt-1 block w-full" type="text" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="academic_year" :value="__('Academic Year')" />
                        <x-text-input wire:model="academic_year" id="academic_year" class="mt-1 block w-full" type="text" placeholder="{{ __('e.g. 2025/2026') }}" required />
                        <x-input-error :messages="$errors->get('academic_year')" class="mt-2" />
                    </div>

                    <div x-data="{ open: false, selectedName: '' }" x-init="selectedName = @js($selectedTeacher?->full_name ?? '')">
                        <x-input-label for="teacher_id" :value="__('Homeroom Teacher')" />
                        <div class="relative mt-1">
                            <button type="button"
                                @click="open = !open"
                                class="flex h-10 w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                            >
                                <span x-text="selectedName || '{{ __("Select Teacher") }}'" :class="selectedName ? '' : 'text-muted-foreground'"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted-foreground shrink-0"><path d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <div x-show="open"
                                @click.away="open = false"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute z-50 mt-1 w-full rounded-md border border-input bg-popover text-popover-foreground shadow-md"
                            >
                                <div class="p-2">
                                    <input
                                        wire:model.live.debounce.300ms="searchTeacher"
                                        type="text"
                                        placeholder="{{ __("Search teachers...") }}"
                                        class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm"
                                    >
                                </div>

                                <div class="max-h-60 overflow-auto">
                                    @forelse($filteredTeachers as $teacher)
                                        <button type="button"
                                            wire:key="teacher-{{ $teacher->id }}"
                                            @click="
                                                selectedName = @js($teacher->full_name);
                                                open = false;
                                                $wire.teacher_id = {{ $teacher->id }};
                                            "
                                            class="flex w-full items-center px-3 py-2 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
                                        >
                                            {{ $teacher->full_name }}
                                        </button>
                                    @empty
                                        <div class="px-3 py-2 text-sm text-muted-foreground">
                                            {{ $searchTeacher ? __("No teachers found.") : __("No teachers available.") }}
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('teacher_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="capacity" :value="__('Capacity')" />
                        <x-text-input wire:model="capacity" id="capacity" class="mt-1 block w-full" type="number" min="1" max="50" required />
                        <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <x-primary-button type="submit" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="update">{{ __("Update Classroom") }}</span>
                        <span wire:loading wire:target="update">{{ __("Updating...") }}</span>
                    </x-primary-button>
                    <a href="{{ route('classrooms.index') }}" wire:navigate>
                        <x-secondary-button type="button">
                            {{ __("Cancel") }}
                        </x-secondary-button>
                    </a>
                </div>
            </form>
        </div>
    </x-card>
</div>

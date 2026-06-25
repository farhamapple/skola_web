<div class="space-y-6">
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">
            {{ __("Edit Enrollment") }}
        </h2>
    </x-slot>

    <x-card>
        <div class="p-6">
            <form wire:submit="update" class="space-y-6">
                <div class="border-b pb-4">
                    <h3 class="text-base font-semibold">{{ __("Enrollment Information") }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __("Update enrollment details.") }}</p>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div x-data="{ open: false, selectedName: '' }" x-init="selectedName = @js($selectedStudent?->full_name ?? '')">
                        <x-input-label for="student_id" :value="__('Student')" />
                        <div class="relative mt-1">
                            <button type="button"
                                @click="open = !open"
                                class="flex h-10 w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                            >
                                <span x-text="selectedName || '{{ __("Select Student") }}'" :class="selectedName ? '' : 'text-muted-foreground'"></span>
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
                                        wire:model.live.debounce.300ms="searchStudent"
                                        type="text"
                                        placeholder="{{ __("Search students...") }}"
                                        class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm"
                                    >
                                </div>

                                <div class="max-h-60 overflow-auto">
                                    @forelse($filteredStudents as $student)
                                        <button type="button"
                                            wire:key="student-{{ $student->id }}"
                                            @click="
                                                selectedName = @js($student->full_name);
                                                open = false;
                                                $wire.student_id = {{ $student->id }};
                                            "
                                            class="flex w-full items-center px-3 py-2 text-sm hover:bg-accent hover:text-accent-foreground transition-colors"
                                        >
                                            {{ $student->full_name }}
                                        </button>
                                    @empty
                                        <div class="px-3 py-2 text-sm text-muted-foreground">
                                            {{ $searchStudent ? __("No students found.") : __("No students available.") }}
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="classroom_id" :value="__('Classroom')" />
                        <select wire:model="classroom_id" id="classroom_id" class="mt-1 block w-full rounded-md border-input bg-background ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" required>
                            <option value="">{{ __("Select Classroom") }}</option>
                            @foreach($classrooms as $classroom)
                                <option value="{{ $classroom->id }}">
                                    {{ $classroom->name }} — {{ $classroom->teacher?->full_name ?? '-' }} ({{ $classroom->academic_year }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('classroom_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="academic_year" :value="__('Academic Year')" />
                        <x-text-input wire:model="academic_year" id="academic_year" class="mt-1 block w-full" type="text" placeholder="{{ __('e.g. 2025/2026') }}" required />
                        <x-input-error :messages="$errors->get('academic_year')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="enrollment_date" :value="__('Enrollment Date')" />
                        <x-text-input wire:model="enrollment_date" id="enrollment_date" class="mt-1 block w-full" type="date" required />
                        <x-input-error :messages="$errors->get('enrollment_date')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select wire:model="status" id="status" class="mt-1 block w-full rounded-md border-input bg-background ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" required>
                            <option value="active">{{ __("Active") }}</option>
                            <option value="inactive">{{ __("Inactive") }}</option>
                            <option value="graduated">{{ __("Graduated") }}</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <x-primary-button type="submit" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="update">{{ __("Update Enrollment") }}</span>
                        <span wire:loading wire:target="update">{{ __("Updating...") }}</span>
                    </x-primary-button>
                    <a href="{{ route('enrollments.index') }}" wire:navigate>
                        <x-secondary-button type="button">
                            {{ __("Cancel") }}
                        </x-secondary-button>
                    </a>
                </div>
            </form>
        </div>
    </x-card>
</div>

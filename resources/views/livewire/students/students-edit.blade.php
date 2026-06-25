<div class="space-y-6">
    <x-slot name="header">
        <h2 class="text-lg font-semibold text-foreground">
            {{ __("Edit Student") }}
        </h2>
    </x-slot>

    <x-card>
        <div class="p-6">
            <form wire:submit="update" class="space-y-6">
                <div class="border-b pb-4">
                    <h3 class="text-base font-semibold">{{ __("Student Information") }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __("Personal details of the student.") }}</p>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <x-input-label for="nis" :value="__('NIS')" />
                        <x-text-input wire:model="nis" id="nis" class="mt-1 block w-full" type="text" required />
                        <x-input-error :messages="$errors->get('nis')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="full_name" :value="__('Full Name')" />
                        <x-text-input wire:model="full_name" id="full_name" class="mt-1 block w-full" type="text" required />
                        <x-input-error :messages="$errors->get('full_name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="place_of_birth" :value="__('Place of Birth')" />
                        <x-text-input wire:model="place_of_birth" id="place_of_birth" class="mt-1 block w-full" type="text" required />
                        <x-input-error :messages="$errors->get('place_of_birth')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="date_of_birth" :value="__('Date of Birth')" />
                        <x-text-input wire:model="date_of_birth" id="date_of_birth" class="mt-1 block w-full" type="date" required />
                        <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="gender" :value="__('Gender')" />
                        <select wire:model="gender" id="gender" class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" required>
                            <option value="">{{ __("Select Gender") }}</option>
                            <option value="L">{{ __("Male") }}</option>
                            <option value="P">{{ __("Female") }}</option>
                        </select>
                        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="religion" :value="__('Religion')" />
                        <x-text-input wire:model="religion" id="religion" class="mt-1 block w-full" type="text" />
                        <x-input-error :messages="$errors->get('religion')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="blood_type" :value="__('Blood Type')" />
                        <select wire:model="blood_type" id="blood_type" class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                            <option value="">{{ __("Select Blood Type") }}</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="AB">AB</option>
                            <option value="O">O</option>
                        </select>
                        <x-input-error :messages="$errors->get('blood_type')" class="mt-2" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="address" :value="__('Address')" />
                        <textarea wire:model="address" id="address" rows="3" class="mt-1 block w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" required></textarea>
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="phone_number" :value="__('Phone')" />
                        <x-text-input wire:model="phone_number" id="phone_number" class="mt-1 block w-full" type="text" />
                        <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                    </div>
                </div>

                <div class="border-b pb-4">
                    <h3 class="text-base font-semibold">{{ __("Parent Information") }}</h3>
                    <p class="mt-1 text-sm text-muted-foreground">{{ __("Contact details of parent/guardian.") }}</p>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <x-input-label for="parent_name" :value="__('Parent Name')" />
                        <x-text-input wire:model="parent_name" id="parent_name" class="mt-1 block w-full" type="text" required />
                        <x-input-error :messages="$errors->get('parent_name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="parent_phone" :value="__('Parent Phone')" />
                        <x-text-input wire:model="parent_phone" id="parent_phone" class="mt-1 block w-full" type="text" required />
                        <x-input-error :messages="$errors->get('parent_phone')" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-2">
                    <x-primary-button type="submit" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="update">{{ __("Update Student") }}</span>
                        <span wire:loading wire:target="update">{{ __("Updating...") }}</span>
                    </x-primary-button>
                    <a href="{{ route('students.index') }}" wire:navigate>
                        <x-secondary-button type="button">
                            {{ __("Cancel") }}
                        </x-secondary-button>
                    </a>
                </div>
            </form>
        </div>
    </x-card>
</div>

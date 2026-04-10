<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Book a Room') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <x-form action="/add" method="post" class="p-6">
                    <div class="text-gray-900 text-justify text-2xl mb-2 font-bold">Room Details</div>
                    <div class="mb-4">
                        <x-input-label for="room_id" :value="__('Select Room')" />
                        <x-form-select id="room_id" name="room_type" :options="['Regular', 'Suite', 'Twin']" required>
                        </x-form-select>
                    </div>
                    <div class="mb-4">
                        <x-input-label for="start_time" :value="__('Start Time')" />
                        <x-text-input id="start_time" type="datetime-local" name="start_time" required />
                    </div>
                    <div class="mb-4">
                        <x-input-label for="end_time" :value="__('End Time')" />
                        <x-text-input id="end_time" type="datetime-local" name="end_time" required />
                    </div>
                    <div class="text-gray-900 text-justify text-2xl mb-2 font-bold">Guest Details</div>
                    <div class="flex gap-5">
                        <div class="mb-4">
                            <x-input-label for="guest_first_name" :value="__('First Name')" />
                            <x-text-input id="guest_first_name" type="text" name="guest_first_name" required />
                        </div>
                        <div class="mb-4">
                            <x-input-label for="guest_last_name" :value="__('Last Name')" />
                            <x-text-input id="guest_last_name" type="text" name="guest_last_name" required />
                        </div>
                    </div>
                    <div class="flex gap-5">
                        <div class="mb-4">
                            <x-input-label for="guest_email" :value="__('Email')" />
                            <x-text-input id="guest_email" type="email" name="guest_email" required />
                        </div>
                        <div class="mb-4">
                            <x-input-label for="guest_phone" :value="__('Phone')" />
                            <x-text-input id="guest_phone" type="tel" name="guest_phone" required />
                        </div>
                    </div>
                    <div class="flex flex-row-reverse items-center justify-content mt-4">
                        <x-primary-button>
                            {{ __('Book Now') }}
                        </x-primary-button>
                    </div>
                </x-form>
            </div>
        </div>
    </div>
</x-app-layout>

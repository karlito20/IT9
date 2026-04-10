<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bookings') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Current Bookings</h3>
                    <ul class="mt-4 space-y-2">
                        @foreach ($bookings as $booking)
                            <li class="p-4 bg-gray-50 rounded-lg shadow-sm">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-md font-semibold text-gray-800">{{ $booking->guest_first_name }}
                                            {{ $booking->guest_last_name }}</h4>
                                        <p class="text-sm text-gray-600">Room Type: {{ $booking->room_type }}</p>
                                        <p class="text-sm text-gray-600">Check-in: {{ $booking->check_in_date }} at
                                            {{ $booking->check_in_time }}</p>
                                        <p class="text-sm text-gray-600">Check-out: {{ $booking->check_out_date }} at
                                            {{ $booking->check_out_time }}</p>
                                    </div>
                                    <span class="text-sm font-medium text-green-600">Confirmed</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

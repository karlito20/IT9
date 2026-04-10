<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rooms') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Available Rooms</h3>
                    <ul class="mt-4 space-y-2">
                        <li class="p-4 bg-gray-50 rounded-lg shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-md font-semibold text-gray-800">Regular Room</h4>
                                    <p class="text-sm text-gray-600">A comfortable room with basic amenities.</p>
                                </div>
                                <span class="text-sm font-medium text-green-600">Available</span>
                            </div>
                        </li>
                        <li class="p-4 bg-gray-50 rounded-lg shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-md font-semibold text-gray-800">Suite Room</h4>
                                    <p class="text-sm text-gray-600">A luxurious room with premium amenities.</p>
                                </div>
                                <span class="text-sm font-medium text-green-600">Available</span>

                            </div>
                        </li>
                        <li class="p-4 bg-gray-50 rounded-lg shadow-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-md font-semibold text-gray-800">Twin Room</h4>
                                    <p class="text-sm text-gray-600">A room with two separate beds, ideal for friends or
                                        family.</p>
                                </div>
                                <span class="text-sm font-medium text-green-600">Available</span>
                            </div>
                        </li>
                    </ul>
                </div>


</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <div class="w-3 h-8 bg-red-600 mr-4 rounded-full"></div>
            <h2 class="text-2xl font-bold text-gray-900">
                Classrooms
            </h2>
        </div>
    </x-slot>

    <div class="py-6 bg-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden">
                <!-- Header with Add Button -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <p class="text-gray-600">Manage all classrooms and facilities</p>
                        @if($rooms->count() > 0)
                        <p class="text-sm text-gray-500 mt-1">
                            Total: {{ $rooms->count() }} room{{ $rooms->count() > 1 ? 's' : '' }}
                        </p>
                        @endif
                    </div>
                    <a href="{{ route('admin.rooms.create') }}"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2.5 rounded-lg font-medium transition duration-200 shadow-sm hover:shadow-md flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Classroom
                    </a>
                </div>

                <!-- Rooms Table -->
                @if($rooms->count() > 0)
                <div class="overflow-hidden border border-gray-200 rounded-xl shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-900 border-r border-gray-200">
                                    Room ID
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-900 border-r border-gray-200">
                                    Room Number
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-900 border-r border-gray-200">
                                    Campus
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-900 border-r border-gray-200">
                                    Status
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-900 ">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($rooms as $room)
                            <tr class="hover:bg-gray-50 transition duration-150"
                                data-campus="{{ $room->campus_id }}"
                                data-status="{{ $room->room_status }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 bg-red-500 rounded-full mr-3"></div>
                                        <span class="text-sm font-medium text-gray-900">{{ $room->room_id }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 ">
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 bg-red-500 rounded-full mr-3"></div>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $room->room_number }}</div>
                                            @if($room->room_name)
                                            <div class="text-sm text-gray-500">{{ $room->room_name }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm">
                                        <div class="font-medium text-gray-900">{{ $room->campus->campus_name }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                    $statusColors = [
                                    'available' => 'bg-green-100 text-green-800',
                                    'occupied' => 'bg-red-100 text-red-800',
                                    'maintenance' => 'bg-yellow-100 text-yellow-800'
                                    ];
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $statusColors[$room->room_status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($room->room_status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('admin.rooms.edit', $room) }}"
                                            class="inline-flex items-center px-3.5 py-1.5 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 hover:border-red-300 hover:text-red-600 transition duration-150">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.rooms.destroy', $room) }}"
                                            method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Delete this room? This will also delete all related schedules.')"
                                                class="inline-flex items-center px-3.5 py-1.5 border border-red-200 text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 hover:border-red-700 transition duration-150">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <!-- Empty State -->
                <div class="mt-8 text-center p-12 border-2 border-dashed border-gray-300 rounded-2xl bg-gray-50">
                    <div class="w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No classrooms yet</h3>
                    <p class="text-gray-600 mb-4 max-w-md mx-auto">Add classrooms to start managing your university facilities</p>
                    <a href="{{ route('admin.rooms.create') }}"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 transition duration-150">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add First Classroom
                    </a>
                </div>
                @endif

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const campusFilter = document.getElementById('campusFilter');
            const statusFilter = document.getElementById('statusFilter');
            const searchInput = document.getElementById('searchInput');
            const roomRows = document.querySelectorAll('.room-row');

            function filterRooms() {
                const campusValue = campusFilter.value;
                const statusValue = statusFilter.value;
                const searchValue = searchInput.value.toLowerCase();

                roomRows.forEach(row => {
                    const campusMatch = !campusValue || row.dataset.campus === campusValue;
                    const statusMatch = !statusValue || row.dataset.status === statusValue;
                    const textMatch = !searchValue ||
                        row.textContent.toLowerCase().includes(searchValue);

                    row.style.display = (campusMatch && statusMatch && textMatch) ? '' : 'none';
                });
            }

            campusFilter.addEventListener('change', filterRooms);
            statusFilter.addEventListener('change', filterRooms);
            searchInput.addEventListener('input', filterRooms);
        });
    </script>
</x-app-layout>
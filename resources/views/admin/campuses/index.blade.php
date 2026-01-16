<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <div class="w-3 h-8 bg-red-600 mr-4 rounded-full"></div>
            <h2 class="text-2xl font-bold text-gray-900">
                Campuses
            </h2>
        </div>
    </x-slot>

    <div class="py-6 bg-white">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden">
                <!-- Header with Add Button -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <p class="text-gray-600">Manage campus locations and information</p>
                        @if($campuses->count() > 0)
                        <p class="text-sm text-gray-500 mt-1">
                            Total: {{ $campuses->count() }} campus{{ $campuses->count() > 1 ? 'es' : '' }}
                        </p>
                        @endif
                    </div>
                    <a href="{{ route('admin.campuses.create') }}"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2.5 rounded-lg font-medium transition duration-200 shadow-sm hover:shadow-md flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Campus
                    </a>
                </div>

                <!-- Campuses Table -->
                @if($campuses->count() > 0)
                <div class="overflow-hidden border border-gray-200 rounded-xl shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-900 border-r border-gray-200">
                                    Campus ID
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-900 border-r border-gray-200">
                                    Campus Name
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-900 border-r border-gray-200">
                                    Location
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-900">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($campuses as $campus)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 bg-red-500 rounded-full mr-3"></div>
                                        <span class="text-sm font-medium text-gray-900">{{ $campus->campus_id }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-700 font-medium">{{ $campus->campus_name }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-gray-600">{{ $campus->campus_location ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <a href="{{ route('admin.campuses.edit', $campus) }}"
                                            class="inline-flex items-center px-3.5 py-1.5 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 hover:border-red-300 hover:text-red-600 transition duration-150">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.campuses.destroy', $campus) }}"
                                            method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Are you sure? This will delete all related rooms and schedules.')"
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No campuses yet</h3>
                    <p class="text-gray-600 mb-4 max-w-md mx-auto">Add campuses to organize your university locations</p>
                    <a href="{{ route('admin.campuses.create') }}"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-red-600 hover:bg-red-700 transition duration-150">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add First Campus
                    </a>
                </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
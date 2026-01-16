<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add Classroom</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('admin.rooms.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700">Room Number</label>
                    <input type="text" name="room_number"
                        class="mt-1 border w-full p-2 rounded-md">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Campus</label>
                    <select name="campus_id" required
                        class="mt-1 border w-full p-2 rounded-md">
                        <option value="">Select Campus</option>
                        @foreach($campuses as $campus)
                        <option value="{{ $campus->campus_id }}">{{ $campus->campus_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="room_status" required
                        class="mt-1 border w-full p-2 rounded-md">
                        <option value="available">Available</option>
                        <option value="occupied">Occupied</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>

                <div class="mt-6">
                    <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium">
                        Save Room
                    </button>
                    <a href="{{ route('admin.rooms.index') }}"
                        class="ml-3 bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg font-medium">
                        Cancel
                    </a>
                </div>
        </form>
    </div>
</x-app-layout>
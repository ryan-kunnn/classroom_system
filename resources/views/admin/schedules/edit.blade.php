<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Schedule</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Subject</label>
                    <select name="subject_id" required
                        class="mt-1 border w-full p-2 rounded-md">
                        @foreach($subjects as $subject)
                        <option value="{{ $subject->subject_id }}"
                            {{ $schedule->subject_id == $subject->subject_id ? 'selected' : '' }}>

                            {{ $subject->subject_code }} - {{ $subject->subject_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Classroom</label>
                    <select name="room_id" required
                        class="mt-1 border w-full p-2 rounded-md">
                        @foreach($rooms as $room)
                        <option value="{{ $room->room_id }}"
                            {{ $schedule->room_id == $room->room_id ? 'selected' : '' }}>

                            {{ $room->room_number }} - {{ $room->campus->campus_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Schedule Date</label>
                    <input type="date" name="schedule_date"
                        value="{{ $schedule->schedule_date }}"
                        required
                        class="mt-1 border w-full p-2 rounded-md">
                </div>


                <div>
                    <label class="block text-sm font-medium text-gray-700">Start Time</label>
                    <input type="time" name="start_time" value="{{ date('H:i', strtotime($schedule->start_time)) }}" required
                        class="mt-1 border w-full p-2 rounded-md">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">End Time</label>
                    <input type="time" name="end_time" value="{{ date('H:i', strtotime($schedule->end_time)) }}" required
                        class="mt-1 border w-full p-2 rounded-md">
                </div>

            </div>

            <div class="mt-6">
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium">
                    Update Schedule
                </button>
                <a href="{{ route('admin.schedules.index') }}"
                    class="ml-3 bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
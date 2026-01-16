<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Course</h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('admin.courses.update', $course) }}">
            @csrf
            @method('PUT')

            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700">Course Name</label>
                <input type="text" name="course_name" value="{{ old('course_name', $course->course_name) }}" required
                    class="mt-1 border w-full p-2 rounded-md">
            </div>

            <div class="mt-6">
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium">
                    Update Course
                </button>
                <a href="{{ route('admin.courses.index') }}"
                    class="ml-3 bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg font-medium">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
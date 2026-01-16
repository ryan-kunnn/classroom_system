<x-app-layout>
    <x-slot name="header">
        {{ __('My Courses') }}
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @if(!$course)
            <p class="text-gray-500 col-span-full">You are not enrolled in any courses yet.</p>
        @else
            <div class="bg-white shadow rounded-lg p-4 hover:shadow-md transition">
                <h2 class="text-lg font-semibold text-gray-900">{{ $course->course_name }}</h2>
                <p class="text-gray-500 mt-1">Course ID: {{ $course->course_id }}</p>
            </div>
        @endif
    </div>
</x-app-layout>
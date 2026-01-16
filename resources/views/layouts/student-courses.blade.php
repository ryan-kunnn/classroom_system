<x-app-layout>
    <x-slot name="header">
        {{ __('My Course') }}
    </x-slot>

    <div class="bg-white shadow rounded-lg p-6">
        @if(!$course)
            <p class="text-gray-500">You are not assigned to any course yet.</p>
        @else
            <h2 class="text-xl font-semibold text-gray-900">{{ $course->course_name }}</h2>
            <p class="text-gray-500 mt-1">Course ID: {{ $course->course_id }}</p>
        @endif
    </div>
</x-app-layout>

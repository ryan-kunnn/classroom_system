<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <div class="w-3 h-8 bg-red-600 mr-4 rounded-full"></div>
            <h2 class="text-2xl font-bold text-gray-900">
                Student Dashboard
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <!-- Welcome Section -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Welcome back, {{ Auth::user()->name }}!</h3>
                            <p class="text-gray-600 mt-1">
                                @if($studentCourse)
                                You are enrolled in {{ $studentCourse->course_name }}.
                                @else
                                You are not enrolled in any course yet.
                                @endif
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                            <span class="text-red-600 font-medium text-xl">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Today's Classes Card -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Today's Classes</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $todaySchedules->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Subjects Card -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">My Subjects</p>
                            <p class="text-2xl font-bold text-gray-900">
                                @if($studentCourse && $studentSubjects)
                                {{ $studentSubjects->count() }}
                                @else
                                0
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Available Rooms Card -->
                <a href="{{ route('student.rooms.index') }}" class="block hover:scale-[1.01] transition">
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 hover:border-red-400">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-600">Available Rooms</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $availableRooms }}</p>
                            </div>
                        </div>
                    </div>
                </a>

            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <!-- Left Column -->
                <div class="space-y-8">
                    <!-- Today's Schedule -->
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h3 class="text-lg font-semibold text-gray-900">Today's Schedule</h3>
                            <p class="text-sm text-gray-600">{{ \Carbon\Carbon::today()->format('F d, Y') }}</p>
                        </div>
                        <div class="p-6">
                            @if($todaySchedules->count() > 0)
                            <div class="space-y-4">
                                @foreach($todaySchedules as $schedule)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200 hover:border-red-300 transition duration-150">
                                    <div>
                                        <div class="flex items-center">
                                            <div class="w-2 h-2 bg-red-500 rounded-full mr-3"></div>
                                            <div>
                                                <h4 class="font-medium text-gray-900">{{ $schedule->subject->subject_name ?? 'N/A' }}</h4>
                                                <p class="text-sm text-gray-600">{{ $schedule->room->room_number ?? 'N/A' }} • {{ $schedule->room->campus->campus_name ?? 'N/A' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }}</p>
                                        <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-gray-600">No classes scheduled for today.</p>
                            </div>
                            @endif

                            @if($todaySchedules->count() > 0)
                            <div class="mt-6 text-center">
                                <a href="{{ route('student.schedules.index') }}" class="inline-flex items-center text-red-600 hover:text-red-700 font-medium">
                                    View all schedules
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">

                    <!-- Upcoming Classes -->
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h3 class="text-lg font-semibold text-gray-900">Upcoming Classes</h3>
                        </div>
                        <div class="p-6">
                            @php
                            $upcomingSchedules = \App\Models\Schedule::whereHas('subject', function ($q) use ($studentCourse) {
                            if ($studentCourse) {
                            $q->where('course_id', $studentCourse->course_id);
                            } else {
                            $q->where('course_id', 'nonexistent');
                            }
                            })
                            ->whereDate('schedule_date', '>=', \Carbon\Carbon::today())
                            ->with(['room.campus', 'subject'])
                            ->orderBy('schedule_date')
                            ->orderBy('start_time')
                            ->take(3)
                            ->get();
                            @endphp

                            @if($upcomingSchedules->count() > 0)
                            <div class="space-y-4">
                                @foreach($upcomingSchedules as $schedule)
                                <div class="flex items-start p-4 bg-gray-50 rounded-lg border border-gray-200">
                                    <div class="flex-shrink-0 w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                                        <div class="text-center">
                                            <div class="font-bold text-red-600 text-sm">
                                                {{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d') }}
                                            </div>
                                            <div class="text-xs text-gray-600">
                                                {{ \Carbon\Carbon::parse($schedule->schedule_date)->format('M') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">{{ $schedule->subject->subject_name ?? 'N/A' }}</h4>
                                        <p class="text-sm text-gray-600 mt-1">{{ $schedule->room->room_number ?? 'N/A' }} • {{ $schedule->room->campus->campus_name ?? 'N/A' }}</p>
                                        <div class="flex items-center mt-2 text-sm text-gray-600">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-gray-600">No upcoming classes scheduled.</p>
                            </div>
                            @endif

                            @if($upcomingSchedules->count() > 0)
                            <div class="mt-6 text-center">
                                <a href="{{ route('student.schedules.index') }}" class="inline-flex items-center text-red-600 hover:text-red-700 font-medium">
                                    View all upcoming classes
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden lg:col-span-2">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="text-lg font-semibold text-gray-900">My Subjects</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            @if($studentCourse)
                            All subjects in {{ $studentCourse->course_name }}
                            @else
                            No course enrolled
                            @endif
                        </p>
                    </div>
                    <div class="p-6">
                        @if($studentCourse && $studentSubjects && $studentSubjects->count() > 0)
                        <div class="space-y-3">
                            @foreach($studentSubjects as $subject)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200 hover:border-red-300 transition duration-150">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900">{{ $subject->subject_name }}</h4>
                                        <p class="text-xs text-gray-500">ID: {{ $subject->subject_id }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    @php
                                    // Count schedules for this subject
                                    $subjectScheduleCount = $subject->schedules()->count();
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        {{ $subjectScheduleCount }} classes
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <p class="text-gray-600">
                                @if($studentCourse)
                                No subjects found for your course.
                                @else
                                You are not enrolled in any course.
                                @endif
                            </p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
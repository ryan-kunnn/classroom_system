<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <div class="w-3 h-8 bg-red-600 mr-4 rounded-full"></div>
            <h2 class="text-2xl font-bold text-gray-900">
                Admin Dashboard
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
                                @if(Auth::user()->user_role === 'admin')
                                    You have access to all system management features.
                                @else
                                    View your schedule and find available rooms.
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
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Rooms Card -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Rooms</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Room::count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Available Rooms Card -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Available Now</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Room::where('room_status', 'available')->count() }}</p>
                        </div>
                    </div>
                </div>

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
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Schedule::whereDate('schedule_date', \Carbon\Carbon::today())->count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Active Campuses Card -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Campuses</p>
                            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Campus::count() }}</p>
                        </div>
                    </div>
                </div>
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
                            @php
                                $todaySchedules = \App\Models\Schedule::with(['room.campus', 'subject'])
                                    ->whereDate('schedule_date', \Carbon\Carbon::today())
                                    ->orderBy('start_time')
                                    ->take(5)
                                    ->get();
                            @endphp
                            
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
                                    <a href="{{ route('admin.schedules.index') }}" class="inline-flex items-center text-red-600 hover:text-red-700 font-medium">
                                        View all schedules
                                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Room Status Overview -->
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h3 class="text-lg font-semibold text-gray-900">Room Status Overview</h3>
                        </div>
                        <div class="p-6">
                            @php
                                $roomStatus = \App\Models\Room::select('room_status', \DB::raw('count(*) as count'))
                                    ->groupBy('room_status')
                                    ->get();
                            @endphp
                            
                            <div class="space-y-4">
                                @foreach($roomStatus as $status)
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            @if($status->room_status === 'available')
                                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                            @elseif($status->room_status === 'occupied')
                                                <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                                            @else
                                                <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                                            @endif
                                            <span class="text-gray-700 capitalize">{{ $status->room_status }}</span>
                                        </div>
                                        <div class="flex items-center">
                                            <span class="font-medium text-gray-900 mr-2">{{ $status->count }}</span>
                                            <span class="text-gray-600">rooms</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="mt-6">
                                <a href="{{ route('admin.rooms.index') }}" class="inline-flex items-center text-red-600 hover:text-red-700 font-medium">
                                    Manage rooms
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">

                    <!-- Upcoming Events -->
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                            <h3 class="text-lg font-semibold text-gray-900">Upcoming Classes</h3>
                        </div>
                        <div class="p-6">
                            @php
                                $upcomingSchedules = \App\Models\Schedule::with(['room.campus', 'subject'])
                                    ->whereDate('schedule_date', '>=', \Carbon\Carbon::today())
                                    ->orderBy('schedule_date')
                                    ->orderBy('start_time')
                                    ->take(4)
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
                                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }}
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
                                    <p class="text-gray-600">No upcoming events scheduled.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <div class="w-3 h-8 bg-red-600 mr-4 rounded-full"></div>
            <h2 class="text-2xl font-bold text-gray-900">My Schedule</h2>
        </div>
    </x-slot>

    @php
    $today = \Carbon\Carbon::today();
    $startOfWeek = $today->copy()->startOfWeek();
    $endOfWeek = $today->copy()->endOfWeek();
    @endphp

    <div class="py-8" x-data="{ open:false, selected:null }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            <!-- ================= WEEKLY VIEW ================= -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b">
                    <h3 class="font-semibold text-lg text-gray-900">Weekly Schedule</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-7 divide-x">
                    @for($date = $startOfWeek->copy(); $date <= $endOfWeek; $date->addDay())
                        <div class="p-4 {{ $date->isToday() ? 'bg-red-50 border-t-4 border-red-600' : '' }}">
                            <p class="font-semibold text-gray-900">
                                {{ $date->format('D') }}
                            </p>
                            <p class="text-sm text-gray-500 mb-3">
                                {{ $date->format('M d') }}
                            </p>

                            @foreach($schedules->where('schedule_date', $date->toDateString()) as $schedule)
                            <div
                                @click="open=true; selected={{ $schedule }}"
                                class="cursor-pointer mb-2 p-2 rounded-lg bg-white border border-gray-200 hover:border-red-400 hover:bg-red-50 transition">
                                <p class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }}
                                </p>
                                <p class="font-medium text-gray-900 text-sm">
                                    {{ $schedule->subject->subject_name }}
                                </p>
                            </div>
                            @endforeach
                        </div>
                        @endfor
                </div>
            </div>

            <!-- ================= MONTH VIEW ================= -->
            @php
            $startOfMonth = $today->copy()->startOfMonth()->startOfWeek();
            $endOfMonth = $today->copy()->endOfMonth()->endOfWeek();
            @endphp

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b">
                    <h3 class="font-semibold text-lg text-gray-900">
                        {{ $today->format('F Y') }}
                    </h3>
                </div>

                <div class="grid grid-cols-7 gap-px bg-gray-200 text-sm">
                    @for($date = $startOfMonth->copy(); $date <= $endOfMonth; $date->addDay())
                        <div class="min-h-[120px] bg-white p-2
                            {{ $date->isToday() ? 'border-2 border-red-600' : '' }}
                            {{ $date->month != $today->month ? 'bg-gray-50 text-gray-400' : '' }}">

                            <p class="font-semibold">
                                {{ $date->day }}
                            </p>

                            @foreach($schedules->where('schedule_date', $date->toDateString()) as $schedule)
                            <div
                                @click="open=true; selected={{ $schedule }}"
                                class="mt-1 cursor-pointer text-xs bg-red-100 text-red-700 px-2 py-1 rounded hover:bg-red-200">
                                {{ $schedule->subject->subject_name }}
                            </div>
                            @endforeach
                        </div>
                        @endfor
                </div>
            </div>

            <!-- ================= MODAL ================= -->
            <!-- Modal Backdrop -->
            <div
                x-show="open"
                x-transition.opacity
                class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
                <!-- Modal Content -->
                <div
                    class="bg-white rounded-2xl w-full max-w-md p-6 shadow-lg relative transform transition-all scale-95"
                    x-transition.scale.opacity>
                    <!-- Close Button -->
                    <button
                        @click="open=false"
                        class="absolute top-4 right-4 text-red-600 hover:text-red-800 text-lg font-bold">
                        ✕
                    </button>

                    <!-- Header -->
                    <h3 class="text-2xl font-bold text-red-600 mb-5 text-center">
                        Class Details
                    </h3>

                    <!-- Class Info -->
                    <template x-if="selected">
                        <div class="space-y-4 text-gray-800">
                            <p>
                                <span class="font-semibold text-red-600">Subject:</span>
                                <span x-text="selected.subject.subject_name"></span>
                            </p>
                            <p>
                                <span class="font-semibold text-red-600">Date:</span>
                                <span x-text="selected.schedule_date"></span>
                            </p>
                            <p>
                                <span class="font-semibold text-red-600">Time:</span>
                                <span x-text="selected.start_time + ' - ' + selected.end_time"></span>
                            </p>
                            <p>
                                <span class="font-semibold text-red-600">Room:</span>
                                <span x-text="selected.room.room_number"></span>
                            </p>
                        </div>
                    </template>
                </div>
            </div>


        </div>
    </div>
</x-app-layout>
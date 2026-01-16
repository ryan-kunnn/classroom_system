<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <div class="w-3 h-8 bg-red-600 mr-4 rounded-full"></div>
            <h2 class="text-2xl font-bold text-gray-900">Room Availability</h2>
        </div>
    </x-slot>

    @php
    $today = \Carbon\Carbon::today();

    $startOfWeek = $today->copy()->startOfWeek();
    $endOfWeek = $today->copy()->endOfWeek();

    $startOfMonth = $today->copy()->startOfMonth()->startOfWeek();
    $endOfMonth = $today->copy()->endOfMonth()->endOfWeek();
    @endphp


    <div class="py-8" x-data="{ open:false, selected:null }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            <!-- ================= WEEKLY VIEW ================= -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b">
                    <h3 class="font-semibold text-lg text-gray-900">Weekly Room Status</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-7 divide-x">
                    @for($date = $startOfWeek->copy(); $date <= $endOfWeek; $date->addDay())
                        <div class="p-4 {{ $date->isToday() ? 'bg-red-50 border-t-4 border-red-600' : '' }}">
                            <p class="font-semibold">{{ $date->format('D') }}</p>
                            <p class="text-sm text-gray-500 mb-3">{{ $date->format('M d') }}</p>

                            @foreach($rooms as $room)
                            @php
                            $current = $room->schedules
                            ->where('schedule_date', $date->toDateString())
                            ->first();
                            @endphp

                            <div
                                @click="open=true; selected={{ json_encode($room) }}"
                                class="mb-2 p-2 rounded-lg border cursor-pointer
                                    {{ $room->room_status === 'maintenance'
                                        ? 'bg-yellow-50 border-yellow-300'
                                        : ($current
                                            ? 'bg-red-50 border-red-300'
                                            : 'bg-green-50 border-green-300') }}">

                                <p class="text-xs text-gray-500">Room {{ $room->room_number }}</p>

                                @if($room->room_status === 'maintenance')
                                <p class="text-yellow-700 font-semibold text-sm">Maintenance</p>
                                @elseif($current)
                                <p class="text-red-700 font-semibold text-sm">
                                    {{ $current->subject->subject_name }}
                                </p>
                                @else
                                <p class="text-green-700 font-semibold text-sm">Free</p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endfor
                </div>
            </div>

            <!-- ================= MODAL ================= -->
            <div
                x-show="open"
                x-transition.opacity
                class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

                <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-lg relative">
                    <button
                        @click="open=false"
                        class="absolute top-4 right-4 text-red-600 font-bold text-lg">
                        ✕
                    </button>

                    <h3 class="text-xl font-bold text-red-600 mb-4 text-center">
                        Room Details
                    </h3>

                    <template x-if="selected">
                        <div class="space-y-2 text-sm">
                            <p><b>Room:</b> <span x-text="selected.room_number"></span></p>
                            <p><b>Status:</b> <span x-text="selected.room_status"></span></p>
                        </div>
                    </template>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
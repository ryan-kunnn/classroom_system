<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Carbon\Carbon;

class RoomController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $now = Carbon::now()->format('H:i:s');

        $rooms = Room::with([
            'campus',
            'schedules' => function ($q) use ($today, $now) {
                $q->whereDate('schedule_date', $today)
                  ->where('start_time', '<=', $now)
                  ->where('end_time', '>=', $now)
                  ->with('subject.course');
            }
        ])->get();

        return view('student.rooms.index', compact('rooms'));
    }
}

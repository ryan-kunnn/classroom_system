<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StudentController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $user = Auth::user();
        $today = Carbon::today();

        // Today's schedules for student's course
        $todaySchedules = Schedule::with(['room.campus', 'subject'])
            ->whereHas('subject', function ($q) use ($user) {
                $q->where('course_id', $user->course_id);
            })
            ->whereDate('schedule_date', $today)
            ->orderBy('start_time')
            ->get();

        // Student's course (as a collection for Blade iteration)
        $studentCourses = $user->course ? collect([$user->course]) : collect();

        // Count of available rooms
        $availableRooms = Room::where('room_status', 'available')->count();

        return view('student.dashboard', compact('todaySchedules', 'studentCourses', 'availableRooms'));
    }

    // Full schedule
    public function schedule()
    {
        $user = Auth::user();

        $schedules = Schedule::with(['room.campus', 'subject'])
            ->whereHas('subject', function ($q) use ($user) {
                $q->where('course_id', $user->course_id);
            })
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get();

        return view('student.schedule', compact('schedules'));
    }

    // Student courses
    public function courses()
    {
        $user = Auth::user();
        $courses = $user->course ? collect([$user->course]) : collect();

        return view('student.courses', compact('courses'));
    }

    // Available rooms
    public function availableRooms()
    {
        $now = Carbon::now();
        $currentTime = $now->format('H:i:s');
        $today = $now->format('Y-m-d');

        $rooms = Room::with('campus')
            ->where('room_status', 'available')
            ->whereDoesntHave('schedules', function ($q) use ($today, $currentTime) {
                $q->where('schedule_date', $today)
                  ->whereTime('start_time', '<=', $currentTime)
                  ->whereTime('end_time', '>=', $currentTime);
            })
            ->get();

        return view('student.rooms-available', compact('rooms'));
    }
}

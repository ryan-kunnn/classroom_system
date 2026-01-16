<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    // Show all schedules for logged-in student
    public function index()
    {
        $user = Auth::user();
        $courseId = $user->course_id;

        $schedules = Schedule::whereHas('subject', function ($q) use ($courseId) {
            $q->where('course_id', $courseId);
        })
            ->with(['subject', 'room.campus'])
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get();

        return view('student.schedules.index', compact('schedules'));
    }

    // Student dashboard
    public function dashboard()
    {
        $user = Auth::user();
        $courseId = $user->course_id;

        $todaySchedules = Schedule::whereDate('schedule_date', Carbon::today())
            ->whereHas('subject', function ($q) use ($courseId) {
                $q->where('course_id', $courseId);
            })
            ->with(['subject', 'room.campus'])
            ->orderBy('start_time')
            ->get();


        $studentCourse = $user->course;
        $studentSubjects = $studentCourse ? \App\Models\Subject::where('course_id', $courseId)->get() : collect();
        $availableRooms = Room::where('room_status', 'available')->count();

        return view('student.dashboard', compact(
            'todaySchedules',
            'studentCourse',
            'availableRooms',
            'studentSubjects'
        ));
    }

    // Only today's schedules (list page)
    public function today()
    {
        $user = Auth::user();
        $courseId = $user->course_id; // Get single course ID

        $schedules = Schedule::whereDate('schedule_date', Carbon::today())
            ->whereHas('subject', function ($q) use ($courseId) {
                $q->where('course_id', $courseId); // Changed to single course
            })
            ->with(['subject', 'room.campus'])
            ->orderBy('start_time')
            ->get();

        return view('student.schedules.index', compact('schedules'));
    }
}

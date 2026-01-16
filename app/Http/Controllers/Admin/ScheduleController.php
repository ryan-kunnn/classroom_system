<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Room;
use App\Models\Subject;
use App\Models\Campus;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $schedules = Schedule::with(['room.campus', 'subject.course'])
            ->orderBy('schedule_date', 'desc')
            ->orderBy('start_time')
            ->get();
            
        $rooms = Room::with('campus')->orderBy('room_number')->get();
        $subjects = Subject::with('course')->orderBy('subject_name')->get();
        $campuses = Campus::orderBy('campus_name')->get();
        
        return view('admin.schedules.index', compact('schedules', 'rooms', 'subjects', 'campuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rooms = Room::with('campus')
            ->where('room_status', 'available')
            ->orderBy('room_number')
            ->get();
            
        $subjects = Subject::with('course')->orderBy('subject_name')->get();
        $campuses = Campus::orderBy('campus_name')->get();
        
        return view('admin.schedules.create', compact('rooms', 'subjects', 'campuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,room_id',
            'subject_id' => 'required|exists:subjects,subject_id',
            'schedule_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        // Check if room is available at the requested time
        $conflictingSchedule = Schedule::where('room_id', $request->room_id)
            ->where('schedule_date', $request->schedule_date)
            ->where(function($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                          ->where('end_time', '>=', $request->end_time);
                    });
            })
            ->first();

        if ($conflictingSchedule) {
            return back()
                ->withInput()
                ->with('error', 'Room is already booked at this time.');
        }

        Schedule::create([
            'room_id' => $request->room_id,
            'subject_id' => $request->subject_id,
            'schedule_date' => $request->schedule_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        // Update room status to occupied
        Room::where('room_id', $request->room_id)->update(['room_status' => 'occupied']);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        $schedule->load(['room.campus', 'subject.course']);
        return view('admin.schedules.show', compact('schedule'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule)
    {
        $rooms = Room::with('campus')->orderBy('room_number')->get();
        $subjects = Subject::with('course')->orderBy('subject_name')->get();
        $campuses = Campus::orderBy('campus_name')->get();
        
        return view('admin.schedules.edit', compact('schedule', 'rooms', 'subjects', 'campuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,room_id',
            'subject_id' => 'required|exists:subjects,subject_id',
            'schedule_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        // Check if room is available at the requested time (excluding current schedule)
        $conflictingSchedule = Schedule::where('room_id', $request->room_id)
            ->where('schedule_date', $request->schedule_date)
            ->where('schedule_id', '!=', $schedule->schedule_id)
            ->where(function($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                          ->where('end_time', '>=', $request->end_time);
                    });
            })
            ->first();

        if ($conflictingSchedule) {
            return back()
                ->withInput()
                ->with('error', 'Room is already booked at this time.');
        }

        $oldRoomId = $schedule->room_id;
        
        $schedule->update([
            'room_id' => $request->room_id,
            'subject_id' => $request->subject_id,
            'schedule_date' => $request->schedule_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        // Update room statuses
        if ($oldRoomId != $request->room_id) {
            // Check if old room has any other schedules today
            $hasOtherSchedules = Schedule::where('room_id', $oldRoomId)
                ->where('schedule_date', Carbon::today()->toDateString())
                ->exists();
                
            if (!$hasOtherSchedules) {
                Room::where('room_id', $oldRoomId)->update(['room_status' => 'available']);
            }
            
            // Update new room status to occupied
            Room::where('room_id', $request->room_id)->update(['room_status' => 'occupied']);
        }

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule)
    {
        $roomId = $schedule->room_id;
        $scheduleDate = $schedule->schedule_date;
        
        $schedule->delete();

        // Check if room has any other schedules on the same date
        $hasOtherSchedules = Schedule::where('room_id', $roomId)
            ->where('schedule_date', $scheduleDate)
            ->exists();
            
        if (!$hasOtherSchedules) {
            Room::where('room_id', $roomId)->update(['room_status' => 'available']);
        }

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }

    /**
     * Get schedules by date
     */
    public function getByDate($date)
    {
        $schedules = Schedule::with(['room.campus', 'subject.course'])
            ->where('schedule_date', $date)
            ->orderBy('start_time')
            ->get();
            
        return response()->json($schedules);
    }

    /**
     * Get schedules by room
     */
    public function getByRoom($roomId)
    {
        $schedules = Schedule::with('subject.course')
            ->where('room_id', $roomId)
            ->where('schedule_date', '>=', Carbon::today()->toDateString())
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get();
            
        return response()->json($schedules);
    }

    /**
     * Get today's schedules
     */
    public function getTodaySchedules()
    {
        $schedules = Schedule::with(['room.campus', 'subject.course'])
            ->where('schedule_date', Carbon::today()->toDateString())
            ->orderBy('start_time')
            ->get();
            
        return response()->json($schedules);
    }
}
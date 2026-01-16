<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Campus;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = Room::with('campus')
            ->withCount('schedules')
            ->orderBy('room_number')
            ->get();

        $campuses = Campus::orderBy('campus_name')->get();

        return view('admin.rooms.index', compact('rooms', 'campuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $campuses = Campus::orderBy('campus_name')->get();
        return view('admin.rooms.create', compact('campuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required|string|max:50',
            'campus_id' => 'required|exists:campuses,campus_id',
            'room_status' => 'required|in:available,occupied,maintenance',
        ]);

        Room::create([
            'room_number' => $request->room_number,
            'campus_id' => $request->campus_id,
            'room_status' => $request->room_status,
        ]);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room)
    {
        $room->load(['campus', 'schedules' => function ($query) {
            $query->with('subject.course')
                ->orderBy('schedule_date')
                ->orderBy('start_time');
        }]);

        return view('admin.rooms.show', compact('room'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $room)
    {
        $campuses = Campus::orderBy('campus_name')->get();
        return view('admin.rooms.edit', compact('room', 'campuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $room)
    {
        $request->validate([
            'room_number' => 'required|string|max:50',
            'campus_id' => 'required|exists:campuses,campus_id',
            'room_status' => 'required|in:available,occupied,maintenance',
        ]);

        $room->update([
            'room_number' => $request->room_number,
            'campus_id' => $request->campus_id,
            'room_status' => $request->room_status,
        ]);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $room)
    {
        // Check if room has schedules before deleting
        if ($room->schedules()->count() > 0) {
            return redirect()->route('admin.rooms.index')
                ->with('error', 'Cannot delete room. It has scheduled classes.');
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room deleted successfully.');
    }

    /**
     * Get rooms by campus
     */
    public function getByCampus($campusId)
    {
        $rooms = Room::where('campus_id', $campusId)
            ->where('room_status', 'available')
            ->orderBy('room_number')
            ->get();

        return response()->json($rooms);
    }

    /**
     * Update room status
     */
    public function updateStatus(Request $request, Room $room)
    {
        $request->validate([
            'room_status' => 'required|in:available,occupied,maintenance',
        ]);

        $room->update(['room_status' => $request->room_status]);

        return response()->json([
            'success' => true,
            'message' => 'Room status updated successfully.'
        ]);
    }
}

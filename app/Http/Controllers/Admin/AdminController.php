<?php

namespace App\Http\Controllers\Admin;

use App\Models\Campus;
use App\Models\Room;
use App\Models\Subject;
use App\Models\Schedule;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Admin dashboard
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // Add Campus
    public function storeCampus(Request $request)
    {
        Campus::create($request->all());
        return back()->with('success', 'Campus added');
    }

    // Add Room
    public function storeRoom(Request $request)
    {
        Room::create($request->all());
        return back()->with('success', 'Room added');
    }

    // Add Subject
    public function storeSubject(Request $request)
    {
        Subject::create($request->all());
        return back()->with('success', 'Subject added');
    }

    // Add Schedule
    public function storeSchedule(Request $request)
    {
        Schedule::create($request->all());
        return back()->with('success', 'Schedule added');
    }
}

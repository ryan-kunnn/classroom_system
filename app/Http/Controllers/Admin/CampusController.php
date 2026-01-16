<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campus;
use Illuminate\Http\Request;

class CampusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $campuses = Campus::withCount('rooms')->orderBy('campus_name')->get();
        return view('admin.campuses.index', compact('campuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.campuses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'campus_name' => 'required|string|max:100',
            'location' => 'nullable|string|max:255',
        ]);

        Campus::create([
            'campus_name' => $request->campus_name,
            'campus_location' => $request->location, // Map form 'location' to 'campus_location'
        ]);

        return redirect()->route('admin.campuses.index')
            ->with('success', 'Campus created successfully.');
    }

    public function show(Campus $campus)
    {
        $campus->load(['rooms' => function($query) {
            $query->withCount('schedules')->orderBy('room_number');
        }]);
        
        return view('admin.campuses.show', compact('campus'));
    }

    public function edit(Campus $campus)
    {
        return view('admin.campuses.edit', compact('campus'));
    }

    public function update(Request $request, Campus $campus)
    {
        $request->validate([
            'campus_name' => 'required|string|max:100',
            'location' => 'nullable|string|max:255',
        ]);

        $campus->update([
            'campus_name' => $request->campus_name,
            'campus_location' => $request->location,
        ]);

        return redirect()->route('admin.campuses.index')
            ->with('success', 'Campus updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Campus $campus)
    {
        // Check if campus has rooms before deleting
        if ($campus->rooms()->count() > 0) {
            return redirect()->route('admin.campuses.index')
                ->with('error', 'Cannot delete campus. It has associated rooms.');
        }

        $campus->delete();

        return redirect()->route('admin.campuses.index')
            ->with('success', 'Campus deleted successfully.');
    }
}
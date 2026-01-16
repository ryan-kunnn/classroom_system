<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Course;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subjects = Subject::with('course')
            ->withCount('schedules')
            ->orderBy('subject_name')
            ->get();
            
        $courses = Course::orderBy('course_name')->get();
        
        return view('admin.subjects.index', compact('subjects', 'courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::orderBy('course_name')->get();
        return view('admin.subjects.create', compact('courses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'subject_name' => 'required|string|max:200',
        'course_id' => 'required|exists:courses,course_id',
    ]);

    Subject::create([
        'subject_name' => $request->subject_name,
        'course_id' => $request->course_id,
    ]);

    return redirect()->route('admin.subjects.index')
        ->with('success', 'Subject created successfully.');
}


    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        $subject->load(['course', 'schedules' => function($query) {
            $query->with(['room.campus'])
                ->orderBy('schedule_date', 'desc')
                ->orderBy('start_time');
        }]);
        
        return view('admin.subjects.show', compact('subject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        $courses = Course::orderBy('course_name')->get();
        return view('admin.subjects.edit', compact('subject', 'courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'subject_name' => 'required|string|max:200',
            'course_id' => 'required|exists:courses,course_id',
        ]);

        $subject->update([
            'subject_name' => $request->subject_name,
            'course_id' => $request->course_id,
        ]);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        // Check if subject has schedules before deleting
        if ($subject->schedules()->count() > 0) {
            return redirect()->route('admin.subjects.index')
                ->with('error', 'Cannot delete subject. It has scheduled classes.');
        }

        $subject->delete();

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }

    public function getByCourse($courseId)
    {
        $subjects = Subject::where('course_id', $courseId)
            ->orderBy('subject_name')
            ->get();
            
        return response()->json($subjects);
    }
}
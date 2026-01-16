<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    // Show the student's course
    public function index()
    {
        $course = Auth::user()->course; // only one course

        return view('student.courses.index', compact('course'));
    }
}

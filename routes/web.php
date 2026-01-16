<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CampusController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Student\ScheduleController as StudentScheduleController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\RoomController as StudentRoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth/login');
});

// Dashboard routes (redirect based on role)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->user_role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('student.dashboard');
        }
    })->name('dashboard');
});

// Profile routes for all authenticated users
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ----------------- Student Routes -----------------
Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [StudentScheduleController::class, 'dashboard'])->name('dashboard');

    // Student schedules
    Route::get('/schedules', [StudentScheduleController::class, 'index'])->name('schedules.index');

    // Student courses
    Route::get('/courses', [StudentCourseController::class, 'index'])->name('courses.index');

    // Today schedules
    Route::get('/today', [StudentScheduleController::class, 'today'])->name('today');

    // Room
    Route::get('/rooms', [StudentRoomController::class, 'index'])->name('rooms.index');
});

// ----------------- Admin Routes -----------------
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Courses
    Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    // Campuses
    Route::get('campuses', [CampusController::class, 'index'])->name('campuses.index');
    Route::get('campuses/create', [CampusController::class, 'create'])->name('campuses.create');
    Route::post('campuses', [CampusController::class, 'store'])->name('campuses.store');
    Route::get('campuses/{campus}/show', [CampusController::class, 'show'])->name('campuses.show');
    Route::get('campuses/{campus}/edit', [CampusController::class, 'edit'])->name('campuses.edit');
    Route::put('campuses/{campus}', [CampusController::class, 'update'])->name('campuses.update');
    Route::delete('campuses/{campus}', [CampusController::class, 'destroy'])->name('campuses.destroy');

    // Rooms
    Route::get('rooms', [RoomController::class, 'index'])->name('rooms.index');
    Route::get('rooms/create', [RoomController::class, 'create'])->name('rooms.create');
    Route::post('rooms', [RoomController::class, 'store'])->name('rooms.store');
    Route::get('rooms/{room}/show', [RoomController::class, 'show'])->name('rooms.show');
    Route::get('rooms/{room}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
    Route::put('rooms/{room}', [RoomController::class, 'update'])->name('rooms.update');
    Route::delete('rooms/{room}', [RoomController::class, 'destroy'])->name('rooms.destroy');
    Route::get('rooms/by-campus/{campusId}', [RoomController::class, 'getByCampus'])->name('rooms.by-campus');
    Route::post('rooms/{room}/status', [RoomController::class, 'updateStatus'])->name('rooms.status');

    // Subjects
    Route::get('subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::get('subjects/{subject}/show', [SubjectController::class, 'show'])->name('subjects.show');
    Route::get('subjects/{subject}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');
    Route::put('subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');
    Route::get('subjects/by-course/{courseId}', [SubjectController::class, 'getByCourse'])->name('subjects.by-course');

    // Schedules
    Route::get('schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('schedules/create', [ScheduleController::class, 'create'])->name('schedules.create');
    Route::post('schedules', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::get('schedules/{schedule}/show', [ScheduleController::class, 'show'])->name('schedules.show');
    Route::get('schedules/{schedule}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
    Route::put('schedules/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
    Route::get('schedules/by-date/{date}', [ScheduleController::class, 'getByDate'])->name('schedules.by-date');
    Route::get('schedules/by-room/{roomId}', [ScheduleController::class, 'getByRoom'])->name('schedules.by-room');
    Route::get('schedules/today', [ScheduleController::class, 'getTodaySchedules'])->name('schedules.today');

    // Users
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}/show', [UserController::class, 'show'])->name('users.show');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('users/{user}/status', [UserController::class, 'updateStatus'])->name('users.status');
});

require __DIR__ . '/auth.php';

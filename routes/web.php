
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;

// =========================
// HOME PAGE
// =========================

Route::get('/', function () {
    return view('welcome');
})->name('home');

// =========================
// AUTHENTICATION ROUTES
// =========================

// REGISTER
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// =========================
// PROTECTED ROUTES
// =========================

Route::middleware('auth')->group(function () {

    // STUDENT ROUTES
    Route::resource('students', StudentController::class);

    // =========================
    // COURSE ROUTES
    // =========================

    // DISPLAY ALL COURSES
    Route::get('/courses', function () {
        $courses = Course::all();

        return view('course.list', [
            'courses' => $courses
        ]);
    })->name('courses.index');

    // CREATE COURSE FORM
    Route::get('/courses/create', function () {
        return view('course.create');
    })->name('courses.create');

    // STORE COURSE
    Route::post('/courses', function (Request $request) {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $course = Course::create($validated);

        return redirect('/courses')
            ->with('success', "Course {$course->name} created successfully!");

    })->name('courses.store');

    // COURSE DETAIL
    Route::get('/courses/{id}', function ($id) {

        $course = Course::findOrFail($id);

        return view('course.detail', [
            'course' => $course
        ]);

    })->name('courses.show');

    // EDIT COURSE FORM
    Route::get('/courses/{id}/edit', function ($id) {

        $course = Course::findOrFail($id);

        return view('course.edit', [
            'course' => $course
        ]);

    })->name('courses.edit');

    // UPDATE COURSE
    Route::put('/courses/{id}', function (Request $request, $id) {

        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $course->update($validated);

        return redirect('/courses/' . $course->id)
            ->with('success', 'Course updated successfully!');

    })->name('courses.update');

    // DELETE COURSE
    Route::delete('/courses/{id}', function ($id) {

        $course = Course::findOrFail($id);

        $course->delete();

        return redirect('/courses')
            ->with('success', 'Course deleted successfully!');

    })->name('courses.destroy');

});

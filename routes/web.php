
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {

    // Student routes
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    Route::resource('students', StudentController::class);

    // Course search
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Display courses
    Route::get('/courses', function () {
        $user = auth()->user();

        $courses = $user->is_admin
            ? Course::all()
            : $user->courses()->get();

        return view('course.list', ['courses' => $courses]);
    })->name('courses.index');

    // Create course form
    Route::get('/courses/create', function () {
        return view('course.create');
    })->name('courses.create');

    // Store course
    Route::post('/courses', function (Request $request) {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $course = auth()->user()->courses()->create($validated);

        return redirect('/courses')
            ->with('success', "Course {$course->name} created successfully!");

    })->name('courses.store');

    // Course detail
    Route::get('/courses/{id}', function ($id) {

        $user = auth()->user();

        $course = $user->is_admin
            ? Course::findOrFail($id)
            : $user->courses()->findOrFail($id);

        return view('course.detail', ['course' => $course]);

    })->name('courses.show');

    // Edit course form
    Route::get('/courses/{id}/edit', function ($id) {

        $user = auth()->user();

        $course = $user->is_admin
            ? Course::findOrFail($id)
            : $user->courses()->findOrFail($id);

        return view('course.edit', ['course' => $course]);

    })->name('courses.edit');

    // Update course
    Route::put('/courses/{id}', function (Request $request, $id) {

        $user = auth()->user();

        $course = $user->is_admin
            ? Course::findOrFail($id)
            : $user->courses()->findOrFail($id);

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

    // Delete course
    Route::delete('/courses/{id}', function ($id) {

        $user = auth()->user();

        $course = $user->is_admin
            ? Course::findOrFail($id)
            : $user->courses()->findOrFail($id);

        $course->delete();

        return redirect('/courses')
            ->with('success', 'Course deleted successfully!');

    })->name('courses.destroy');

});

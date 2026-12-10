<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Display courses
    public function index()
    {
        $user = auth()->user();

        $courses = $user->is_admin
            ? Course::all()
            : $user->courses()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    // Show create course form
    public function create()
    {
        return view('course.create');
    }

    // Store a new course
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    // Show a single course
    public function show(Course $course)
    {
        return view('course.detail', [
            'course' => $course,
        ]);
    }

    // Show edit course form
    public function edit(Course $course)
    {
        return view('course.edit', [
            'course' => $course,
        ]);
    }

    // Update a course
    public function update(Request $request, Course $course)
    {
        $course->update(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    // Delete a course
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    // Search courses by name (Workshop 5)
    public function search(Request $request)
    {
        $search = $request->input('search', '');

        $user = $request->user();

        $query = $user->is_admin
            ? Course::query()
            : $user->courses();

        $courses = $query
            ->where('name', 'LIKE', "%{$search}%")
            ->get();

        return response()->json($courses);
    }

    // Validation rules
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => [
                'required',
                Rule::in(['Easy', 'Medium', 'Hard']),
            ],
            'is_active' => 'boolean',
        ];
    }
}

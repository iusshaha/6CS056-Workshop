
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

    <div class="max-w-3xl mx-auto">

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Course Details
            </h1>

            <p class="text-gray-500 mt-2">
                View information about this course.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">

            <div class="divide-y divide-gray-100">

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">ID</span>
                    <span class="text-gray-800">{{ $course->id }}</span>
                </div>

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">Name</span>
                    <span class="text-gray-800">{{ $course->name }}</span>
                </div>

                <div class="py-4">
                    <p class="font-medium text-gray-600 mb-2">Description</p>
                    <p class="text-gray-800">{{ $course->description }}</p>
                </div>

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">Duration</span>
                    <span class="text-gray-800">{{ $course->duration }} weeks</span>
                </div>

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">Fee</span>
                    <span class="text-gray-800">{{ number_format($course->fee, 2) }}</span>
                </div>

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">Difficulty</span>
                    <span class="text-gray-800">{{ $course->difficulty }}</span>
                </div>

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">Active</span>

                    @if($course->is_active)
                        <span class="text-green-700 bg-green-50 px-3 py-1 rounded-full text-sm font-medium">
                            Yes
                        </span>
                    @else
                        <span class="text-red-700 bg-red-50 px-3 py-1 rounded-full text-sm font-medium">
                            No
                        </span>
                    @endif

                </div>

            </div>

            <div class="flex items-center gap-4 mt-6">

                <a href="{{ route('courses.edit', $course) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg transition">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                   class="text-gray-600 hover:text-gray-900 font-medium">
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

@endsection

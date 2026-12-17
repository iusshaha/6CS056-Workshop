
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

    <div class="max-w-2xl mx-auto">

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Edit Course
            </h1>

            <p class="text-gray-500 mt-2">
                Update the course information below.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">

            <form action="{{ route('courses.update', $course) }}" method="POST">

                @csrf

                @method('PUT')

                @include('course._form')

                <div class="flex items-center gap-3 mt-6">

                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg transition">
                        Update Course
                    </button>

                    <a href="{{ route('courses.show', $course) }}"
                       class="text-gray-600 hover:text-gray-900 font-medium">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

@endsection


@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

    <div class="max-w-3xl mx-auto">

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Edit Student
            </h1>

            <p class="text-gray-500 mt-2">
                Update the student's information.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <form action="{{ route('students.update', $student) }}" method="POST">

                @csrf

                @method('PUT')

                <x-students.form :student="$student" />

                <div class="flex items-center gap-4 mt-6">

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg transition"
                    >
                        Update Student
                    </button>

                    <a
                        href="{{ route('students.show', $student) }}"
                        class="text-gray-600 hover:text-gray-900 font-medium px-4 py-2.5 rounded-lg transition"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

@endsection

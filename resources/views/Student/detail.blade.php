
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

    <div class="max-w-3xl mx-auto">

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Student Details
            </h1>

            <p class="text-gray-500 mt-2">
                View the details of this student.
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            <div class="divide-y divide-gray-200">

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">ID</span>
                    <span class="text-gray-800">{{ $student->id }}</span>
                </div>

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">Name</span>
                    <span class="text-gray-800">{{ $student->name }}</span>
                </div>

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">Email</span>
                    <span class="text-gray-800 break-all">{{ $student->email }}</span>
                </div>

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">Phone</span>
                    <span class="text-gray-800">{{ $student->phone }}</span>
                </div>

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">Address</span>
                    <span class="text-gray-800 text-right">{{ $student->address }}</span>
                </div>

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">Date of Birth</span>
                    <span class="text-gray-800">
                        {{ $student->date_of_birth?->format('d M Y') }}
                    </span>
                </div>

                <div class="py-4 flex justify-between gap-4">
                    <span class="font-medium text-gray-600">Age</span>
                    <span class="text-gray-800">
                        {{ $student->age ?? 'Not available' }}
                    </span>
                </div>

            </div>

            <div class="flex flex-wrap items-center gap-4 mt-6">

                <a
                    href="{{ route('students.edit', $student) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg transition"
                >
                    Edit Student
                </a>

                <a
                    href="{{ route('students.index') }}"
                    class="text-gray-600 hover:text-gray-900 font-medium px-4 py-2.5 rounded-lg transition"
                >
                    Back to Students
                </a>

            </div>

        </div>

    </div>

@endsection

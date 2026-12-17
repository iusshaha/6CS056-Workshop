
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Courses
            </h1>

            <p class="text-gray-500 mt-2">
                Manage all training institute courses.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg transition text-center">
            + Create Course
        </a>

    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">

        <div class="mb-6">
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full sm:max-w-md px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left text-gray-600">

                <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">

                    @forelse($courses as $course)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3">{{ $course->id }}</td>

                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $course->name }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $course->duration }} weeks
                            </td>

                            <td class="px-4 py-3">
                                {{ number_format($course->fee, 2) }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-4 py-3">
                                @if($course->is_active)
                                    <span class="bg-green-50 text-green-700 px-3 py-1 rounded-full text-xs font-medium">
                                        Yes
                                    </span>
                                @else
                                    <span class="bg-red-50 text-red-700 px-3 py-1 rounded-full text-xs font-medium">
                                        No
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">

                                <a href="{{ route('courses.show', $course) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium mr-2">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                   class="text-indigo-600 hover:text-indigo-800 font-medium mr-2">
                                    Edit
                                </a>

                                <x-delete-form
                                    :action="route('courses.destroy', $course)"
                                />

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection

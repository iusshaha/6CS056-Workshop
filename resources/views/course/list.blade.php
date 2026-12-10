
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    {{-- Course Search --}}
    <div>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">

            @forelse($courses as $course)

                <tr>

                    <td>{{ $course->id }}</td>

                    <td>{{ $course->name }}</td>

                    <td>{{ $course->duration }} weeks</td>

                    <td>{{ number_format($course->fee, 2) }}</td>

                    <td>{{ $course->difficulty }}</td>

                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>

                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>

            @endforelse

        </tbody>

    </table>

@endsection

@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let debounceTimer;
    let controller;

    // Create a table row for each course
    function buildTableRow(course) {

        const row = document.createElement('tr');

        function addCell(value) {
            const cell = document.createElement('td');
            cell.textContent = value;
            row.appendChild(cell);
            return cell;
        }

        addCell(course.id);
        addCell(course.name);
        addCell(course.duration + ' weeks');
        addCell(Number(course.fee).toFixed(2));
        addCell(course.difficulty);
        addCell(course.is_active ? 'Yes' : 'No');

        const actions = addCell('');

        // View link
        const viewLink = document.createElement('a');
        viewLink.href = `/courses/${encodeURIComponent(course.id)}`;
        viewLink.textContent = 'View';
        actions.appendChild(viewLink);

        // Edit link
        const editLink = document.createElement('a');
        editLink.href = `/courses/${encodeURIComponent(course.id)}/edit`;
        editLink.textContent = 'Edit';
        actions.appendChild(editLink);

        // Delete form
        const deleteForm = document.createElement('form');
        deleteForm.method = 'POST';
        deleteForm.action = `/courses/${encodeURIComponent(course.id)}`;
        deleteForm.style.display = 'inline';

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = @json(csrf_token());

        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';

        const deleteButton = document.createElement('button');
        deleteButton.type = 'submit';
        deleteButton.textContent = 'Delete';

        deleteForm.appendChild(csrf);
        deleteForm.appendChild(method);
        deleteForm.appendChild(deleteButton);

        actions.appendChild(deleteForm);

        return row;
    }

    // Search courses using Fetch
    async function searchCourses(search) {

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        const params = new URLSearchParams({
            search: search
        });

        try {

            const response = await fetch(
                `/courses/search?${params.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                }
            );

            if (!response.ok) {
                throw new Error('Failed to search courses.');
            }

            const courses = await response.json();

            courseResults.innerHTML = '';

            if (courses.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');

                cell.colSpan = 7;
                cell.textContent = 'No courses found.';

                row.appendChild(cell);
                courseResults.appendChild(row);

                return;
            }

            courses.forEach(function (course) {
                courseResults.appendChild(buildTableRow(course));
            });

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            courseResults.innerHTML = '';

            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 7;
            cell.textContent = 'Unable to load courses. Please try again.';

            row.appendChild(cell);
            courseResults.appendChild(row);
        }
    }

    // Debounce search input
    searchInput.addEventListener('input', function () {

        clearTimeout(debounceTimer);

        const search = this.value;

        debounceTimer = setTimeout(function () {
            searchCourses(search);
        }, 300);

    });

});
</script>

@endsection

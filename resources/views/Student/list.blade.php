
@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    {{-- Student Search --}}
    <div>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>

    </table>

    {{-- Pagination --}}
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

    </div>

@endsection

@section('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const previousButton = document.querySelector('#student-previous');
    const nextButton = document.querySelector('#student-next');
    const pageLabel = document.querySelector('#student-page');

    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let searchTimeout;

    // Render student rows
    function renderStudents(data) {

        studentTableBody.innerHTML = '';

        if (data.students.length === 0) {

            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 5;
            cell.textContent = 'No students found.';

            row.appendChild(cell);
            studentTableBody.appendChild(row);

            return;
        }

        data.students.forEach(function (student) {

            const row = document.createElement('tr');

            function addCell(value) {
                const cell = document.createElement('td');
                cell.textContent = value ?? '';
                row.appendChild(cell);
                return cell;
            }

            addCell(student.id);
            addCell(student.name);
            addCell(student.email);
            addCell(student.phone);

            const actions = addCell('');

            const viewLink = document.createElement('a');
            viewLink.href = `/students/${encodeURIComponent(student.id)}`;
            viewLink.textContent = 'View';

            const editLink = document.createElement('a');
            editLink.href = `/students/${encodeURIComponent(student.id)}/edit`;
            editLink.textContent = 'Edit';

            actions.appendChild(viewLink);
            actions.appendChild(editLink);

            studentTableBody.appendChild(row);
        });
    }

    // Update pagination controls
    function updateStudentPagination(currentPage, lastPage) {

        previousButton.disabled = currentPage === 1;
        nextButton.disabled = currentPage >= lastPage;

        pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
    }

    // Fetch students
    async function loadStudents(page = 1) {

        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const params = new URLSearchParams({
            search: searchInput.value,
            page: page
        });

        try {

            const response = await fetch(
                `/students/data?${params.toString()}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: studentController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Failed to load students.');
            }

            const data = await response.json();

            renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            updateStudentPagination(
                currentStudentPage,
                lastStudentPage
            );

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            studentTableBody.innerHTML = '';

            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 5;
            cell.textContent = 'Unable to load students. Please try again.';

            row.appendChild(cell);
            studentTableBody.appendChild(row);
        }
    }

    // Search with debounce
    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(function () {
            loadStudents(1);
        }, 300);

    });

    // Next page
    nextButton.addEventListener('click', function () {

        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }

    });

    // Previous page
    previousButton.addEventListener('click', function () {

        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }

    });

    // Load first page when page opens
    loadStudents(1);

});
</script>

@endsection


@extends('layouts.app')

@section('title', 'Students')

@section('content')

    <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Students</h1>
            <p class="text-gray-500 mt-2">Manage all registered students.</p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg transition text-center">
            + Create Student
        </a>
    </div>

    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-200">

        <div class="mb-6">
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="w-full sm:max-w-md px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Responsive Table -->
        <div class="w-full overflow-x-auto rounded-lg border border-gray-200">
            <table class="min-w-[750px] w-full text-sm text-left text-gray-600">

                <thead class="bg-gray-50 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>

        <!-- Responsive Pagination -->
        <div id="student-pagination"
             class="flex flex-wrap items-center justify-between gap-3 mt-6">

            <button
                type="button"
                id="student-previous"
                disabled
                class="px-4 py-2 text-sm font-medium border border-gray-300 rounded-lg disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50 transition">
                Previous
            </button>

            <span id="student-page" class="text-sm text-gray-600 text-center">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                disabled
                class="px-4 py-2 text-sm font-medium border border-gray-300 rounded-lg disabled:opacity-40 disabled:cursor-not-allowed hover:bg-gray-50 transition">
                Next
            </button>

        </div>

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
            cell.className = 'px-4 py-6 text-center text-gray-500';

            row.appendChild(cell);
            studentTableBody.appendChild(row);

            return;
        }

        data.students.forEach(function (student) {

            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50 transition';

            function addCell(value) {
                const cell = document.createElement('td');
                cell.className = 'px-4 py-3';
                cell.textContent = value ?? '';
                row.appendChild(cell);
                return cell;
            }

            addCell(student.id);

            const nameCell = addCell(student.name);
            nameCell.className = 'px-4 py-3 font-medium text-gray-800';

            addCell(student.email);
            addCell(student.phone);

            const actions = addCell('');
            actions.className = 'px-4 py-3 whitespace-nowrap';

            const viewLink = document.createElement('a');
            viewLink.href = `/students/${encodeURIComponent(student.id)}`;
            viewLink.textContent = 'View';
            viewLink.className = 'text-blue-600 hover:text-blue-800 font-medium mr-3';

            const editLink = document.createElement('a');
            editLink.href = `/students/${encodeURIComponent(student.id)}/edit`;
            editLink.textContent = 'Edit';
            editLink.className = 'text-indigo-600 hover:text-indigo-800 font-medium';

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
            cell.className = 'px-4 py-6 text-center text-red-600';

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

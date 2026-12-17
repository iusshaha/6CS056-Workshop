
<nav class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">

        <a href="{{ url('/') }}"
           class="text-2xl font-bold text-blue-700">
            Training Institute
        </a>

        <div class="flex items-center gap-6">

            <a href="{{ route('students.index') }}"
               class="text-sm font-medium transition hover:text-blue-600 {{ request()->routeIs('students.*') ? 'text-blue-700 border-b-2 border-blue-700 pb-1' : 'text-gray-600' }}">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
               class="text-sm font-medium transition hover:text-blue-600 {{ request()->routeIs('courses.*') ? 'text-blue-700 border-b-2 border-blue-700 pb-1' : 'text-gray-600' }}">
                Courses
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                    Log Out
                </button>
            </form>

        </div>
    </div>
</nav>

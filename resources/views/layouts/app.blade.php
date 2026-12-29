<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glorious School MIS</title>

    {{-- Use Vite assets instead of CDN (if you've run npm run build) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Smooth transition for the sidebar */
        #sidebar { transition: width 0.3s ease; }
        .hide-text .nav-text { display: none; }
        .hide-text .nav-icon { margin-right: 0; }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased overflow-hidden">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-slate-900 text-white flex flex-col">
            <!-- Logo & Toggle -->
            <div class="p-6 flex justify-between items-center border-b border-slate-800">
                <span class="text-2xl font-bold text-cyan-400 nav-text">School MIS</span>
                <button onclick="toggleSidebar()" class="text-gray-400 hover:text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Navigation Links (Role-Based) -->
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">

                @auth
                    @php $role = Auth::user()->role; @endphp

                    {{-- ================= STUDENT LINKS ================= --}}
                    @if($role === 'student')
                        <a href="{{ route('student.dashboard') }}"
                           class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">🏠</span>
                            <span class="nav-text">Home</span>
                        </a>

                        <a href="{{ route('student.profile') }}"
                        class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">👤</span>
                            <span class="nav-text">Profile</span>
                        </a>

                        <a href="{{ route('student.fees') }}"
                           class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">💳</span>
                            <span class="nav-text">School Fees</span>
                        </a>

                        <a href="{{ route('student.assessments') }}"
                           class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">📝</span>
                            <span class="nav-text">Assessments</span>
                        </a>

                        <a href="{{ route('student.results') }}"
                           class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">🌐</span>
                            <span class="nav-text">Exam Results</span>
                        </a>

                        <a href="{{ route('student.slip') }}"
                           class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">📄</span>
                            <span class="nav-text">Result Slip</span>
                        </a>

                        <a href="{{ route('student.appeals') }}"
                           class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">📣</span>
                            <span class="nav-text">Grade Appeals</span>
                        </a>
                        <a href="{{ route('student.help') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">❓</span>
                            <span class="nav-text">Help &amp; Guide</span>
                        </a>
                    @endif

                    {{-- ================= TEACHER LINKS ================= --}}
                    @if($role === 'teacher')
                        <a href="{{ route('teacher.dashboard') }}"
                           class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">🏠</span>
                            <span class="nav-text">Dashboard</span>
                        </a>

                        <a href="{{ route('grades.create') }}"
                           class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">📝</span>
                            <span class="nav-text">Capture Marks</span>
                        </a>

                        <a href="{{ route('teacher.results') }}"
                           class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">📊</span>
                            <span class="nav-text">Class Results</span>
                        </a>

                        <a href="{{ route('teacher.students') }}"
                           class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">👤</span>
                            <span class="nav-text">My Students</span>
                        </a>

                        <a href="{{ route('teacher.review') }}"
                           class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">✅</span>
                            <span class="nav-text">Review &amp; Submit Marks</span>
                        </a>
                        <a href="{{ route('teacher.help') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">❓</span>
                            <span class="nav-text">Help &amp; Guide</span>
                        </a>
                    @endif

                    {{-- ================= ADMIN LINKS ================= --}}
                    @if(in_array($role, ['head_teacher', 'deputy', 'hod', 'senate']))
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">🏠</span>
                            <span class="nav-text">Admin Dashboard</span>
                        </a>

                        <a href="{{ route('admin.students') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">🎓</span>
                            <span class="nav-text">Manage Students</span>
                        </a>

                        <a href="{{ route('admin.teachers') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">👨‍🏫</span>
                            <span class="nav-text">Manage Teachers</span>
                        </a>

                        <a href="{{ route('admin.subjects') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">📚</span>
                            <span class="nav-text">Manage Subjects</span>
                        </a>

                        <a href="{{ route('admin.results') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">✅</span>
                            <span class="nav-text">Approve Results</span>
                        </a>
                        <a href="{{ route('admin.analytics') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">📈</span>
                            <span class="nav-text">Analytics</span>
                        </a>
                        <a href="{{ route('admin.help') }}" class="flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                            <span class="nav-icon mr-3">❓</span>
                            <span class="nav-text">Help &amp; Guide</span>
                        </a>
                    @endif
                @endauth

            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col w-full">
            <!-- Top Navbar -->
            <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">@yield('title')</h2>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600 font-medium">
                        {{ Auth::user()->name }} ({{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 font-bold text-sm">Logout</button>
                    </form>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hide-text');
            if (sidebar.classList.contains('hide-text')) {
                sidebar.classList.remove('w-64');
                sidebar.classList.add('w-20');
            } else {
                sidebar.classList.remove('w-20');
                sidebar.classList.add('w-64');
            }
        }
    </script>
</body>
</html>
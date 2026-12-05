
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CAAC Dashboard')</title>

    @vite(['resources/js/app.js'])
    @vite(['resources/css/app.css'])

    @stack('styles')

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    @stack('styles')
</head>

<body>

    {{-- TOP NAVBAR --}}
    <nav class="top-navbar">

        <button class="sidebar-toggle" id="sidebarToggle" type="button"
                aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>

        <h5 class="fw-bold mb-0">
            CAAC SYSTEM
        </h5>

        <div class="ms-auto d-flex align-items-center">

            <span class="user-welcome me-3">
                Welcome, {{ Auth::user()->username }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>

        </div>

    </nav>

    {{-- SIDEBAR OVERLAY --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-menu">

            <div class="menu-label">
                Main Menu
            </div>

            {{-- Dashboard --}}
            @if (Auth::check() && Auth::user()->role_id == 7)

                {{-- Treasurer Dashboard --}}
                <a href="{{ route('treasurer.dashboard') }}"
                class="nav-link {{ request()->routeIs('treasurer.dashboard') ? 'active' : '' }}"
                title="Treasurer Dashboard">

                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>

                </a>

            @elseif (Auth::check() && Auth::user()->role_id == 8)

                {{-- Training Committee Dashboard --}}
                <a href="{{ route('trainingCommittee.dashboard') }}"
                class="nav-link {{ request()->routeIs('trainingCommittee.dashboard') ? 'active' : '' }}"
                title="Training Committee Dashboard">

                        <i class="bi bi-calendar2-week"></i>
                        <span>Dashboard</span>

                </a>

            @else

                {{-- Training Committee Dashboard --}}

                {{-- Regular Dashboard --}}
                <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                title="Dashboard">

                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>

                </a>

            @endif

            {{-- ADMINISTRATOR MENUS --}}
            @if (Auth::check() && in_array(Auth::user()->role_id, [6, 4, 3]))

                <div class="menu-label mt-3">
                    Administration
                </div>

                {{-- User Management --}}
                <a href="{{ route('admin.users.index') }}"
                class="nav-link {{ request()->routeIs('admin.users.index') ? 'active' : '' }}"
                title="User Management">

                    <i class="bi bi-people"></i>
                    <span>User Management</span>

                </a>

                {{-- Registration Management --}}
                <a href="{{ route('admin.users.registration-management') }}"
                class="nav-link {{ request()->routeIs('admin.users.registration-management') ? 'active' : '' }}"
                title="Registration Management">

                    <i class="bi bi-person-lines-fill"></i>
                    <span>Registration Management</span>

                </a>

            {{-- NORMAL USER SIDEBAR --}}
            @elseif (Auth::check() && in_array(Auth::user()->role_id, [1, 2]))

                <div class="menu-label mt-3">
                    Learning
                </div>

                {{-- COURSES --}}
                <div class="sidebar-dropdown">

                    <a href="javascript:void(0)"
                    class="nav-link courses-toggle"
                    id="coursesToggle">

                        <span class="course-label">
                            <i class="bi bi-book"></i>
                            <span>Courses</span>
                        </span>

                        <i class="bi bi-chevron-down dropdown-arrow"></i>

                    </a>

                    <div class="submenu" id="coursesSubmenu">

                        {{-- Mandatory --}}
                        <a href="{{ route('user.courses.mandatory-course') }}"
                        class="nav-link {{ request()->routeIs('user.courses.mandatory-course') ? 'active' : '' }}">

                            <i class="bi bi-bookmark-check"></i>
                            <span>Mandatory</span>

                        </a>

                        {{-- Non-Mandatory --}}
                        <a href="{{ route('user.courses.non-mandatory-course') }}"
                        class="nav-link {{ request()->routeIs('user.courses.non-mandatory-course') ? 'active' : '' }}">

                            <i class="bi bi-bookmark"></i>
                            <span>Non-Mandatory</span>

                        </a>

                    </div>

                </div>

                {{-- MY PROFILE --}}
                <a href=""
                class="nav-link">

                    <i class="bi bi-person-circle"></i>
                    <span>My Profile</span>

                </a>

            @endif

            @if (Auth::check() && in_array(Auth::user()->role_id, [6, 8]))
            {{-- Course Management --}}
                <a href="{{ route('admin.courses.course-management') }}"
                class="nav-link {{ request()->routeIs('admin.courses.course-management') ? 'active' : '' }}"
                title="Course Management">

                    <i class="bi bi-book"></i>
                    <span>Course Management</span>

                </a>
            @endif

            @if (Auth::check() && in_array(Auth::user()->role_id, [6, 7]))

            {{-- List of Payments --}}
                <a href="{{ route('treasurer.list-of-payment') }}"
                class="nav-link {{ request()->routeIs('treasurer.list-of-payment') ? 'active' : '' }}"
                title="Treasurer Dashboard">

                    <i class="bi bi-speedometer2"></i>
                    <span>List of Payments</span>

                </a>

            @endif

            @if(Auth::check() && in_array(Auth::user()->role_id, [6, 8]))

                <a href="{{ route('trainingCommittee.list-verified-enrollments') }}"
                class="nav-link {{ request()->routeIs('trainingCommittee.list-verified-enrollments') ? 'active' : '' }}"
                title="List of Verified Enrollments">

                    <i class="bi bi-people me-2"></i>
                    <span>Verified Enrollments</span>

                </a>

            @endif

        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <main class="main-content">

        @yield('content')

        {{-- FOOTER --}}
        <footer class="text-center py-4 mt-4">
            <p class="text-muted small mb-0">
                CAAC Management System &copy; {{ date('Y') }}
            </p>
        </footer>

    </main>

    @stack('scripts')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

    <script>
       
document.addEventListener('DOMContentLoaded', function () {

    // SIDEBAR TOGGLE
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {

            if (window.innerWidth <= 768) {
                document.body.classList.toggle('mobile-sidebar-open');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
            }

        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function () {
            document.body.classList.remove('mobile-sidebar-open');
        });
    }

    // CLOSE MOBILE SIDEBAR
    document.querySelectorAll('.sidebar .nav-link:not(.courses-toggle)')
        .forEach(link => {
            link.addEventListener('click', function () {
                document.body.classList.remove('mobile-sidebar-open');
            });
        });

    // COURSES SUBMENU
    const coursesToggle = document.getElementById('coursesToggle');
    const coursesSubmenu = document.getElementById('coursesSubmenu');

    if (coursesToggle && coursesSubmenu) {

        // Automatically open on Mandatory or Non-Mandatory pages
        if (coursesSubmenu.querySelector('.nav-link.active')) {
            coursesSubmenu.classList.add('show');
            coursesToggle.classList.add('open');
        }

        coursesToggle.addEventListener('click', function (e) {

            e.preventDefault();

            if (document.body.classList.contains('sidebar-collapsed')) {
                return;
            }

            coursesSubmenu.classList.toggle('show');
            coursesToggle.classList.toggle('open');

        });

    }

});

    </script>

</body>
</html>
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <!-- Profile Section -->
        <li class="nav-item nav-profile">
            <a href="{{ route('professor.edit', Auth::user()->id) }}" class="nav-link d-flex align-items-center">
                <div class="nav-profile-image me-2">
                    <div class="rounded-circle d-flex justify-content-center align-items-center"
                         style="width: 50px; height: 50px; color: white; font-weight: bold; background-color: #D689FF;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="login-status online"></span>
                </div>
                <div class="nav-profile-text">
                    <span class="fw-bold">{{ Auth::user()->name }}</span>
                    <p class="text-muted small">Admin</p>
                </div>
            </a>
        </li>

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('user.home') }}">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>

        <!-- Admin Only Sections -->
        @role('admin')
        <!-- Manage Students -->
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#manageStudents" aria-expanded="false" aria-controls="manageStudents">
                <span class="menu-title">Manage Students</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-account-multiple menu-icon"></i>
            </a>
            <div class="collapse" id="manageStudents">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('student.create') }}">Create Student</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('student.index') }}">Student Details</a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- Manage Professors -->
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#manageProfessors" aria-expanded="false" aria-controls="manageProfessors">
                <span class="menu-title">Manage Professors</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-account-multiple menu-icon"></i>
            </a>
            <div class="collapse" id="manageProfessors">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('professor.create') }}">Create Professor</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('professor.index') }}">Professor Details</a>
                    </li>
                </ul>
            </div>
        </li>
        @endrole

        <!-- Manage Modules -->
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#manageModules" aria-expanded="false" aria-controls="manageModules">
                <span class="menu-title">Manage Modules</span>
                <i class="menu-arrow"></i>
                <i class="mdi mdi-book menu-icon"></i>
            </a>
            <div class="collapse" id="manageModules">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('module.create') }}">Create Module</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('module.index') }}">Module Details</a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- Manage Applications -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('request.index') }}">
                <span class="menu-title">Manage Applications</span>
                <i class="mdi mdi-clipboard-text menu-icon"></i> <!-- Icon added -->
            </a>
        </li>

        <!-- Follow Progression -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('index.progress') }}">
                <span class="menu-title">Follow Progression</span>
                <i class="mdi mdi-chart-line menu-icon"></i>
            </a>
        </li>

        <!-- Logout -->
        <li class="nav-item">
            <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <span class="menu-title">Sign out</span>
                <i class="mdi mdi-logout menu-icon"></i>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
    </ul>
</nav>

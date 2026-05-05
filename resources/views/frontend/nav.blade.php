<!-- Load Alpine.js for dropdown functionality -->
<script src="https://unpkg.com/alpinejs" defer></script>

<header id="header" class="header d-flex align-items-center sticky-top" x-data="{ open: false }">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">
         
        <a href="{{ route('user.home') }}" class="logo d-flex align-items-center me-auto">
                    <img src="{{asset ('template2/assets/images/logo-mini.svg')}}" alt="logo" />

            <h1 class="sitename">Learnify</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul class="d-flex align-items-center gap-3 m-0">
                <li><a href="{{route ('user.home')}}">Home</a></li>
                <li><a href="{{route ('student.modules')}}">My Modules</a></li>
                <li><a href="{{route ('student.progress')}}">Progress</a></li>
                <li><a href="{{route ('student.application')}}">Applications</a></li>
        
                <!-- Avatar div (click to open dropdown) -->
                <li class="position-relative" @click="open = !open" @click.outside="open = false" style="cursor: pointer;">
                    <div class="rounded-circle d-flex justify-content-center align-items-center"
     style="width: 50px; height: 50px; color: white; font-weight: bold; background-color: #D689FF;">
    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
</div>

                    <!-- Dropdown Menu -->
                    <div x-show="open"
                         x-transition
                         class="position-absolute bg-white shadow rounded mt-2"
                         style="right: 0; width: 150px; z-index: 1000;">
                        <a href="{{ route('profile.edit') }}" class="d-block px-3 py-2 text-dark text-decoration-none hover:bg-light">
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-100 text-start px-3 py-2 border-0 bg-transparent text-dark hover:bg-light">
                                Log Out
                            </button>
                        </form>
                    </div>
                </li>
            </ul>

            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
    </div>
</header>

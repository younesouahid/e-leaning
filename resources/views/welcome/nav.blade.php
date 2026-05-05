<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="{{route ('welcome.home')}}" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <img src="template2/assets/images/logo-mini.svg" alt="logo" />
        <h1 class="sitename">Learnify</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{route ('welcome.home')}}">Home<br></a></li>
          <li><a href="{{route ('welcome.about')}}">About</a></li>
          <li><a href="{{route ('welcome.contact')}}">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
      @guest
      <a class="btn-getstarted" href="{{route ('login')}}">Log in</a>
      <a class="btn-getstarted" href="{{route ('register')}}">Sign Up</a>
      @endguest
      
      @auth
        @role('admin')
        <a class="btn-getstarted" href="{{route ('user.home')}}">Dashboard</a>
        @else
        <a class="btn-getstarted" href="{{route ('user.home')}}">Home</a>
        @endrole
      @endauth
    </div>
  </header>
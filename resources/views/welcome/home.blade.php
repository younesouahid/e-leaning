@extends('welcome.master')

@section('content')
<main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <img src="assets/img/hero-bg.jpg" alt="" data-aos="fade-in">

      <div class="container">
        <h2 data-aos="fade-up" data-aos-delay="100">Learning Today,<br>Leading Tomorrow</h2>
        <p data-aos="fade-up" data-aos-delay="200">We are team of talented designers making websites with Bootstrap</p>
        @guest
        <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
          <a href="{{route ('login')}}" class="btn-get-started m-3">Log in</a>
          <a href="{{route ('register')}}" class="btn-get-started m-3">Sign Up</a>
        </div>
        @endguest
        @auth
        <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
            @role('admin')
            <a href="{{route ('user.home')}}" class="btn-get-started m-3">Dashboard</a>
            @else
            <a href="{{route ('user.home')}}" class="btn-get-started m-3">Home</a>
            @endrole
        </div>
        @endauth
      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row gy-4">

  <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
    <img src="assets/img/about.jpg" class="img-fluid" alt="E-learning illustration">
  </div>

  <div class="col-lg-6 order-2 order-lg-1 content" data-aos="fade-up" data-aos-delay="200">
    <h3>Empowering Learning Through Our E-Learning Platform</h3>
    <p class="fst-italic">
      Our platform connects students and teachers in an interactive online environment, making learning accessible anytime, anywhere.
    </p>
    <ul>
      <li><i class="bi bi-check-circle"></i> 
        <span>Access a wide range of courses, videos, and interactive quizzes tailored to your field of study.</span>
      </li>
      <li><i class="bi bi-check-circle"></i> 
        <span>Track your progress and receive instant feedback on quizzes and assignments.</span>
      </li>
      <li><i class="bi bi-check-circle"></i> 
        <span>Engage with teachers and peers through discussion boards, comments, and real-time Q&A sessions.</span>
      </li>
    </ul>
  </div>

</div>


      </div>

    </section><!-- /About Section -->

   

    <!-- Why Us Section -->
    <section id="why-us" class="section why-us">

  <div class="container">

    <div class="row gy-4">

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="why-box">
          <h3>Why Choose Our E-Learning Platform?</h3>
          <p>
            We provide an engaging and interactive learning experience designed to help students, professionals, 
            and lifelong learners achieve their goals. Our platform combines flexibility, expert-led content, and 
            powerful tools to make online education accessible and effective for everyone.
          </p>
        </div>
      </div><!-- End Why Box -->

      <div class="col-lg-8 d-flex align-items-stretch">
        <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">

          <div class="col-xl-4">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-clipboard-data"></i>
              <h4>Track Your Learning Progress</h4>
              <p>Monitor completed courses, quiz scores, and certificates in your personal dashboard.</p>
            </div>
          </div><!-- End Icon Box -->

          <div class="col-xl-4" data-aos="fade-up" data-aos-delay="300">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-gem"></i>
              <h4>Expert-Led Content</h4>
              <p>Learn from experienced instructors and subject-matter experts in every field.</p>
            </div>
          </div><!-- End Icon Box -->

          <div class="col-xl-4" data-aos="fade-up" data-aos-delay="400">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-inboxes"></i>
              <h4>Interactive Course Materials</h4>
              <p>Access videos, downloadable files, assignments, and quizzes for a complete learning experience.</p>
            </div>
          </div><!-- End Icon Box -->

        </div>
      </div>

    </div>

  </div>

</section>
<!-- /Why Us Section -->    
</main>
@endsection

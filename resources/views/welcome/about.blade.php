@extends('welcome.master')

@section('content')
<main class="main">

    <!-- Page Title -->
   <div class="page-title" data-aos="fade">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1>About Us<br></h1>
          <p class="mb-0">
            We are an innovative E-learning platform dedicated to providing accessible, high-quality online education 
            for students, professionals, and lifelong learners. Our mission is to empower you with the skills and knowledge 
            you need to succeed, offering flexible learning opportunities anytime, anywhere. With expert instructors, 
            interactive courses, and real-world projects, we make learning engaging and effective for everyone.
          </p>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{route ('welcome.home')}}">Home</a></li>
        <li class="current">About Us<br></li>
      </ol>
    </div>
  </nav>
</div>
<!-- End Page Title -->

    <!-- About Us Section -->
    <section id="about-us" class="section about-us">

      <div class="container">

  <div class="row gy-4">

    <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
      <img src="assets/img/about-2.jpg" class="img-fluid" alt="E-learning illustration">
    </div>

    <div class="col-lg-6 order-2 order-lg-1 content" data-aos="fade-up" data-aos-delay="200">
      <h3>Empowering Learning Anytime, Anywhere</h3>
      <p class="fst-italic">
        Our E-learning platform is designed to make education flexible, engaging, and accessible for all learners, 
        whether you are a student, a professional, or a lifelong knowledge seeker.
      </p>
      <ul>
        <li><i class="bi bi-check-circle"></i> <span>Access a wide range of courses across multiple fields and skill levels.</span></li>
        <li><i class="bi bi-check-circle"></i> <span>Learn from expert instructors with real-world industry experience.</span></li>
        <li><i class="bi bi-check-circle"></i> <span>Enjoy interactive lessons, quizzes, and projects that bring concepts to life.</span></li>
      </ul>
    </div>

  </div>

</div>


    </section><!-- /About Us Section -->

    
  </main>

@endsection
@extends('frontend.master')

@section('content')
<style>
  :root {
    --default-font: "Open Sans", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
    --nav-font: "Poppins", sans-serif;

    --background-color: #ffffff;
    --default-color: #444444;
    --heading-color: #37423b;
    --accent-color: #D689FF;
    --surface-color: #ffffff;
    --contrast-color: #ffffff;
  }

  body {
    margin: 0;
    font-family: var(--default-font);
    background-color: var(--background-color);
    color: var(--default-color);
  }

  .container-flex {
    display: flex;
    min-height: 100vh; /* allows content to grow beyond viewport */
}
  /* Sidebar styles */
  .sidebar {
    width: 280px;
    height: 100vh;
    overflow-y: auto;
    background-color: var(--surface-color);
    border-right: 1px solid #e0e0e0;
    padding: 1rem 0;
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.04);
  }

  .sidebar h5 {
    font-weight: 600;
    color: var(--heading-color);
    padding: 0.8rem 1.5rem;
    cursor: pointer;
    user-select: none;
    font-size: 1rem;
    letter-spacing: 0.5px;
    position: relative;
    transition: background-color 0.3s ease;
  }

  .sidebar h5:hover {
    background-color: rgba(214, 137, 255, 0.1);
  }

  .sidebar h5::after {
    content: "▸";
    position: absolute;
    right: 1.5rem;
    transition: transform 0.3s ease;
  }

  .sidebar h5.active::after {
    transform: rotate(90deg);
  }

  .course-list {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease, opacity 0.4s ease;
    opacity: 0;
    padding-left: 0.5rem;
  }

  .course-list.show {
    max-height: 500px;
    opacity: 1;
  }

  .sidebar a {
    display: block;
    padding: 0.6rem 1.5rem;
    margin: 0.3rem 1rem;
    border-radius: 6px;
    font-family: var(--nav-font);
    font-size: 0.95rem;
    color: var(--default-color);
    background-color: transparent;
    transition: background-color 0.3s, color 0.3s, transform 0.2s;
  }

  .sidebar a:hover {
    background-color: var(--accent-color);
    color: var(--contrast-color);
    transform: translateX(5px);
  }

  .sidebar a.active {
    background-color: var(--accent-color);
    color: var(--contrast-color);
    font-weight: 600;
  }

  /* Main content */
  .main-content {
    flex-grow: 1;
    min-height: 100vh; /* content can scroll if taller than viewport */
    overflow-y: auto;  /* allow scrolling */
}

  iframe {
    width: 100%;
    height: 100%;
    border: none;
  }
</style>

<div class="container-flex">
  <nav class="sidebar">
    @foreach($courses->sortBy('id') as $course)
      <h5 class="toggleCourses">{{$course->title}}</h5>
      <div class="course-list">
        @foreach($course->courseMaterials->sortBy('id') as $lesson)
          <a href="{{route('course.lesson', ['module_id' => $lesson->course->module->id, 'lesson_id' => $lesson->id])}}">Video: {{$lesson->title}}</a>
        @endforeach
        @foreach($course->quizzes->sortBy('id') as $quiz)
          <a href="{{route('course.quiz', ['module_id' => $quiz->course->module->id, 'quiz_id' => $quiz->id])}}">Quiz: {{$quiz->title}}</a>
        @endforeach
      </div>
    @endforeach
  </nav>

  <div class="main-content">
     @yield('content2')
  </div>
</div>

<script>
  // Loop through all h5 toggle buttons
  document.querySelectorAll(".toggleCourses").forEach(function(toggleBtn) {
    toggleBtn.addEventListener("click", function () {
      const courseList = this.nextElementSibling;
      courseList.classList.toggle("show");
      this.classList.toggle("active");
    });
  });

  // Highlight active lesson link
  document.querySelectorAll(".course-list a").forEach(function(link) {
    link.addEventListener("click", function () {
      document.querySelectorAll(".course-list a").forEach(function(l) {
        l.classList.remove("active");
      });
      this.classList.add("active");
    });
  });
</script>
@endsection

@extends('frontend.master')

@section('content')

<style>

  .a-hover{
    background-color: #D689FF;
    border: none
  }
  .a-hover:hover{
    background-color: #CC82F3
  }
  .imagee{
    width: 900px;
    height: 500px;
  }
</style>
 <main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Course Details</h1>
              <p class="mb-0">Explore the essentials of this course and gain practical knowledge. Our lessons are designed to help you understand key concepts, build skills, and apply them effectively. Join us to advance your expertise and achieve your learning goals.</p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="{{route('user.home')}}">Home</a></li>
            <li class="current">Course Details</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Courses Course Details Section -->
    <section id="courses-course-details" class="courses-course-details section">

      <div class="container" data-aos="fade-up">

        <div class="row">
          <div class="col-lg-8">
<img src="{{ asset('storage/' . $module->image) }}" class="img-fluid imagee" alt="">
           
          </div>
          <div class="col-lg-4">

@if($hasApplied)
    @if($status == 'pending')
        <button style="background:none; color: #626262; border:none" class="btn btn-secondary mt-3 mb-3" disabled>
            You have applied for this module
        </button>
    @else
        <button class="btn btn-secondary mt-3 mb-3" disabled style="background:none; color: #77ba87; border:none">
            You have been accepted in this module !!  
        </button>
    @endif
@else
    <button type="button" class="btn btn-primary mt-3 mb-3 a-hover" id="applyBtn" data-module-id="{{ $module->id }}">
        Apply
    </button>
@endif

            <div class="course-info d-flex justify-content-between align-items-center">
              <h5>Trainer</h5>
              <p><a href="#">{{$module->professor->name}}</a></p>
            </div>

            <div class="course-info d-flex justify-content-between align-items-center">
              <h5>Course Fee</h5>
              <p>{{$module->price}} (MAD)</p>
            </div>

             <h3>{{$module->name}}</h3>
            <p>
              {{$module->description}}
            </p>

          </div>
        </div>

      </div>

    </section><!-- /Courses Course Details Section -->

   

  </main>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $('#applyBtn').on('click', function () {
        let moduleId = $(this).data('module-id');
        let button = $(this);

        $.ajax({
            url: "{{ route('store.request') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                module_id: moduleId
            },
            beforeSend: function () {
                button.prop('disabled', true).text('Applying...');
            },
            success: function (response) {
                // Change button style/text after success
                button.removeClass('btn-primary a-hover')
                      .addClass('btn-secondary')
                      .text('You have applied for this module')
                      .prop('disabled', true);
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                button.prop('disabled', false).text('Apply'); // Reset if failed
                alert('Something went wrong, please try again.');
            }
        });
    });
});
</script>
@endsection
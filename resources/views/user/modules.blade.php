@extends('frontend.master')

@section('content')
<style>
   .imagee{
    width: 1080px;
    height: 220px;
  }

  /* Page header */
  .page-header {
      background-color: #D689FF;
      color: #fff;
      padding: 20px 0;
      text-align: center;
      font-size: 1.8rem;
      font-weight: bold;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      margin-bottom: 30px;
      border-radius: 0 0 15px 15px;
  }

  .no-modules {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      min-height: 300px; /* adjust or use 100vh if you want full page center */
      background: #f9f9f9;
      border-radius: 12px;
      padding: 40px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }

  .no-modules h1 {
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 10px;
      color: #333;
  }

  .no-modules p {
      font-size: 18px;
      color: #666;
  }

  .pagination {
        margin-top: 20px;
    }

    /* Pagination links */
    .pagination .page-link {
        color: #D689FF;
        border-radius: 8px;
        margin: 0 3px;
        border: 1px solid #D689FF;
        transition: all 0.3s ease;
    }

    /* Hover effect */
    .pagination .page-link:hover {
        background-color: #D689FF;
        color: #fff;
    }

    /* Active page */
    .pagination .active .page-link {
        background-color: #D689FF;
        border-color: #D689FF;
        color: #fff;
        font-weight: bold;
    }

    /* Disabled (Previous/Next when not available) */
    .pagination .disabled .page-link {
        color: #ccc;
        border-color: #ddd;
    }
</style>

<!-- Page Header -->
<div class="page-header">
    My Modules
</div>

<section id="courses" class="courses section">
<div class="container">
    <div class="row">
        @if($module_requests->isNotEmpty())
            @foreach($module_requests as $request)
                @php
                   $module = $request->module;
                @endphp
                <div class="col-lg-4 col-md-6 d-flex align-items-stretch mb-3" data-aos="zoom-in" data-aos-delay="100">
                    <div class="course-item">
                        <img src="{{ asset('storage/' . $module->image) }}" class="img-fluid imagee" alt="">
                        <div class="course-content">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <a href="{{route('module.courses', $module->id)}}"><p class="category">Start Watching</p></a>
                            </div>

                            <h3><a href="{{route('module.info', $module->id)}}">{{$module->name}}</a></h3>
                            <p class="description">{{$module->description}}</p>
                            <div class="trainer d-flex justify-content-between align-items-center">
                                <div class="trainer-profile d-flex align-items-center">
<div class="rounded-circle d-flex justify-content-center align-items-center"
     style="width: 50px; height: 50px; color: white; font-weight: bold; background-color: #D689FF;">
    {{ strtoupper(substr($module->professor->name, 0, 1)) }}
</div>                                    <a href="" class="trainer-link">{{$module->professor->name}}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> <!-- End Course Item--> 
            @endforeach

             <div class="d-flex justify-content-center mt-4">
    {{ $module_requests->links('pagination::bootstrap-5') }}
</div>

        @else
            <div class="col-12">
                <div class="no-modules">
                    <h1>You haven't any module yet</h1>
                    <p>Please apply for our modules</p>
                </div>
            </div>
        @endif
    </div>
</div>
</section>
@endsection


@extends(auth()->user()->hasRole('student') ? 'frontend.master' : 'frontend2.master')
@role('student')
@section('content')
<style>
  .imagee{
    width: 1080px;
    height: 220px;
  }

  
    /* Pagination container */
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
 <section id="courses" class="courses section">
       <div class="container mt-4">
  <div class="row">
    <div class="col-12 d-flex justify-content-end mb-4">
    <form class="d-flex" method="GET" action="{{ route('user.home') }}">
        <div class="input-group" style="width: 300px;">
            <input 
                type="search" 
                name="search" 
                class="form-control" 
                placeholder="Search modules..." 
                aria-label="Search"
                value="{{ request('search') }}"
                style="border-top-left-radius: 25px; border-bottom-left-radius: 25px; border: 1px solid #D689FF;"
            >
            <button 
                class="btn" 
                type="submit" 
                style="background-color: #D689FF; color: white; border-top-right-radius: 25px; border-bottom-right-radius: 25px; border: none;">
                Search
            </button>
        </div>
    </form>
</div>

  </div>
</div>
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Welcome</h2>
        <p>Welcome to our Modules</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row">
    @forelse($modules as $module)
        <div class="col-lg-4 col-md-6 d-flex align-items-stretch mb-3" data-aos="zoom-in" data-aos-delay="100">
            <div class="course-item">
                <img src="{{ asset('storage/' . $module->image) }}" class="img-fluid imagee" alt="">
                <div class="course-content">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <p class="category">{{$module->category}}</p>
                        <p class="price">{{$module->price}} MAD</p>
                    </div>

                    <h3><a href="{{route('module.info', $module->id)}}">{{$module->name}}</a></h3>
                    <p class="description">{{$module->description}}</p>
                    <div class="trainer d-flex justify-content-between align-items-center">
                        <div class="trainer-profile d-flex align-items-center">
                            <div class="rounded-circle d-flex justify-content-center align-items-center"
                                style="width: 50px; height: 50px; color: white; font-weight: bold; background-color: #D689FF;">
                                {{ strtoupper(substr($module->professor->name, 0, 1)) }}
                            </div>
                            <a href="" class="trainer-link">{{$module->professor->name}}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center mt-4">
            <p style="font-size: 18px; color: #D689FF;">No modules found for your search.</p>
        </div>
    @endforelse
</div>

        
        <div class="d-flex justify-content-center mt-4">
    {{ $modules->links('pagination::bootstrap-5') }}
</div>

      </div>

    </section><!-- /Courses Section -->
@endsection
@endrole

@hasanyrole('admin|professor')
@section('content')
<div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-home"></i>
                </span> Dashboard
              </h3>
              <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                  <li class="breadcrumb-item active" aria-current="page">
                    <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                  </li>
                </ul>
              </nav>
            </div>
            <div class="row">
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-danger card-img-holder text-white">
                  <div class="card-body">
                    <h4 class="font-weight-normal mb-3">Students <i class="mdi mdi-chart-line mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-5">{{$count_students}}</h2>
                    
                  </div>
                </div>
              </div>
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-info card-img-holder text-white">
                  <div class="card-body">
                    <h4 class="font-weight-normal mb-3">Modules<i class="mdi mdi-bookmark-outline mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-5">{{$count_modules}}</h2>
                  </div>
                </div>
              </div>
              <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-success card-img-holder text-white">
                  <div class="card-body">
                    <h4 class="font-weight-normal mb-3">Professors<i class="mdi mdi-diamond mdi-24px float-end"></i>
                    </h4>
                    <h2 class="mb-5">{{$count_professors}}</h2>
                  </div>
                </div>
              </div>
            </div>
           
            <div class="row">
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Latest Created Modules</h4>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Module Name</th>
                                <th>Professor</th>
                                <th>Creation Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($modules2 as $module)
                                <tr>
                                    <td>{{ $module->name }}</td>
                                    <td>{{ $module->professor->name ?? 'Unknown' }}</td>
                                    <td>{{ $module->created_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


          </div>
@endsection
@endhasanyrole
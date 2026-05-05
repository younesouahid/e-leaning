@extends('frontend2.master')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
  /* Modules container */
  .modules {
    display: flex;
    align-items: center;
    height: 115px;
    margin: 10px auto;
    border-radius: 20px;
    padding: 15px 20px;
    background-color: #fff;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    width: 1200px;
    gap: 20px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
  }

  .modules:hover {
    transform: scale(1.01);
  }

  .modules img {
    width: 180px;
    height: 90px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgb(0 0 0 / 0.15);
    flex-shrink: 0;
  }

  .modules .info {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 4px;
  }

  .modules .info h2 {
    font-weight: 600;
    font-size: 1.4rem;
    margin: 0;
    color: #333;
  }

  .modules .info h5 {
    font-weight: 400;
    font-size: 1rem;
    color: #666;
    margin: 0;
  }

  /* Buttons container */
  .modules .buttons {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }

  /* Add / Edit / Delete Buttons */
  .modules .buttons a,
  .modules .buttons form button {
    display: flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
    color: white;
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 8px;
    transition: all 0.2s ease;
    font-size: 0.9rem;
    border: 1px solid transparent;
    cursor: pointer;
    font-family: inherit;
  }

  /* Add Lesson / Add Course */
  .modules .buttons a.add-course {
    background-color: #C0C0C0; /* purple */
  }
  .modules .buttons a.add-course:hover {
    background-color: #708090;
  }

  /* Edit button */
  .modules .buttons a.edit {
    background-color: #F4A261; /* amber */
  }
  .modules .buttons a.edit:hover {
    background-color: #E76F51; /* burnt orange */
  }

  /* Delete button */
  .modules .buttons form button.delete {
    background-color: #FF6F91; /* pink */
  }
  .modules .buttons form button.delete:hover {
    background-color: #E94E77; /* strong pink-red */
  }

  /* FontAwesome icons for buttons */
  .modules .buttons a.add-course::before { content: "\f067"; font-family: "FontAwesome"; margin-right: 6px; }
  .modules .buttons a.edit::before { content: "\f044"; font-family: "FontAwesome"; margin-right: 6px; }
  .modules .buttons form button.delete::before { content: "\f1f8"; font-family: "FontAwesome"; margin-right: 6px; }

  /* Modal styling */
  .modal-content {
    border-radius: 12px;
    border: none;
  }
  .modal-header {
    border-bottom: none;
    background-color: #faf5ff;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
  }
  .modal-footer {
    border-top: none;
  }

  /* Input fields */
  input[type="text"], textarea, input[type="file"], select {
    border-radius: 8px;
    border: 1px solid #ccc;
    padding: 8px 10px;
    transition: border-color 0.2s ease;
  }

  input[type="text"]:focus,
  textarea:focus,
  input[type="file"]:focus {
    border-color: #D689FF;
    outline: none;
    box-shadow: 0 0 4px rgba(214, 137, 255, 0.4);
  }

  .btn-primary {
    background-color: #D689FF;
    border: none;
    color: white;
  }

  .btn-primary:hover {
    background-color: #b36fe0;
  }

  /* Pagination */
   .pagination {
        margin-top: 20px;
    }

    .pagination .page-link {
        color: #D689FF;
        border-radius: 8px;
        margin: 0 3px;
        border: 1px solid #D689FF;
        transition: all 0.3s ease;
    }

    .pagination .page-link:hover {
        background-color: #D689FF;
        color: #fff;
    }

    .pagination .active .page-link {
        background-color: #D689FF;
        border-color: #D689FF;
        color: #fff;
        font-weight: bold;
    }

    .pagination .disabled .page-link {
        color: #ccc;
        border-color: #ddd;
    }

  /* Search Bar */
  .search-container {
      width: 1200px;
      margin: 20px auto;
      display: flex;
      justify-content: flex-end;
  }
  .search-container input[type="search"] {
      padding: 6px 12px;
      border-radius: 25px 0 0 25px;
      border: 1px solid #D689FF;
      width: 250px;
      outline: none;
  }
  .search-container button {
      padding: 6px 12px;
      background-color: #D689FF;
      color: white;
      border-radius: 0 25px 25px 0;
      border: none;
      cursor: pointer;
      transition: 0.3s;
  }
  .search-container button:hover {
      background-color: #B56FFF;
  }
</style>



@if($modules->isNotEmpty())
<!-- Search Form -->
<div class="search-container">
    <form method="GET" action="{{ route('module.index') }}" class="d-flex">
        <input type="search" name="search" placeholder="Search modules..." 
               value="{{ request('search') }}">
        <button type="submit">Search</button>
    </form>
</div>
    @foreach($modules as $module)
        @if(Auth::id() == $module->professor_id or auth()->user()->hasRole('admin'))
        <div class="modules bg-white rounded">
            <img src="{{ asset('storage/' . $module->image) }}" alt="{{ $module->name }} image">
            <div class="info">
                <a href="{{ route('module.show', $module->id) }}" style="text-decoration-line: none">
                    <h2>{{ $module->name }}</h2>
                </a>
                <h5>{{ $module->professor->name }}</h5>
            </div>
            <div class="buttons">
                <!-- Trigger Modal -->
                <a href="#" class="add-course" data-bs-toggle="modal" data-bs-target="#addCourseModal{{ $module->id }}">
                    Add courses
                </a>

                <a href="{{ route('module.edit', $module->id) }}" class="edit">Edit</a>

                <form action="{{ route('module.destroy', $module->id) }}" method="POST" 
                      onsubmit="return confirm('Are you sure?');" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete">Delete</button>
                </form>
            </div>
        </div>

        <!-- Modal for Adding Course -->
        <div class="modal fade" id="addCourseModal{{ $module->id }}" tabindex="-1" aria-labelledby="addCourseModalLabel{{ $module->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                <div class="modal-content p-4 bg-white shadow-sm rounded">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="addCourseModalLabel{{ $module->id }}">Add New Course</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST" action="{{route ('course.store')}}">
                        @csrf
                        <input type="hidden" name="module_id" value="{{ $module->id }}">

                        <!-- Course Title -->
                        <div class="form-group mb-3">
                            <label for="title" class="form-label fw-bold">Course Title:</label>
                            <input type="text" id="title" name="title" 
                                   value="{{ old('title') }}" 
                                   required 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   placeholder="Enter course title">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Create Course</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    @endforeach

    <div class="d-flex justify-content-center mt-4">
        {{ $modules->links('pagination::bootstrap-5') }}
    </div>

@else 
<div class="modules d-flex flex-column align-items-center justify-content-center p-4" 
     style="background-color: rgba(214,137,255,0.2); color: #D689FF; font-weight: 600; border-radius: 12px; max-width: 600px; margin: 20px auto; text-align: center;">
    
    <p>No courses have been created yet in this module.</p>
    
    <a type="button" class="btn" 
       style="background-color: #D689FF; color: white; font-weight: 600; margin-top: 15px; border-radius: 8px; padding: 8px 16px;"
       href="{{route('module.create')}}">
        Add Module
    </a>
</div>
@endif

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Select all delete buttons
    const deleteButtons = document.querySelectorAll('form button.delete');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // prevent the form from submitting normally
            const form = this.closest('form');

            if (!confirm('Are you sure you want to delete this module?')) {
                return;
            }

            const url = form.action;

            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            })
            .then(response => {
                if (response.ok) {
                    // Remove the module element from the DOM
                    form.closest('.modules').remove();
                } else {
                    return response.json().then(data => {
                        throw new Error(data.message || 'Failed to delete module.');
                    });
                }
            })
            .catch(error => {
                alert(error.message);
            });
        });
    });
});
</script>

@endsection

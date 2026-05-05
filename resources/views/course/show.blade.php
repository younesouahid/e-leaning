@extends('frontend2.master')

@section('content')
<style>
    body {
        background-color: #f9f9fb;
        font-family: Arial, Helvetica, sans-serif;
    }

    .edit {
        color:white !important
    }

    /* Edit Button */
    .buttons a.edit {
        background-color: #F4A261; /* Golden amber */
    }
    .buttons a.edit:hover {
        background-color: #E76F51; /* Burnt orange */
    }

    /* Delete Button */
    .buttons form button.delete {
        background-color: #FF6F91; /* Pinkish tone */
    }
    .buttons form button.delete:hover {
        background-color: #E94E77; /* Stronger pink-red */
    }

    .course {
        width: 90%;
        max-width: 900px;
        margin: 20px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        padding: 20px;
    }

    /* Course header */
    .course .course-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .course-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #333;
    }

    /* Buttons styling */
    .buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .buttons a,
    .buttons form button {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        color: white;
        background-color: #C0C0C0;
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 8px;
        transition: all 0.2s ease;
        font-size: 0.9rem;
        border: 1px solid transparent;
    }

    .buttons a:hover,
    .buttons form button:hover {
        background-color: #708090;
    }

    /* Subcourses (Lessons) */
    .subcourses {
        margin-top: 15px;
        padding: 10px;
    }

    .subcourses h3 {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #faf5ff;
        border: 1px solid #e8d7ff;
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .subcourses h3 a {
        color: #333;
        text-decoration: none;
        font-weight: 600;
    }

    .subcourses h3:hover {
        transform: scale(1.01);
        box-shadow: 0 4px 10px rgba(214, 137, 255, 0.15);
    }

    /* Modal improvements */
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

    /* Purple primary buttons in modals */
    .btn-primary {
        background-color: #D689FF;
        border: none;
    }

    .btn-primary:hover {
        background-color: #b36fe0;
    }

    /* FontAwesome icons for Add/Edit/Delete buttons */
    .buttons a.add-course::before {
        content: "\f067"; /* plus icon */
        font-family: "FontAwesome";
        margin-right: 6px;
        font-size: 1rem;
        vertical-align: middle;
    }

    .buttons a.edit::before {
        content: "\f044"; /* pencil icon */
        font-family: "FontAwesome";
        margin-right: 6px;
        font-size: 1rem;
        vertical-align: middle;
    }

    .buttons form button.delete::before {
        content: "\f1f8"; /* trash icon */
        font-family: "FontAwesome";
        margin-right: 6px;
        font-size: 1rem;
        vertical-align: middle;
    }

    /* Quiz icon + color */
    .buttons a.add-quiz::before {
        content: "\f12e"; /* fa-question-circle icon */
        font-family: "FontAwesome";
        margin-right: 6px;
        font-size: 1rem;
        vertical-align: middle;
    }

    .buttons .add-quiz {
        background-color: #CCCCFF !important;
        color: white !important;
    }
    .buttons .add-quiz:hover {
        background-color: #9999FF !important;
    }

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
</style>

@if($courses->isNotEmpty())
 
    <button type="button" class="btn" 
            style="background-color: #D689FF; color: white; font-weight: 600; margin-top: 15px; border-radius: 8px; padding: 8px 16px; margin-left:400px; margin-right: 400px;"
            data-bs-toggle="modal" data-bs-target="#addCourseModal{{ $module->id }}">
        Add Course
    </button>

    @php 
    $courses = $courses->sortBy('id');
    @endphp
    @foreach($courses as $course)
        <div class="course" id="course-{{ $course->id }}" style="margin-bottom: 10px;">
            <div class='course-head'>
                <h2 class="course-title" id="course-title-{{ $course->id }}">
                   Course: {{ $course->title }}
                </h2>


                <div class="buttons">
                    <!-- Add Quiz button -->
                    <a href="#" class="add-quiz" data-bs-toggle="modal" data-bs-target="#addQuizModal{{ $course->id }}">
                        Add Quiz
                    </a>

                    <!-- Add Lesson button -->
                    <a href="#" class="add-course" data-bs-toggle="modal" data-bs-target="#addLessonModal{{ $course->id }}">
                        Add Lesson
                    </a>

                    <!-- Edit button (opens modal) -->
                    <a href="#" class="edit" data-bs-toggle="modal" data-bs-target="#editCourseModal{{ $course->id }}">Edit</a>

                    <!-- Delete form -->
                    <form class="delete-course-form" data-id="{{ $course->id }}">
                       @csrf
                       @method('DELETE')
                       <button type="submit" class="delete">Delete</button>
                   </form>
                </div>
            </div>

            <div class="subcourses">
                @foreach($lessons->sortBy('id') as $lesson)
                    @if($lesson->course_id == $course->id)
                        <h3>
                            <a href="{{ route('lesson.show', $lesson->id) }}">Video: {{ $lesson->title }}</a>
                            <div class="buttons">
                                <!-- Edit button (opens modal) -->
                                <a href="#" class="edit" data-bs-toggle="modal" data-bs-target="#editLessonModal{{ $lesson->id }}">Edit</a>

                                <!-- Delete form -->
                                <!-- Delete button for lesson -->
<form class="delete-lesson-form" data-id="{{ $lesson->id }}">
    @csrf
    @method('DELETE')
    <button type="submit" class="delete">Delete</button>
</form>

                            </div>
                        </h3>
                    @endif

                    <!-- Edit Lesson Modal -->
                    <!-- Edit Lesson Modal -->
<div class="modal fade" id="editLessonModal{{ $lesson->id }}" tabindex="-1" aria-labelledby="editLessonModalLabel{{ $lesson->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
        <div class="modal-content p-4 bg-white shadow-sm rounded">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editLessonModalLabel{{ $lesson->id }}">Edit Lesson</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form method="POST" action="{{ route('lesson.update', $lesson->id) }}" enctype="multipart/form-data" class="edit-lesson-form" data-id="{{ $lesson->id }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="course_id" value="{{ $lesson->course_id }}">

                <div class="modal-body">
                    <!-- Title -->
                    <div class="mb-3">
                        <label for="title{{ $lesson->id }}" class="form-label fw-bold">Lesson Title:</label>
                        <input type="text" id="title{{ $lesson->id }}" name="title" value="{{ old('title', $lesson->title) }}" required class="form-control @error('title') is-invalid @enderror" placeholder="Enter lesson title">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description{{ $lesson->id }}" class="form-label fw-bold">Description:</label>
                        <textarea id="description{{ $lesson->id }}" name="description" required class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Enter lesson description">{{ old('description', $lesson->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Video Upload -->
                    <div class="mb-3">
                        <label for="path{{ $lesson->id }}" class="form-label fw-bold">Upload Video:</label>
                        <input type="file" id="path{{ $lesson->id }}" name="path" accept="video/*" class="form-control @error('path') is-invalid @enderror">
                        @error('path')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Leave empty to keep current video. Allowed formats: mp4, avi, mov, etc.</small>

                        @if($lesson->path)
                            <div class="mt-2">
                                <strong>Current video:</strong>
                                <video controls width="100%">
                                    <source src="{{ asset('storage/' . $lesson->path) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        @endif
                    </div>

                    <!-- Progress bar -->
                    <div class="mb-3" id="editLessonUploadProgressContainer{{ $lesson->id }}" style="display:none;">
                        <label class="form-label fw-bold">Uploading:</label>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                 role="progressbar" 
                                 style="width: 0%; background-color: #D689FF;" 
                                 aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" 
                                 id="editLessonUploadProgress{{ $lesson->id }}">
                                0%
                            </div>
                        </div>
                    </div>

                </div> <!-- modal-body -->

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Lesson</button>
                </div>
            </form>
        </div>
    </div>
</div>

                @endforeach
                @foreach($quizzes->sortBy('id') as $quiz)
    @if($quiz->course_id == $course->id)
        <h3>
            <a href="{{route('quiz.show', $quiz->id)}}">Quiz: {{ $quiz->title }}</a>
            <div class="buttons">
                <!-- Edit button (opens modal) -->
                <a href="#" class="edit" data-bs-toggle="modal" data-bs-target="#editQuizModal{{ $quiz->id }}">Edit</a>

                <!-- Delete form -->
                <form class="delete-quiz-form" data-id="{{ $quiz->id }}">
    @csrf
    @method('DELETE')
    <button type="submit" class="delete">Delete</button>
</form>

            </div>
        </h3>

        <!-- Edit Quiz Modal -->
        <div class="modal fade" id="editQuizModal{{ $quiz->id }}" tabindex="-1" aria-labelledby="editQuizModalLabel{{ $quiz->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                <div class="modal-content p-4 bg-white shadow-sm rounded">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="editQuizModalLabel{{ $quiz->id }}">Edit Quiz</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST" action="{{ route('quiz.update', $quiz->id) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="course_id" value="{{ $quiz->course_id }}">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="quizTitle{{ $quiz->id }}" class="form-label fw-bold">Quiz Title:</label>
                                <input type="text" id="quizTitle{{ $quiz->id }}" name="title" value="{{ old('title', $quiz->title) }}" required class="form-control">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Quiz</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach

            </div>
        </div>

        <!-- Edit Course Modal -->
        <div class="modal fade" id="editCourseModal{{ $course->id }}" tabindex="-1" aria-labelledby="editCourseModalLabel{{ $course->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
                <div class="modal-content p-4">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="editCourseModalLabel{{ $course->id }}">Edit Course Title</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                   <form method="POST" action="{{ route('course.update', $course->id) }}" 
      class="edit-course-form" data-id="{{ $course->id }}">
    @csrf
    @method('PUT')
    <div class="modal-body">
        <div class="mb-3">
            <label for="courseTitle{{ $course->id }}" class="form-label">Course Title</label>
            <input type="text" name="title" id="courseTitle{{ $course->id }}" class="form-control" value="{{ $course->title }}" required>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn" style="background-color:#D689FF; color:white;">Save changes</button>
    </div>
</form>

                </div>
            </div>
        </div>

        <!-- Add Lesson Modal -->
        <div class="modal fade" id="addLessonModal{{ $course->id }}" tabindex="-1" aria-labelledby="addLessonModalLabel{{ $course->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                <div class="modal-content p-4 bg-white shadow-sm rounded">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="addLessonModalLabel{{ $course->id }}">Add Lesson</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST" action="{{ route('lesson.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                        <div class="modal-body">
                            <!-- Title -->
                            <div class="mb-3">
                                <label for="title{{ $course->id }}" class="form-label fw-bold">Lesson Title:</label>
                                <input type="text" id="title{{ $course->id }}" name="title" value="{{ old('title') }}" required class="form-control @error('title') is-invalid @enderror" placeholder="Enter lesson title">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description{{ $course->id }}" class="form-label fw-bold">Description:</label>
                                <textarea id="description{{ $course->id }}" name="description" required class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Enter lesson description">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Video Upload -->
                            <div class="mb-3">
                                <label for="path{{ $course->id }}" class="form-label fw-bold">Upload Video:</label>
                                <input type="file" id="path{{ $course->id }}" name="path" accept="video/*" required class="form-control @error('path') is-invalid @enderror">
                                @error('path')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Allowed formats: mp4, avi, mov, etc.</small>
                            </div>

                                       <!-- Progress bar container -->
<div class="mb-3" id="lessonUploadProgressContainer{{ $course->id }}" style="display:none;">
    <label class="form-label fw-bold">Uploading:</label>
    <div class="progress">
        <div class="progress-bar progress-bar-striped progress-bar-animated" 
     role="progressbar" 
     style="width: 0%; background-color: #D689FF;" 
     aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" 
     id="lessonUploadProgress{{ $course->id }}">
    0%
</div>

    </div>
</div>
                        </div>
                          
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Create Lesson</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Add Quiz Modal (TITLE ONLY) -->
        <div class="modal fade" id="addQuizModal{{ $course->id }}" tabindex="-1" aria-labelledby="addQuizModalLabel{{ $course->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                <div class="modal-content p-4 bg-white shadow-sm rounded">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="addQuizModalLabel{{ $course->id }}">Add Quiz</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST" action="{{ route('quiz.store') }}" class="add-quiz-form" data-course-id="{{ $course->id }}">
    @csrf
    <input type="hidden" name="course_id" value="{{ $course->id }}">
    <div class="modal-body">
        <!-- Quiz Title ONLY -->
        <div class="mb-3">
            <label for="quizTitle{{ $course->id }}" class="form-label fw-bold">Quiz Title:</label>
            <input type="text" id="quizTitle{{ $course->id }}" name="title" value="{{ old('title') }}" required class="form-control @error('title') is-invalid @enderror" placeholder="Enter quiz title">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Create Quiz</button>
    </div>
</form>

                </div>
            </div>
        </div>
        <!-- /Add Quiz Modal -->

    @endforeach

@else 
<div class="modules d-flex flex-column align-items-center justify-content-center p-4" 
     style="background-color: rgba(214,137,255,0.2); color: #D689FF; font-weight: 600; border-radius: 12px; max-width: 600px; margin: 20px auto; text-align: center;">
    
    <p>No courses have been created yet in this module.</p>
    
    <!-- Add Course Button -->
    <button type="button" class="btn" 
            style="background-color: #D689FF; color: white; font-weight: 600; margin-top: 15px; border-radius: 8px; padding: 8px 16px;"
            data-bs-toggle="modal" data-bs-target="#addCourseModal{{ $module->id }}">
        Add Course
    </button>
</div>
@endif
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on('submit', '.delete-course-form', function(e) {
    e.preventDefault();

    if (!confirm('Are you sure you want to delete this course?')) {
        return;
    }

    let form = $(this);
    let courseId = form.data('id');

    $.ajax({
        url: "/course/" + courseId,   // RESTful route
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            _method: "DELETE"
        },
        success: function(response) {
            // Remove course div from DOM
            form.closest('.course').fadeOut(500, function() {
                $(this).remove();
            });

           
        },
        error: function(xhr) {
            alert("Failed to delete course.");
            console.error(xhr.responseText);
        }
    });
});



// Handle course edit via AJAX
$(document).on('submit', '.edit-course-form', function(e) {
    e.preventDefault();

    let form = $(this);
    let courseId = form.data('id');
    let title = form.find('input[name="title"]').val();

    $.ajax({
        url: "/course/" + courseId,   // RESTful update
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            _method: "PUT",
            title: title
        },
        success: function(response) {
    // Get new title from input
    let newTitle = form.find('input[name="title"]').val();

    // Update the right course title in the DOM
    $("#course-title-" + courseId).text("Course: " + newTitle);

    // Close modal
    form.closest('.modal').modal('hide');

    // Feedback

},

        error: function(xhr) {
            alert("Failed to update course.");
            console.error(xhr.responseText);
        }
    });
});


////


$(document).on('submit', 'form[action="{{ route('lesson.store') }}"]', function(e) {
    e.preventDefault();

    let form = $(this);
    let courseId = form.find('input[name="course_id"]').val();
    let progressContainer = $("#lessonUploadProgressContainer" + courseId);
    let progressBar = $("#lessonUploadProgress" + courseId);

    let formData = new FormData(this);

    $.ajax({
        xhr: function() {
            let xhr = new window.XMLHttpRequest();

            // Upload progress
            xhr.upload.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                    let percentComplete = Math.round((evt.loaded / evt.total) * 100);
                    progressContainer.show();
                    progressBar.width(percentComplete + "%");
                    progressBar.text(percentComplete + "%");
                    progressBar.attr('aria-valuenow', percentComplete);
                }
            }, false);

            return xhr;
        },
        url: form.attr('action'),
        type: form.attr('method'),
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            // Reset progress bar
            progressBar.width("0%");
            progressBar.text("0%");
            progressContainer.hide();

            // Close modal
            form.closest('.modal').modal('hide');

            // Optional: reload page or append lesson to the DOM
            location.reload(); // simplest way to show the new lesson
        },
        error: function(xhr) {
            alert("Failed to upload lesson.");
            console.error(xhr.responseText);
        }
    });
});

///

$(document).on('submit', '.edit-lesson-form', function(e) {
    e.preventDefault();

    let form = $(this);
    let lessonId = form.data('id');
    let progressContainer = $("#editLessonUploadProgressContainer" + lessonId);
    let progressBar = $("#editLessonUploadProgress" + lessonId);

    let formData = new FormData(this);

    $.ajax({
        xhr: function() {
            let xhr = new window.XMLHttpRequest();

            // Upload progress
            xhr.upload.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                    let percentComplete = Math.round((evt.loaded / evt.total) * 100);
                    progressContainer.show();
                    progressBar.width(percentComplete + "%");
                    progressBar.text(percentComplete + "%");
                    progressBar.attr('aria-valuenow', percentComplete);
                }
            }, false);

            return xhr;
        },
        url: form.attr('action'),
        type: form.attr('method'),
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            // Reset progress
            progressBar.width("0%");
            progressBar.text("0%");
            progressContainer.hide();

            // Close modal
            form.closest('.modal').modal('hide');

            // Reload page to show updated lesson
            location.reload();
        },
        error: function(xhr) {
            alert("Failed to update lesson.");
            console.error(xhr.responseText);
        }
    });
});

///

// AJAX delete lesson
$(document).on('submit', '.delete-lesson-form', function(e) {
    e.preventDefault();

    if (!confirm('Are you sure you want to delete this lesson?')) {
        return;
    }

    let form = $(this);
    let lessonId = form.data('id');

    $.ajax({
        url: "/lesson/" + lessonId, // RESTful route
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            _method: "DELETE"
        },
        success: function(response) {
            // Remove the lesson from the DOM
            form.closest('h3').fadeOut(500, function() {
                $(this).remove();
            });
        },
        error: function(xhr) {
            alert("Failed to delete lesson.");
            console.error(xhr.responseText);
        }
    });
});

////

// AJAX create quiz
// AJAX create quiz
$(document).on('submit', '.add-quiz-form', function(e) {
    e.preventDefault();

    let form = $(this);
    let courseId = form.data('course-id');
    let title = form.find('input[name="title"]').val();

    $.ajax({
        url: form.attr('action'),
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            course_id: courseId,
            title: title
        },
        success: function(response) {
    // Close modal
    form.closest('.modal').modal('hide');

    // Clear input
    form.find('input[name="title"]').val('');

    // Append new quiz dynamically with modal
    let quizHtml = `
        <h3>
            <a href="/quiz/${response.id}">Quiz: ${response.title}</a>
            <div class="buttons">
                <a href="#" class="edit" data-bs-toggle="modal" data-bs-target="#editQuizModal${response.id}">Edit</a>
                <form class="delete-quiz-form" data-id="${response.id}">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="delete">Delete</button>
                </form>
            </div>
        </h3>

        <!-- Edit Quiz Modal -->
        <div class="modal fade" id="editQuizModal${response.id}" tabindex="-1" aria-labelledby="editQuizModalLabel${response.id}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                <div class="modal-content p-4 bg-white shadow-sm rounded">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="editQuizModalLabel${response.id}">Edit Quiz</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form method="POST" action="/quiz/${response.id}">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="_method" value="PUT">
                        <input type="hidden" name="course_id" value="${response.course_id}">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="quizTitle${response.id}" class="form-label fw-bold">Quiz Title:</label>
                                <input type="text" id="quizTitle${response.id}" name="title" value="${response.title}" required class="form-control">
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Quiz</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    `;

    $(`#course-${courseId} .subcourses`).append(quizHtml);
},
        error: function(xhr) {
            alert("Failed to create quiz.");
            console.error(xhr.responseText);
        }
    });
});


///

// AJAX delete quiz
$(document).on('submit', '.delete-quiz-form', function(e) {
    e.preventDefault();

    if (!confirm('Are you sure you want to delete this quiz?')) {
        return;
    }

    let form = $(this);
    let quizId = form.data('id');

    $.ajax({
        url: "/quiz/" + quizId, // RESTful route
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            _method: "DELETE"
        },
        success: function(response) {
            // Remove the quiz from DOM
            form.closest('h3').fadeOut(500, function() {
                $(this).remove();
            });
        },
        error: function(xhr) {
            alert("Failed to delete quiz.");
            console.error(xhr.responseText);
        }
    });
});

///



</script>


@endsection

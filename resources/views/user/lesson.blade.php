@extends('user.course')

@section('content2')
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
/* Body base style */
body {
    background-color: #f8f8fb;
    font-family: Arial, Helvetica, sans-serif;
}

/* Progress bar */
.progress-wrapper {
    max-width: 1100px;
    margin: 20px auto 0 auto;
}
.progress-bar-container {
    background-color: #eee;
    width: 100%;
    height: 12px;
    border-radius: 6px;
    overflow: hidden;
}
.progress-bar {
    background-color: #3369FF;
    height: 100%;
    width: 0%;
    transition: width 0.5s ease;
    border-radius: 6px;
}

/* Isolated video wrapper */
.video-wrapper {
    max-width: 1100px;
    margin: 20px auto 150px auto;
    padding: 20px;
    background: #f3e8ff;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(214, 137, 255, 0.2);
    overflow: hidden;
    animation: fadeInVideo 0.5s ease-in-out;
    border: 2px solid #D689FF;
}

.video-wrapper video {
    width: 100%;
    border-radius: 10px;
    border: 3px solid #D689FF;
    box-shadow: 0 4px 12px rgba(214, 137, 255, 0.3);
}

.video-wrapper h3 {
    color: #D689FF;
    font-size: 1.5rem;
    margin-top: 15px;
    border-left: 4px solid #D689FF;
    padding-left: 12px;
}

.video-wrapper p {
    background: #faf0ff;
    color: #4a4a4a;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #e6d4ff;
    line-height: 1.6;
    margin-top: 10px;
}

.video-wrapper .btn-purple {
    background-color: #D689FF;
    color: #fff;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 8px;
    border: none;
    transition: 0.2s;
    margin-top: 12px;
}

.video-wrapper .btn-purple:hover {
    background-color: #b36fe0;
}

/* Fade-in animation */
@keyframes fadeInVideo {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Comments Modal Styles */
.modal { z-index: 1055; }

/* Comment styling */
.comment-box {
    background: #f9f5ff;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 10px;
    border: 1px solid #ebddff;
}

.comment-author { font-weight: bold; color: #6a2c91; }

.comment-form textarea,
.reply-form textarea {
    resize: none;
    border-radius: 8px;
    border: 1px solid #d8b6ff;
    padding: 10px;
    width: 100%;
    min-height: 80px;
    outline: none;
    transition: 0.2s;
    background-color: #faf5ff;
}

.comment-form textarea:focus,
.reply-form textarea:focus {
    border-color: #D689FF;
    box-shadow: 0 0 8px rgba(214, 137, 255, 0.3);
    background-color: #fff;
}

.reply-form { margin-top: 8px; display: none; }
.ms-4 { margin-left: 1.5rem; }

.reply-form textarea {
    min-height: 70px;
    padding: 12px 15px;
    border-radius: 10px;
    font-size: 0.95rem;
    box-shadow: inset 0 2px 4px rgba(214, 137, 255, 0.1);
}

footer { display: none; }

/* Purple themed buttons */
.btn-purple {
    background-color: #D689FF;
    color: #fff;
    font-weight: 600;
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    font-size: 0.95rem;
    cursor: pointer;
    transition: background-color 0.2s ease, transform 0.1s ease;
    display: inline-block;
}

.btn-purple:hover { background-color: #b36fe0; transform: translateY(-1px); }
.btn-purple:active { background-color: #a05cd8; transform: translateY(0); }
.btn-purple:disabled { background-color: #e6caff; cursor: not-allowed; color: #fff; }

/* Smaller buttons inside reply forms */
.reply-comment-form .btn-purple,
.comment-form .btn-purple {
    padding: 6px 14px;
    font-size: 0.85rem;
}

.resource-title {
    font-size: 1.5rem;
    color: #D689FF; /* primary theme color */
    margin-bottom: 15px;
}

.resource-list {
    list-style: none;
    padding: 0;
}

.resource-item {
    background-color: #f8f9fa;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 10px;
    transition: background 0.3s, transform 0.2s;
}

.resource-item a {
    text-decoration: none;
    color: #333;
    font-weight: 500;
}

.resource-item:hover {
    background-color: #e6f0ff;
    transform: translateX(5px);
}

.no-resource {
    font-style: italic;
}
.btn-delete {
    background-color: #FF6F91;
    color: #fff;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 6px;
    border: none;
    font-size: 0.85rem;
    cursor: pointer;
    float: right; /* moves button to the right */
    transition: background-color 0.2s ease, transform 0.1s ease;
}

.btn-delete:hover {
    background-color: #E94E77;
    transform: translateY(-1px);
}

.btn-delete:active {
    transform: translateY(0);
}

</style>



<!-- Video Wrapper -->
<div class="video-wrapper">
    <video id="lessonVideo" controls>
        <source src="{{ asset('storage/' . $lesson->path) }}">
        Your browser does not support the video tag.
    </video>

    <h3>Description:</h3>
    <p>{{ $lesson->description }}</p>

    <button class="btn-purple mt-3" data-bs-toggle="modal" data-bs-target="#commentsModal">
        View Comments
    </button>
    @if($lesson->resources && $lesson->resources->count() > 0)
    <h3 class="mt-4 resource-title">Ressources PDF :</h3>
    <ul class="resource-list">
        @foreach($lesson->resources as $resource)
            <li class="resource-item">
                📄 <a href="{{ asset('storage/' . $resource->path) }}" target="_blank">
                    {{ $resource->title }}
                </a>
            </li>
        @endforeach
    </ul>
@else
    <p class="text-muted mt-3 no-resource">Aucune ressource ajoutée pour ce cours.</p>
@endif
</div>

<!-- Comments Modal -->
<div class="modal fade" id="commentsModal" tabindex="-1" aria-labelledby="commentsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
        <div class="modal-content p-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="commentsModalLabel">Comments</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if($lesson->comments->isEmpty())
                    <p class="text-muted">No comments yet.</p>
                @else
                   @foreach($lesson->comments as $comment)
    @unless($comment->parent_id)
    <div class="comment-box" id="comment-{{ $comment->id }}">
        {{-- Delete button (only for owner) --}}
        @if($comment->user_id === auth()->id())
            <button
                type="button"
                class="btn-delete delete-btn"
                data-comment-id="{{ $comment->id }}"
                data-url="{{ route('student.comment.destroy', $comment->id) }}"
            >
                Delete
            </button>
        @endif

        <div class="comment-author">{{ $comment->user->name ?? 'Anonymous' }}</div>
        <div class="comment-text">{{ $comment->content }}</div>

        <button type="button" class="btn btn-sm btn-purple mt-1 reply-btn" data-comment-id="{{ $comment->id }}">
            Reply
        </button>

        {{-- Children / replies --}}
        @if($comment->children)
            @foreach($comment->children as $reply)
                <div class="comment-box ms-4 mt-2" id="comment-{{ $reply->id }}">
                    {{-- Delete button (only for owner) --}}
                    @if($reply->user_id === auth()->id())
                        <button
                            type="button"
                            class="btn-delete delete-btn"
                            data-comment-id="{{ $reply->id }}"
                            data-url="{{ route('student.comment.destroy', $reply->id) }}"
                        >
                            Delete
                        </button>
                    @endif

                    <div class="comment-author">{{ $reply->user->name ?? 'Anonymous' }}</div>
                    <div class="comment-text">{{ $reply->content }}</div>
                </div>
            @endforeach
        @endif

        {{-- Reply form (hidden until "Reply" clicked) --}}
        <div class="reply-form ms-4 mt-2">
            <form method="POST" action="{{ route('student.comment') }}" class="reply-comment-form">
                @csrf
                <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">
                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                <textarea name="content" placeholder="Write your reply..." required></textarea>
                <button type="submit" class="btn-purple mt-2 btn-sm">Post Reply</button>
            </form>
        </div>
    </div>
    @endunless
@endforeach


                @endif

                <div class="comment-form mt-4">
                    <form method="POST" action="{{ route('student.comment') }}" id="mainCommentForm">
                        @csrf
                        <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">
                        <input type="hidden" name="parent_id" id="parent_id" value="">
                        <textarea name="content" placeholder="Write your comment..." required></textarea>
                        <button type="submit" class="btn-purple mt-2">Post Comment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script>
// Toggle reply forms
$(document).on('click', '.reply-btn', function() {
    const replyForm = $(this).closest('.comment-box').find('.reply-form');
    replyForm.toggle();
    replyForm.find('textarea').focus();
});

</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
const video = document.getElementById('lessonVideo');

video.addEventListener('ended', () => {
    $.ajax({
        url: "{{ route('lessons.complete', $lesson->id) }}",
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if(response.success) {
                console.log('Lesson completed!');
                // Update progress bar if you want
                document.querySelector('.progress-bar').style.width = '100%';
            }
        },
        error: function(xhr) {
            console.error('Error completing lesson:', xhr.responseText);
        }
    });
});




$(document).ready(function() {
    // Main comment form
    $('#mainCommentForm').submit(function(e) {
        e.preventDefault();
        let form = $(this);
        $.ajax({
            url: "{{ route('student.comment') }}",
            method: "POST",
            data: form.serialize(),
            success: function(response) {
    if(response.success) {
        let deleteBtn = '';
        if (response.can_delete) {
            deleteBtn = `
                <button
                    type="button"
                    class="btn-delete delete-btn"
                    data-comment-id="${response.comment.id}"
                    data-url="/student/comment/${response.comment.id}"
                >
                    Delete
                </button>`;
        }

        let commentHtml = `
            <div class="comment-box" id="comment-${response.comment.id}">
                ${deleteBtn}
                <div class="comment-author">${response.comment.user_name}</div>
                <div class="comment-text">${response.comment.content}</div>
                <button type="button" class="btn btn-sm btn-purple mt-1 reply-btn" data-comment-id="${response.comment.id}">
                    Reply
                </button>
                <div class="reply-form ms-4 mt-2">
                    <form method="POST" class="reply-comment-form">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">
                        <input type="hidden" name="parent_id" value="${response.comment.id}">
                        <textarea name="content" placeholder="Write your reply..." required></textarea>
                        <button type="submit" class="btn-purple mt-2 btn-sm">Post Reply</button>
                    </form>
                </div>
            </div>`;
        $('.modal-body').prepend(commentHtml);
        form[0].reset();
    }
},
            error: function(xhr) {
                alert('Error: ' + xhr.responseText);
            }
        });
    });

    // Handle reply forms dynamically
    $(document).on('submit', '.reply-comment-form', function(e) {
        e.preventDefault();
        let form = $(this);
        $.ajax({
            url: "{{ route('student.comment') }}",
            method: "POST",
            data: form.serialize(),
            success: function(response) {
    if(response.success) {
        let deleteBtn = '';
        if (response.can_delete) {
            deleteBtn = `
                <button
                    type="button"
                    class="btn-delete delete-btn"
                    data-comment-id="${response.comment.id}"
                    data-url="/student/comment/${response.comment.id}"
                >
                    Delete
                </button>`;
        }

        let replyHtml = `
            <div class="comment-box ms-4 mt-2" id="comment-${response.comment.id}">
                ${deleteBtn}
                <div class="comment-author">${response.comment.user_name}</div>
                <div class="comment-text">${response.comment.content}</div>
            </div>`;
        form.closest('.reply-form').before(replyHtml);
        form[0].reset();
        form.closest('.reply-form').hide();
    }
},
            error: function(xhr) {
                alert('Error: ' + xhr.responseText);
            }
        });
    });

    // Toggle reply forms
    $(document).on('click', '.reply-btn', function() {
        const replyForm = $(this).closest('.comment-box').find('.reply-form');
        replyForm.toggle();
        replyForm.find('textarea').focus();
    });
});


// Delete comment
// Setup CSRF token globally
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).on('click', '.delete-btn', function() {
    if (!confirm("Are you sure you want to delete this comment?")) return;

    const $btn = $(this);
    const url = $btn.data('url');              // get the exact route from Blade
    const commentId = $btn.data('comment-id');
    const $commentBox = $('#comment-' + commentId);

    $.ajax({
        url: url,
        type: 'POST',                          // method spoofing for Laravel
        data: { _method: 'DELETE' },           // Laravel understands DELETE
        success: function(response) {
            if (response.success) {
                $commentBox.remove();          // remove comment from DOM
            } else {
                alert(response.message || 'Failed to delete comment.');
            }
        },
        error: function(xhr) {
            console.error(xhr);
            if (xhr.status === 403) alert('Unauthorized.');
            else if (xhr.status === 404) alert('Comment not found.');
            else if (xhr.status === 419) alert('Session expired. Reload the page.');
            else alert('Error deleting comment.');
        }
    });
});


</script>

@endsection

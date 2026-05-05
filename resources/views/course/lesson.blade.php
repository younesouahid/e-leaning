@extends('frontend2.master')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
body {
    background-color: #f8f8fb;
    font-family: Arial, Helvetica, sans-serif;
}
.lesson-container {
    max-width: 1100px;
    margin: 50px auto;
    padding: 30px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
    overflow: hidden;
    animation: fadeIn 0.4s ease-in-out;
}
.lesson-container video {
    width: 100%;
    border-radius: 10px;
    margin-bottom: 25px;
    border: 4px solid #f2e6ff;
    box-shadow: 0 4px 12px rgba(214,137,255,0.2);
}
h3 {
    margin-top: 0;
    color: #D689FF;
    font-size: 1.4rem;
    border-left: 4px solid #D689FF;
    padding-left: 10px;
}
p {
    line-height: 1.7;
    font-size: 1rem;
    color: #444;
    background: #faf5ff;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #f2e6ff;
}
.btn-purple {
    background-color: #D689FF;
    color: white;
    font-weight: 600;
    padding: 8px 16px;
    border-radius: 8px;
    border: none;
    transition: background-color 0.2s ease;
}
.btn-purple:hover {
    background-color: #b36fe0;
    color: white;
}
.comment-box {
    background: #f9f5ff;
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 10px;
    border: 1px solid #ebddff;
}
.comment-author {
    font-weight: bold;
    color: #6a2c91;
}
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
    box-shadow: 0 0 8px rgba(214,137,255,0.3);
    background-color: #fff;
}
.reply-form {
    margin-top: 8px;
    display: none;
}
.ms-4 {
    margin-left: 1.5rem;
}
.reply-form textarea {
    min-height: 70px;
    padding: 12px 15px;
    border-radius: 10px;
    font-size: 0.95rem;
    box-shadow: inset 0 2px 4px rgba(214,137,255,0.1);
}
/*--------------------------------------------------------------
# Resources Section
--------------------------------------------------------------*/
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
    display: flex;
    justify-content: space-between;
    align-items: center;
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
    color: white;
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
}
.btn-delete:hover {
    background-color: #E94E77;
}

.btn-edit {
    background-color: #F4A261;
    color: white;
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
}

.btn-edit:hover {
    background-color: #E76F51;
}

.option-actions {
    display: flex;
    gap: 10px;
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

<div class="lesson-container">
    <video controls>
        <source src="{{ asset('storage/' . $lesson->path) }}">
        Your browser does not support the video tag.
    </video>

    <h3>Description:</h3>
    <p>{{ $lesson->description }}</p>

    <button class="btn-purple mt-3" data-bs-toggle="modal" data-bs-target="#commentsModal">
        View Comments
    </button>
    <button class="btn-purple mt-3" data-bs-toggle="modal" data-bs-target="#addResourceModal">
       Add a ressource (PDF)
    </button>

    @if($lesson->resources && $lesson->resources->count() > 0)
    <h3 class="mt-4 resource-title">Ressources PDF :</h3>
    <ul class="resource-list">
        @foreach($lesson->resources as $resource)
            <li class="resource-item">
                <a href="{{ asset('storage/' . $resource->path) }}" target="_blank">
                    📄  {{ $resource->title }}
                </a>
                <div class="option-actions">
                    <!-- Edit Resource Button -->
                    <button type="button"
                        class="btn-edit"
                        data-bs-toggle="modal"
                        data-bs-target="#editResourceModal"
                        data-resource-id="{{ $resource->id }}"
                        data-resource-title="{{ $resource->title }}">
                        Edit
                    </button>
                    <!-- Delete Option Button -->
                    <form class="delete-resource-form" data-resource-id="{{ $resource->id }}" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-delete">Delete</button>
</form>
                </div>
            </li>
        @endforeach
    </ul>
@else
    <p class="text-muted mt-3 no-resource">There is no resource in this course.</p>
@endif

</div>

<!-- Comments Modal -->
<!-- Comments Modal -->
<div class="modal fade" id="commentsModal" tabindex="-1" aria-labelledby="commentsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
        <div class="modal-content p-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="commentsModalLabel">Comments</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Comments List -->
                <div id="commentsContainer">
                    @if($lesson->comments->isEmpty())
                        <p class="text-muted">No comments yet.</p>
                    @else
                        @foreach($lesson->comments as $comment)
                            @unless($comment->parent_id)
                            <div class="comment-box" id="comment-{{ $comment->id }}">
                                <div style="display:flex; justify-content:space-between; align-items:center;">
                                    <div class="comment-author">{{ $comment->user->name ?? 'Anonymous' }}</div>
                                    
                                    @php $user = auth()->user(); @endphp
                                    @if($user && ($user->hasRole('admin') || ($user->hasRole('professor') && $user->id === $comment->user_id)))
                                        <!-- Delete button -->
                                        <form method="POST" action="{{ route('comment.destroy', $comment->id) }}" class="delete-comment-form" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete">Delete</button>
                                        </form>
                                    @endif
                                </div>

                                <div class="comment-text">{{ $comment->content }}</div>
                                <button type="button" class="btn btn-sm btn-purple mt-1 reply-btn" data-comment-id="{{ $comment->id }}">Reply</button>

                                <!-- Nested replies -->
                                @if($comment->children)
                                    @foreach($comment->children as $reply)
                                        <div class="comment-box ms-4 mt-2" id="comment-{{ $reply->id }}">
                                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                                <div class="comment-author">{{ $reply->user->name ?? 'Anonymous' }}</div>
                                                @if($user && ($user->hasRole('admin') || ($user->hasRole('professor') && $user->id === $reply->user_id)))
                                                    <form method="POST" action="{{ route('comment.destroy', $reply->id) }}" class="delete-comment-form" style="margin:0;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn-delete">Delete</button>
                                                    </form>
                                                @endif
                                            </div>
                                            <div class="comment-text">{{ $reply->content }}</div>
                                        </div>
                                    @endforeach
                                @endif

                                <!-- Reply Form -->
                                <div class="reply-form ms-4 mt-2">
                                    <form method="POST" action="{{ route('comment.store') }}" class="reply-comment-form">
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
                </div>

                <!-- Main Comment Form -->
                <div class="comment-form mt-4">
                    <form method="POST" action="{{ route('comment.store') }}" id="mainCommentForm">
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



<!-- Add Resource Modal -->
<div class="modal fade" id="addResourceModal" tabindex="-1" aria-labelledby="addResourceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
        <div class="modal-content p-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="addResourceModalLabel">Add a ressource PDF</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{route('ressource.store')}}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">
                    
                    <div class="mb-3">
                        <label for="pdf" class="form-label">Chose a  PDF :</label>
                        <input type="file" name="pdf" id="pdf" accept="application/pdf" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Resource title :</label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="Ex: Chapitre 1 - Support PDF" required>
                    </div>

                    <button type="submit" class="btn-purple">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Resource Modal -->
<div class="modal fade" id="editResourceModal" tabindex="-1" aria-labelledby="editResourceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
        <div class="modal-content p-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="editResourceModalLabel">Edit resource</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <form method="POST" id="editResourceForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="resource_id" id="edit_resource_id">
                    
                    <div class="mb-3">
                        <label for="edit_pdf" class="form-label">Change the PDF (optionnel) :</label>
                        <input type="file" name="pdf" id="edit_pdf" accept="application/pdf" class="form-control">
                        <small class="form-text text-muted">Leave blank to keep the current file.</small>
                    </div>

                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Resource title</label>
                        <input type="text" name="title" id="edit_title" class="form-control" placeholder="Ex: Chapitre 1 - Support PDF" required>
                    </div>

                    <button type="submit" class="btn-purple">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    // Toggle reply forms
    $(document).on('click', '.reply-btn', function() {
        let replyForm = $(this).closest('.comment-box').find('.reply-form');
        replyForm.toggle();
        replyForm.find('textarea').focus();
    });

    // Main comment AJAX submit
    $('#mainCommentForm').submit(function(e) {
        e.preventDefault();
        let form = $(this);
        $.ajax({
            url: form.attr('action'),
            method: "POST",
            data: form.serialize(),
           success: function(response) {
    if(response.success) {
        let deleteBtn = '';
        if (response.can_delete) {
            deleteBtn = `
                <form method="POST" action="/comment/${response.comment.id}" class="delete-comment-form" style="display:inline;">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>`;
        }

        let commentHtml = `
        <div class="comment-box" id="comment-${response.comment.id}">
            <div class="d-flex justify-content-between align-items-center">
                <div class="comment-author">${response.comment.user_name}</div>
                ${deleteBtn}
            </div>
            <div class="comment-text">${response.comment.content}</div>
            <button type="button" class="btn btn-sm btn-purple mt-1 reply-btn" data-comment-id="${response.comment.id}">Reply</button>
            <div class="reply-form ms-4 mt-2" style="display:none;">
                <form method="POST" class="reply-comment-form">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <input type="hidden" name="lesson_id" value="{{ $lesson->id }}">
                    <input type="hidden" name="parent_id" value="${response.comment.id}">
                    <textarea name="content" placeholder="Write your reply..." required></textarea>
                    <button type="submit" class="btn-purple mt-2 btn-sm">Post Reply</button>
                </form>
            </div>
        </div>`;
        $('#commentsContainer').prepend(commentHtml);
        form[0].reset();
    }
},
            error: function(xhr) {
                alert('Error: ' + xhr.responseText);
            }
        });
    });

    // Reply comment AJAX submit (delegate)
    $(document).on('submit', '.reply-comment-form', function(e) {
        e.preventDefault();
        let form = $(this);
        $.ajax({
            url: "{{ route('comment.store') }}",
            method: "POST",
            data: form.serialize(),
            success: function(response) {
    if(response.success) {
        let deleteBtn = '';
        if (response.can_delete) {
            deleteBtn = `
                <form method="POST" action="/comment/${response.comment.id}" class="delete-comment-form" style="display:inline;">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>`;
        }

        let replyHtml = `
        <div class="comment-box ms-4 mt-2" id="comment-${response.comment.id}">
            <div class="d-flex justify-content-between align-items-center">
                <div class="comment-author">${response.comment.user_name}</div>
                ${deleteBtn}
            </div>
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

    // Handle edit resource modal
    $('#editResourceModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const resourceId = button.data('resource-id');
        const resourceTitle = button.data('resource-title');
        
        const modal = $(this);
        modal.find('#edit_resource_id').val(resourceId);
        modal.find('#edit_title').val(resourceTitle);
        
        // Set the form action
        $('#editResourceForm').attr('action', '/ressource/' + resourceId);
    });

    // Handle edit resource form submission
    $('#editResourceForm').submit(function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const resourceId = $('#edit_resource_id').val();

    $.ajax({
        url: $(this).attr('action'),
        method: 'POST', // keep POST, Laravel will handle PUT via _method
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if(response.success) {
                // 1️⃣ Close the modal
                $('#editResourceModal').modal('hide');

                // 2️⃣ Update the resource title in the list
                const resourceItem = $('button[data-resource-id="' + resourceId + '"]').closest('.resource-item');
                resourceItem.find('a').text('📄 ' + response.resource.title);
                
                // Optional: if the file path changed, update href
                if(response.resource.path) {
                    resourceItem.find('a').attr('href', '/storage/' + response.resource.path);
                }
            }
        },
        error: function(xhr) {
            alert('Error: ' + xhr.responseText);
        }
    });
});

});


//delet button ajax

$(document).on('submit', '.delete-resource-form', function(e) {
    e.preventDefault();

    if(!confirm('Are you sure you want to delete this resource?')) return;

    const form = $(this);
    const resourceId = form.data('resource-id');

    $.ajax({
        url: '/ressource/' + resourceId,
        type: 'POST', // Laravel uses _method DELETE
        data: form.serialize(),
        success: function(response) {
            if(response.success) {
                // Remove the resource from the DOM
                form.closest('.resource-item').fadeOut(300, function() {
                    $(this).remove();
                });
            } else {
                alert('Failed to delete the resource.');
            }
        },
        error: function(xhr) {
            alert('Error: ' + xhr.responseText);
        }
    });
});


//add resource ajax

$('#addResourceModal form').submit(function(e) {
    e.preventDefault();

    const form = $(this);
    const formData = new FormData(this);

    $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if(response.success) {
                // 1️⃣ Close the modal
                $('#addResourceModal').modal('hide');

                // 2️⃣ Reset the form
                form[0].reset();

                // 3️⃣ Add the new resource to the list
                let resourceHtml = `
                    <li class="resource-item">
                        <a href="/storage/${response.resource.path}" target="_blank">📄 ${response.resource.title}</a>
                        <div class="option-actions">
                            <button type="button"
                                class="btn-edit"
                                data-bs-toggle="modal"
                                data-bs-target="#editResourceModal"
                                data-resource-id="${response.resource.id}"
                                data-resource-title="${response.resource.title}">
                                Edit
                            </button>
                            <form class="delete-resource-form" data-resource-id="${response.resource.id}" style="display:inline;">
                                <input type="hidden" name="_token" value="${$('meta[name="csrf-token"]').attr('content')}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn-delete">Delete</button>
                            </form>
                        </div>
                    </li>`;

                // Append to the resource list or create it if empty
                if($('.resource-list').length) {
                    $('.resource-list').append(resourceHtml);
                } else {
                    $('.lesson-container').append(`
                        <h3 class="mt-4 resource-title">Ressources PDF :</h3>
                        <ul class="resource-list">${resourceHtml}</ul>
                    `);
                    $('.no-resource').remove();
                }
            }
        },
        error: function(xhr) {
            alert('Error: ' + xhr.responseText);
        }
    });
});


//delete comment
$(document).ready(function() {
    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    $(document).on('submit', '.delete-comment-form', function(e) {
        e.preventDefault();

        if (!confirm('Are you sure you want to delete this comment?')) return;

        const form = $(this);
        const commentBox = form.closest('.comment-box');
        const actionUrl = form.attr('action');

        $.ajax({
            url: actionUrl,
            type: 'DELETE', // direct DELETE request
            headers: { 'X-CSRF-TOKEN': csrfToken },
            success: function(response) {
                if (response.success) {
                    commentBox.fadeOut(300, function() {
                        $(this).remove();
                    });
                } else {
                    alert(response.message || 'Failed to delete the comment.');
                }
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
            }
        });
    });
});

</script>

@endsection
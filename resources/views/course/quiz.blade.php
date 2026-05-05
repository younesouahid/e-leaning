@extends('frontend2.master')

@section('content')
<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .quiz-container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 0 15px;
    }

    .quiz-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 30px;
        padding: 20px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .quiz-header h2 {
        color: #333;
        font-size: 28px;
        font-weight: 600;
        margin: 0;
    }

    .btn-create {
        background-color: #D689FF;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        font-size: 15px;
    }

    .btn-create:hover {
        background-color: #c97aff;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(214, 137, 255, 0.3);
    }

    .no-questions {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        color: #6c757d;
    }

    .no-questions h3 {
        font-size: 22px;
        margin-bottom: 15px;
    }

    .question-card {
        background-color: white;
        margin-bottom: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .question-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }

    .question-header {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #f8f0ff;
        border-bottom: 1px solid #eee;
    }

    .question-text {
        font-size: 18px;
        color: #333;
        font-weight: 500;
        margin: 0;
        flex: 1;
    }

    .question-actions {
        display: flex;
        gap: 10px;
        margin-left: 10px;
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

    .options-section {
        padding: 20px;
        background-color: #fafafa;
        border-top: 1px solid #eee;
    }

    .options-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 15px;
        color: #555;
    }

    .options-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .options-list li {
        padding: 12px 15px;
        background-color: white;
        margin-bottom: 10px;
        border-radius: 8px;
        border-left: 4px solid #D689FF;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    }

    .option-text {
        font-size: 15px;
        color: #444;
    }

    .option-correct {
        font-size: 13px;
        padding: 3px 8px;
        border-radius: 4px;
        background-color: #e8ffef;
        color: #28a745;
    }

    .no-options {
        padding: 15px;
        text-align: center;
        background-color: #f8f9fa;
        border-radius: 8px;
        color: #6c757d;
        font-style: italic;
    }

    .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .modal-header {
        background-color: #f8f0ff;
        border-bottom: 1px solid #e9ecef;
        padding: 15px 20px;
    }

    .modal-title {
        font-weight: 600;
        color: #333;
    }

    .modal-body {
        padding: 20px;
    }

    .form-label {
        font-weight: 500;
        color: #444;
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 8px;
        padding: 10px 15px;
        border: 1px solid #ddd;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: #D689FF;
        box-shadow: 0 0 0 0.2rem rgba(214, 137, 255, 0.25);
    }

    .modal-footer {
        border-top: 1px solid #e9ecef;
        padding: 15px 20px;
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
    }

    .btn-primary {
        background-color: #D689FF;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
    }

    .btn-primary:hover {
        background-color: #c97aff;
    }

    .btn-add {
        background-color: #CCCCFF;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-add:hover {
        background-color: #9999FF;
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

    .form-check-input {
        margin-left: 15px !important;
    }
</style>

<div class="quiz-container">
    <div class="quiz-header">
        <h2>Quiz Questions</h2>
        <button type="button" class="btn-create" data-bs-toggle="modal" data-bs-target="#createQuestionModal">
            Create Question
        </button>
    </div>

    @if($questions->isEmpty())
        <div class="no-questions">
            <h3>There are no questions yet in this quiz</h3>
            <p>Click the "Create Question" button to add your first question.</p>
        </div>
    @else
        <div class="questions-container">
            @foreach($questions as $question)
                <div class="question-card">
                    <div class="question-header">
                        <h3 class="question-text">Q{{ $loop->iteration }}: {{ $question->text }}</h3>
                        <div class="question-actions">

                            <!-- Add Option Button -->
                            <button type="button" 
                                class="btn-add" 
                                data-bs-toggle="modal" 
                                data-bs-target="#addOptionModal"
                                data-question-id="{{ $question->id }}">
                                Add Option
                            </button>

                            <!-- Edit Question Button -->
                            <button type="button" 
                                class="btn-edit" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editQuestionModal"
                                data-id="{{ $question->id }}"
                                data-text="{{ $question->text }}">
                                Edit
                            </button>

                            <!-- Delete Question Button -->
                            <form action="{{ route('question.destroy', $question->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
<button type="button" 
        class="btn-delete btn-delete-question" 
        data-id="{{ $question->id }}">
    Delete
</button>
                            </form>

                        </div>
                    </div>

                    <div class="options-section">
                        <div class="options-title">Options</div>

                        @if($question->options->isEmpty())
                            <div class="no-options">There are no options yet for this question</div>
                        @else
                            <ul class="options-list">
                                @foreach($question->options as $option)
                                    <li>
                                        <span class="option-text">{{ $option->content }}</span>

                                        @if($option->is_correct)
                                            <span class="option-correct">Correct</span>
                                        @endif

                                        <div class="option-actions" style="display:flex; gap:10px;">
                                            <!-- Edit Option Button -->
                                            <button type="button"
                                                class="btn-edit"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editOptionModal"
                                                data-route="{{ route('option.update', $option->id) }}"
                                                data-content="{{ $option->content }}"
                                                data-is-correct="{{ $option->is_correct }}"
                                                data-question-id="{{ $question->id }}">
                                                Edit
                                            </button>
                                            <!-- Delete Option Button -->
                                            <form action="{{ route('option.destroy', $option->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete">Delete</button>
                                            </form>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Create Question Modal -->
<div class="modal fade" id="createQuestionModal" tabindex="-1" aria-labelledby="createQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createQuestionModalLabel">Create New Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('question.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="questionText" class="form-label">Question Text</label>
                        <input type="text" name="text" id="questionText" class="form-control" placeholder="Enter question text" required>
                        <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Option Modal -->
<div class="modal fade" id="addOptionModal" tabindex="-1" aria-labelledby="addOptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addOptionModalLabel">Add Option</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="addOptionForm" method="POST" action="{{ route('option.store') }}">
                @csrf
                <input type="hidden" name="question_id" id="optionQuestionId" value="">

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="optionContent" class="form-label">Option Content</label>
                        <input type="text" name="content" id="optionContent" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block mb-2">Is Correct?</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_correct" id="isCorrectYes" value="1">
                            <label class="form-check-label" for="isCorrectYes">Yes</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_correct" id="isCorrectNo" value="0" checked>
                            <label class="form-check-label" for="isCorrectNo">No</label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Option</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Option Modal -->
<div class="modal fade" id="editOptionModal" tabindex="-1" aria-labelledby="editOptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editOptionModalLabel">Edit Option</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="editOptionForm" method="POST" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="question_id" id="editOptionQuestionId" value="">

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editOptionContent" class="form-label">Option Content</label>
                        <input type="text" name="content" id="editOptionContent" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block mb-2">Is Correct?</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_correct" id="editIsCorrectYes" value="1">
                            <label class="form-check-label" for="editIsCorrectYes">Yes</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_correct" id="editIsCorrectNo" value="0">
                            <label class="form-check-label" for="editIsCorrectNo">No</label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Edit Question Modal -->
<div class="modal fade" id="editQuestionModal" tabindex="-1" aria-labelledby="editQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editQuestionModalLabel">Edit Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="editQuestionForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editQuestionText" class="form-label">Question Text</label>
                        <input type="text" name="text" id="editQuestionText" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
var addOptionModal = document.getElementById('addOptionModal');
addOptionModal.addEventListener('show.bs.modal', function(event) {
    var button = event.relatedTarget;
    var questionId = button.getAttribute('data-question-id');
    addOptionModal.querySelector('#optionQuestionId').value = questionId;
});

var editOptionModal = document.getElementById('editOptionModal');
editOptionModal.addEventListener('show.bs.modal', function(event) {
    var button = event.relatedTarget;
    var form = editOptionModal.querySelector('#editOptionForm');

    form.action = button.getAttribute('data-route');
    editOptionModal.querySelector('#editOptionContent').value = button.getAttribute('data-content');
    editOptionModal.querySelector('#editOptionQuestionId').value = button.getAttribute('data-question-id');

    var isCorrect = button.getAttribute('data-is-correct') == 1;
    editOptionModal.querySelector('#editIsCorrectYes').checked = isCorrect;
    editOptionModal.querySelector('#editIsCorrectNo').checked = !isCorrect;
});

var editQuestionModal = document.getElementById('editQuestionModal');
editQuestionModal.addEventListener('show.bs.modal', function(event) {
    var button = event.relatedTarget;
    var questionId = button.getAttribute('data-id');
    var questionText = button.getAttribute('data-text');

    var form = editQuestionModal.querySelector('#editQuestionForm');
    form.action = '/question/' + questionId; // route for updating question
    editQuestionModal.querySelector('#editQuestionText').value = questionText;
});

</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {

    // -------------------------------
    // Create Question via AJAX
    // -------------------------------
    $('#createQuestionModal form').on('submit', function(e) {
        e.preventDefault();

        var form = $(this);
        var url = form.attr('action');
        var data = form.serialize();

        $.ajax({
            url: url,
            method: 'POST',
            data: data,
            success: function(response) {
                $('#createQuestionModal').modal('hide');
                form[0].reset();

                if(response.question) {
                    var question = response.question;

                    // Build new question HTML
                    var newQuestionHtml = `
                        <div class="question-card">
                            <div class="question-header">
                                <h3 class="question-text">Q: ${question.text}</h3>
                                <div class="question-actions">

                                    <button type="button" 
                                        class="btn-add btn-add-option" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#addOptionModal"
                                        data-question-id="${question.id}">
                                        Add Option
                                    </button>

                                    <button type="button" 
                                        class="btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editQuestionModal"
                                        data-id="${question.id}"
                                        data-text="${question.text}">
                                        Edit
                                    </button>

                                    <button type="button" 
                                        class="btn-delete btn-delete-question" 
                                        data-id="${question.id}">
                                        Delete
                                    </button>

                                </div>
                            </div>

                            <div class="options-section">
                                <div class="options-title">Options</div>
                                <div class="no-options">There are no options yet for this question</div>
                            </div>
                        </div>
                    `;

                    // Prepend the new question
if ($('.questions-container').length === 0) {
    $('.no-questions').remove();
    $('.quiz-container').append('<div class="questions-container"></div>');
}

$('.questions-container').prepend(newQuestionHtml);

                    // Update question numbers dynamically
                    $('.questions-container .question-card').each(function(index) {
                        var text = $(this).find('.question-text').text().split(': ')[1];
                        $(this).find('.question-text').text('Q' + (index + 1) + ': ' + text);
                    });
                }
            },
            error: function(xhr) {
                alert('Failed to save question. Please check your input.');
            }
        });
    });

    // -------------------------------
    // Delete Question via AJAX
    // -------------------------------
    $(document).on('click', '.btn-delete-question', function() {
        if(!confirm('Are you sure you want to delete this question?')) return;

        var button = $(this);
        var questionId = button.data('id');

        $.ajax({
            url: '/question/' + questionId,
            type: 'POST',
            data: {
                _method: 'DELETE',
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                // Remove the question card from DOM
                button.closest('.question-card').remove();

                // Update question numbers dynamically
                $('.questions-container .question-card').each(function(index) {
                    var text = $(this).find('.question-text').text().split(': ')[1];
                    $(this).find('.question-text').text('Q' + (index + 1) + ': ' + text);
                });

            },
            error: function(xhr) {
                alert('Failed to delete question.');
            }
        });
    });

});




// -------------------------------
// Edit Question via AJAX
// -------------------------------
$('#editQuestionForm').on('submit', function(e) {
    e.preventDefault();

    var form = $(this);
    var url = form.attr('action'); // This is set dynamically when opening modal
    var data = form.serialize();

    $.ajax({
        url: url,
        type: 'POST', // We send POST with _method=PUT
        data: data,
        success: function(response) {
            $('#editQuestionModal').modal('hide');

            if(response.question) {
                var question = response.question;

                // Find the question card in DOM by matching data-id
                var card = $('.questions-container .question-card').find('.btn-edit[data-id="' + question.id + '"]').closest('.question-card');

                // Update the question text
                card.find('.question-text').text(card.find('.question-text').text().split(':')[0] + ': ' + question.text);

                // Also update the edit button's data-text so modal shows correct value next time
                card.find('.btn-edit[data-id="' + question.id + '"]').attr('data-text', question.text);
            }
        },
        error: function(xhr) {
            alert('Failed to update question. Please check your input.');
        }
    });
});


// -------------------------------
// Add Option via AJAX
// -------------------------------
$('#addOptionForm').on('submit', function(e) {
    e.preventDefault();

    var form = $(this);
    var url = form.attr('action');
    var data = form.serialize();

    $.ajax({
        url: url,
        type: 'POST',
        data: data,
        success: function(response) {
            $('#addOptionModal').modal('hide');
            form[0].reset();

            if(response.option) {
                var option = response.option;

                // Find the question card by ID
                var card = $('.questions-container .question-card').find('.btn-add[data-question-id="' + option.question_id + '"]').closest('.question-card');

                // Remove "no options" message if it exists
                card.find('.no-options').remove();

                // Build new option HTML
               var newOptionHtml = `
    <li>
        <span class="option-text">${option.content}</span>
        ${option.is_correct == 1 ? '<span class="option-correct">Correct</span>' : ''}
        <div class="option-actions" style="display:flex; gap:10px; margin-left:auto;">
            <button type="button"
                class="btn-edit"
                data-bs-toggle="modal"
                data-bs-target="#editOptionModal"
                data-route="/option/${option.id}"
                data-content="${option.content}"
                data-is-correct="${option.is_correct}"
                data-question-id="${option.question_id}">
                Edit
            </button>
            <form action="/option/${option.id}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">Delete</button>
            </form>
        </div>
    </li>
`;


                // Append new option to the list, or create a new list if none exists
                if(card.find('.options-list').length) {
                    card.find('.options-list').append(newOptionHtml);
                } else {
                    card.find('.options-section').append('<ul class="options-list">' + newOptionHtml + '</ul>');
                }
            }
        },
        error: function(xhr) {
            alert('Failed to add option. Please check your input.');
        }
    });
});

///

// -------------------------------
// Delete Option via AJAX
// -------------------------------
$(document).on('click', '.options-section .btn-delete', function(e) {
    e.preventDefault();

    if (!confirm('Are you sure you want to delete this option?')) return;

    var button = $(this);
    var form = button.closest('form');
    var url = form.attr('action');

    $.ajax({
        url: url,
        type: 'POST',
        data: {
            _method: 'DELETE',
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            // Remove the option from DOM
            button.closest('li').remove();

            // If no options left, show "no options" message
            var optionsList = button.closest('.options-section').find('.options-list');
            if (optionsList.children().length === 0) {
                optionsList.remove();
                button.closest('.options-section').append('<div class="no-options">There are no options yet for this question</div>');
            }
        },
        error: function(xhr) {
            alert('Failed to delete option.');
        }
    });
});


// -------------------------------
// Edit Option via AJAX
// -------------------------------
$('#editOptionForm').on('submit', function(e) {
    e.preventDefault();

    var form = $(this);
    var url = form.attr('action');
    var data = form.serializeArray(); // serializeArray gives array of objects

    // ensure _method=PUT is included
    data.push({name: '_method', value: 'PUT'});

    $.ajax({
        url: url,
        type: 'POST',  // POST + _method=PUT works with Laravel
        data: $.param(data),  // convert back to query string
        success: function(response) {
            $('#editOptionModal').modal('hide');

            if(response.option) {
                var option = response.option;

                // Update DOM
                var optionLi = $('button[data-route="' + url + '"]').closest('li');
                optionLi.find('.option-text').text(option.content);

                if (option.is_correct == 1) {
    // if badge does not exist, add it after option text
    if (optionLi.find('.option-correct').length === 0) {
        optionLi.find('.option-text').after('<span class="option-correct">Correct</span>');
    }
} else {
    // remove badge if it exists
    optionLi.find('.option-correct').remove();
}

            }
        },
        error: function(xhr) {
            alert('Failed to update option. Please check your input.');
        }
    });
});

</script>

@endsection

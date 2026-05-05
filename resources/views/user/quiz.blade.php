@extends('user.course')

@section('content2')

<style>
    body {
        background-color: #f5f0fa; /* soft lavender background */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    form {
        max-width: 800px;
        margin: 30px auto;
        background-color: #ffffff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        border-top: 5px solid #D689FF;
    }

    h3 {
        color: #6a1b9a; /* a deeper purple for question headings */
        margin-bottom: 15px;
        font-weight: 600;
    }

    .form-check {
        margin-bottom: 10px;
        padding: 10px;
        border-radius: 10px;
        transition: background 0.2s;
    }

    .form-check:hover {
        background-color: #f3e5f5; /* light hover effect */
    }

    .form-check-input:checked {
        accent-color: #D689FF;
    }

    .btn-primary {
        background-color: #D689FF;
        border-color: #D689FF;
        font-weight: 600;
        padding: 10px 25px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #c470e6;
        border-color: #c470e6;
    }

    .alert-info {
        background-color: #f0e0ff;
        border-color: #d3a9ff;
        color: #6a1b9a;
        max-width: 800px;
        margin: 20px auto;
        border-radius: 10px;
        padding: 15px 20px;
    }
</style>

{{-- Show previous result if exists --}}
@if($result->isNotEmpty())
    <div class="alert alert-info">
        Your last attempt score: {{ round($result->first()->score, 2) }}%
    </div>
@endif

<form action="{{ route('quiz.submit', $quiz->id) }}" method="POST">
    @csrf

    @foreach($quiz->questions as $question)
        <h3>{{ $question->text }}</h3>
        @foreach($question->options as $option)
            <div class="form-check">
                <input class="form-check-input" type="radio" 
                       name="question_{{ $question->id }}" 
                       id="option_{{ $option->id }}" 
                       value="{{ $option->id }}">
                <label class="form-check-label" for="option_{{ $option->id }}">
                    {{ $option->content }}
                </label>
            </div>
        @endforeach
    @endforeach

    <button type="submit" class="btn btn-primary mt-3">Submit Quiz</button>
</form>

@endsection

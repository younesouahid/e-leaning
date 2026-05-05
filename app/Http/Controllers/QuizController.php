<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:300',
            'course_id' => 'required|exists:courses,id'
        ]);

        $quiz = Quiz::create([
            'title' => $validated['title'],
            'course_id' => $validated['course_id']
        ]);

        // Check if the request is AJAX
        if ($request->ajax()) {
            return response()->json([
                'id' => $quiz->id,
                'title' => $quiz->title,
                'course_id' => $quiz->course_id
            ]);
        }

        // Otherwise, redirect normally
        return redirect()->route('module.show', $quiz->course->module->id)
            ->with('success', 'Quiz created successfully');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $quiz = Quiz::findOrFail($id);

        $questions = $quiz->questions;

        return view('course.quiz', compact('quiz', 'questions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:300',
            'course_id' => 'required|exists:courses,id'
        ]);

        $quiz = Quiz::findOrFail($id);

        $quiz->title = $validated['title'];

        $quiz->save();
        

        return redirect()->back()->with('succes', 'Quiz Edited succesffly');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, Request $request)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->delete();

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }
        return redirect()->back()->with('succes', 'Quiz deleted succesffly');
    }

    public function submitQuiz(Request $request, Quiz $quiz)
    {
        $studentId = Auth::id(); // Current student
        $correctAnswers = 0;
        $totalQuestions = $quiz->questions->count();

        foreach ($quiz->questions as $question) {
            $selectedOptionId = $request->input('question_' . $question->id);

            if ($selectedOptionId) {
                $option = $question->options()->find($selectedOptionId);
                if ($option && $option->is_correct) {  // Assuming is_correct exists
                    $correctAnswers++;
                }
            }
        }

        // Calculate percentage
        $score = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;

        // Create or update the result
        QuizResult::updateOrCreate(
            [
                'student_id' => $studentId,
                'quiz_id' => $quiz->id,
            ],
            [
                'score' => $score,
            ]
        );

        return redirect()->back();
    }
}

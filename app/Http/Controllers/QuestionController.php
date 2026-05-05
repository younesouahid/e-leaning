<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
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
            'text' => 'required|string',
            'quiz_id' => 'required'
        ]);

        $question = Question::create([
            'text' => $validated['text'],
            'quiz_id' => $validated['quiz_id']
        ]);

        if ($request->ajax()) {
            return response()->json(['question' => $question]);
        }

        return redirect()->back()->with('succes', 'question created succesffly');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
            'text' => 'required|string',
        ]);

        $question = Question::findOrFail($id);

        $question->text = $validated['text'];
        $question->save();

        if ($request->ajax()) {
            return response()->json(['question' => $question]);
        }

        return redirect()->back()->with('succes', 'question edited succesffly');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }
        return redirect()->back()->with('succes', 'question deleted succesffly');
    }
}

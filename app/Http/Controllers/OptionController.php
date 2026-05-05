<?php

namespace App\Http\Controllers;

use App\Models\Option;
use Illuminate\Http\Request;

class OptionController extends Controller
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
            'content' => 'required|string',
            'is_correct' => 'required|in:0,1',
            'question_id' => 'required|exists:questions,id'
        ]);

        $option = Option::create([
            'content' => $validated['content'],
            'is_correct' => $validated['is_correct'],
            'question_id' => $validated['question_id']
        ]);

        if ($request->ajax()) {
            return response()->json(['option' => $option]);
        }

        return redirect()->back()->with('success', 'Option created successfully');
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
            'content' => 'required|string',
            'is_correct' => 'required|in:0,1',
            'question_id' => 'required|exists:questions,id'
        ]);

        $option = Option::findOrFail($id);
        $option->content = $validated['content'];
        $option->is_correct = $validated['is_correct'];
        $option->save();
        if ($request->ajax()) {
            return response()->json(['option' => $option]);
        }


        return redirect()->back()->with('success', 'Option edited successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, Request $request)
    {
        $option = Option::findOrFail($id);
        $option->delete();

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }
        return redirect()->back()->with('success', 'Option deleted successfully');
    }
}

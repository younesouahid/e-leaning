<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'title' => 'required|string|max:300',
            'module_id' => 'required|exists:modules,id'
        ]);

        $course = Course::create([
            'title' => $validated['title'],
            'module_id' => $validated['module_id']
        ]);

        return redirect()->route('module.show', $course->module->id)->with('succes', 'course created succesfly');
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
            'title' => 'required|string|max:300'
        ]);

        $course = Course::findOrFail($id);

        $course->title = $validated['title'];

        $course->save();

        return redirect()->route('module.show', $course->module->id)->with('succes', 'course created succesfly');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);

        $course->delete();

        return redirect()->route('module.show', $course->module->id)->with('succes', 'course deleted succesfly');
    }
}

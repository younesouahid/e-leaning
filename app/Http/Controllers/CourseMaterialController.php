<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseMaterial;
use App\Models\CourseMaterialUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourseMaterialController extends Controller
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
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'path' => 'required|file|mimes:mp4,avi,mov',
            'course_id' => 'required|exists:courses,id',
        ]);

        $lesson = new CourseMaterial();
        $lesson->title = $request->title;
        $lesson->description = $request->description;
        $lesson->course_id = $request->course_id;

        if ($request->hasFile('path')) {
            $path = $request->file('path')->store('lessons_videos', 'public');
            $lesson->path = $path;
        }

        $lesson->save();

        // Return JSON for AJAX
        return response()->json($lesson);
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lesson = CourseMaterial::findOrFail($id);

        return view('course.lesson', compact('lesson'));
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
            'description' => 'required|string',
            'path' => 'nullable|file|mimes:mp4,avi,mov',
        ]);

        $lesson = CourseMaterial::findOrFail($id);

        $lesson->title = $validated['title'];
        $lesson->description = $validated['description'];
        if ($request->hasFile('path')) {
            // Optional: delete the old file
            if ($lesson->path) {
                Storage::delete('public/' . $lesson->path);
            }

            $filePath = $request->file('path')->store('lessons', 'public');
            $lesson->path = $filePath;
        }
        $lesson->save();

        return redirect()->route('module.show', $lesson->course->module->id)
            ->with('success', 'Lesson created successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lesson = CourseMaterial::findOrFail($id);

        $lesson->delete();

        return redirect()->route('module.show', $lesson->course->module->id)
            ->with('success', 'Lesson created successfully');
    }

    public function complete(CourseMaterial $lesson) // $lesson = CourseMaterial
    {
        CourseMaterialUser::updateOrCreate(
            [
                'student_id' => Auth::id(),
                'course_material_id' => $lesson->id,
            ],
            ['completed_at' => now()]
        );

        return response()->json(['success' => true]);
    }
}

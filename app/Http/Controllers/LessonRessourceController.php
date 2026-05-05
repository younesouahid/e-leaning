<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LessonResource;
use Illuminate\Support\Facades\Storage;

class LessonRessourceController extends Controller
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
            'lesson_id' => 'required|exists:course_materials,id',
            'title' => 'required|string|max:255',
            'pdf' => 'required|mimes:pdf|max:10240', // max 10MB
        ]);

        $path = $request->file('pdf')->store('resources', 'public');

        $resource =  LessonResource::create([
            'lesson_id' => $request->lesson_id,
            'title' => $request->title,
            'path' => $path,
        ]);

        return response()->json([
            'success' => true,
            'resource' => $resource
        ]);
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
    public function update(Request $request, $id)
    {
        $resource = LessonResource::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'pdf' => 'nullable|mimes:pdf|max:10240', // max 10MB
        ]);

        $resource->title = $request->input('title');

        if ($request->hasFile('pdf')) {
            // Delete old file if exists
            if ($resource->path && Storage::exists($resource->path)) {
                Storage::delete($resource->path);
            }

            $file = $request->file('pdf');
            $filePath = $file->store('resources', 'public');
            $resource->path = $filePath;
        }

        $resource->save();

        return response()->json([
            'success' => true,
            'resource' => $resource
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $resource = LessonResource::findOrFail($id);
        $resource->delete();
        return response()->json([
            'success' => true
        ]);
    }
}

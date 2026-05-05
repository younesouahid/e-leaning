<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;
use App\Models\CourseMaterial;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Validated;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        if (Auth::user()->hasRole('admin')) {
            $modules = Module::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('professor', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
                ->orderBy('id', 'asc')
                ->paginate(5)
                ->withQueryString();
        } else {
            $modules = Module::where('professor_id', Auth::id())
                ->when($search, function ($query, $search) {
                    $query->where('name', 'like', "%{$search}%");
                })
                ->orderBy('id', 'asc')
                ->paginate(5)
                ->withQueryString();
        }

        return view('module.details', compact('modules'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('module.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('module', 'public');
        }

        Module::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'image' => $imagePath,
            'professor_id' => Auth::id()
        ]);

        return redirect()->route('module.index')->with('succes', 'Module created succesfly');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $courses = Course::where('module_id', $id)->get();
        $lessons = CourseMaterial::whereIn('course_id', Course::where('module_id', $id)->pluck('id'))->get();
        $quizzes = Quiz::whereIn('course_id', Course::where('module_id', $id)->pluck('id'))->get();
        $module = Module::findOrFail($id);
        return view('course.show', compact('id', 'courses', 'lessons', 'quizzes', 'module'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $module = Module::findOrFail($id);
        return view('module.edit', compact('module'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image'
        ]);

        $module = Module::findOrFail($id);
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('module', 'public');
            $module->image = $imagePath;
        }

        $module->name = $validated['name'];
        $module->description = $validated['description'];
        $module->category = $validated['category'];
        $module->price = $validated['price'];

        $module->save();

        return redirect()->route('module.index')->with('succes', 'Module edited succesfly');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $module = Module::findOrFail($id);
        $module->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('module.index')->with('success', 'Module deleted successfully');
    }
}

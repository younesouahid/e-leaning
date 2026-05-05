<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModuleRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\RoleMiddleware;

class ModuleRequestController extends Controller
{


    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        if (Auth::user()->hasRole('admin')) {
            $module_requests = ModuleRequest::with(['student', 'module.professor'])
                ->where('status', 'pending')
                ->when($search, function ($query, $search) {
                    $query->whereHas('student', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                        ->orWhereHas('module', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                })
                ->paginate(10)
                ->withQueryString();
        } else {
            $module_requests = ModuleRequest::with(['student', 'module'])
                ->where('status', 'pending')
                ->whereHas('module', function ($q) {
                    $q->where('professor_id', Auth::id());
                })
                ->when($search, function ($query, $search) {
                    $query->whereHas('student', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                        ->orWhereHas('module', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                })
                ->paginate(10)
                ->withQueryString();
        }

        return view('admin.application', compact('module_requests'));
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
    public function storeRequest(Request $request)
    {
        $validated = $request->validate([
            'module_id' => ['required', 'exists:modules,id'],
        ]);
        ModuleRequest::create([
            'status' => 'pending',
            'student_id' => Auth::id(),
            'module_id' => $validated['module_id']
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Applied successfully']);
        }

        return redirect()->back()->with('success', 'You have successfully applied for this course!');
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
        $module_request = ModuleRequest::findOrFail($id);
        $module_request->status = 'accepted';
        $module_request->save();

        return response()->json(['success' => 'Request accepted successfully.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $request = ModuleRequest::findOrFail($id);

        $request->delete();

        return response()->json(['success' => 'Request refused (deleted) successfully.']);
    }
}

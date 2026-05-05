<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModuleRequest;
use Illuminate\Support\Facades\Auth;

class ProgressionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        if (Auth::user()->hasRole('admin')) {
            $module_requests = ModuleRequest::with(['student', 'module.professor'])
                ->where('status', 'accepted')
                ->when($search, function ($query, $search) {
                    $query->whereHas('student', fn($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('module', fn($q) => $q->where('name', 'like', "%{$search}%"));
                })
                ->paginate(10)
                ->withQueryString();
        } else {
            $module_requests = ModuleRequest::with('student', 'module')
                ->where('status', 'accepted')
                ->whereHas('module', fn($q) => $q->where('professor_id', Auth::id()))
                ->when($search, function ($query, $search) {
                    $query->whereHas('student', fn($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('module', fn($q) => $q->where('name', 'like', "%{$search}%"));
                })
                ->paginate(10)
                ->withQueryString();
        }

        return view('admin.progression', compact('module_requests'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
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
            'content' => 'required|string|max:500',
            'lesson_id' => 'required',
            'parent_id' => 'nullable'
        ]);

        $comment = Comment::create([
            'content' => $validated['content'],
            'course_material_id' => $validated['lesson_id'],
            'user_id' => Auth::id(),
            'parent_id' => $validated['parent_id']
        ]);

        // Check if the request is AJAX
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'comment' => [
                    'id' => $comment->id,
                    'user_name' => $comment->user->name ?? 'Anonymous',
                    'content' => $comment->content,
                    'parent_id' => $comment->parent_id,
                ],
                'can_delete' => Auth::id() === $comment->user_id || Auth::user()->hasRole('admin')
            ]);
        }



        // Normal redirect for non-AJAX form submission
        return redirect()->route('lesson.show', $validated['lesson_id'])
            ->with('succes', 'Comment created successfully');
    }


    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:500',
            'lesson_id' => 'required',
            'parent_id' => 'nullable'
        ]);

        $comment = Comment::create([
            'content' => $validated['content'],
            'course_material_id' => $validated['lesson_id'],
            'user_id' => Auth::id(),
            'parent_id' => $validated['parent_id']
        ]);

        // Return JSON for AJAX
        return response()->json([
            'success' => true,
            'comment' => [
                'id' => $comment->id,
                'user_name' => $comment->user->name ?? 'Anonymous',
                'content' => $comment->content,
                'parent_id' => $comment->parent_id,
            ],
            'can_delete' => $comment->user_id === Auth::id() // only owner can delete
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $user = auth()->user();

        // Admin can delete any comment, professors only their own
        if (!$user->hasRole('admin') && $comment->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $comment->delete();

        return response()->json(['success' => true]);
    }


    public function destroyStudent(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Delete child replies if any
        $comment->children()->delete();

        $comment->delete();

        return response()->json(['success' => true]);
    }
}

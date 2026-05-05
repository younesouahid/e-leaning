<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\CourseMaterial;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LessonOwnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {

        if ($request->user()->hasRole('admin')) {
            return $next($request);
        }


        $lessonId = $request->route('lesson');


        $lesson = CourseMaterial::find($lessonId);

        if (!$lesson) {
            abort(404, 'Lesson not found.');
        }


        if ($lesson->course->module->professor->id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
